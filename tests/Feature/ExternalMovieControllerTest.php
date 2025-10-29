<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ExternalMovieControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    /**
     * Test que verifica el acceso al formulario de búsqueda.
     */
    public function test_can_view_search_form(): void
    {
        $response = $this->actingAs($this->user)->get('/movies/search');

        $response->assertStatus(200);
        $response->assertViewIs('movies.search');
    }

    /**
     * Test que verifica que usuarios no autenticados no pueden buscar películas.
     */
    public function test_guest_cannot_search_movies(): void
    {
        $response = $this->get('/movies/search');

        $response->assertRedirect('/login');
    }

    /**
     * Test que verifica la búsqueda de películas externas.
     */
    public function test_can_search_external_movies(): void
    {
        // Mock de la respuesta de la API OMDb
        Http::fake([
            'omdbapi.com/*' => Http::response([
                'Search' => [
                    [
                        'Title' => 'The Matrix',
                        'Year' => '1999',
                        'imdbID' => 'tt0133093',
                        'Type' => 'movie',
                        'Poster' => 'https://example.com/poster.jpg',
                    ],
                    [
                        'Title' => 'The Matrix Reloaded',
                        'Year' => '2003',
                        'imdbID' => 'tt0234215',
                        'Type' => 'movie',
                        'Poster' => 'https://example.com/poster2.jpg',
                    ],
                ],
                'totalResults' => '2',
                'Response' => 'True',
            ], 200),
        ]);

        $response = $this->actingAs($this->user)->post('/movies/search', [
            'query' => 'Matrix',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('search_results');
    }

    /**
     * Test que verifica el manejo de errores de la API externa.
     */
    public function test_handles_api_error_gracefully(): void
    {
        // Mock de error de la API
        Http::fake([
            'omdbapi.com/*' => Http::response([
                'Response' => 'False',
                'Error' => 'Movie not found!',
            ], 200),
        ]);

        $response = $this->actingAs($this->user)->post('/movies/search', [
            'query' => 'NonExistentMovie',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error', 'No se encontraron películas para tu búsqueda.');
    }

    /**
     * Test que verifica el manejo de errores de conexión.
     */
    public function test_handles_connection_error(): void
    {
        // Mock de error de conexión
        Http::fake([
            'omdbapi.com/*' => Http::response([], 500),
        ]);

        $response = $this->actingAs($this->user)->post('/movies/search', [
            'query' => 'Matrix',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error', 'Error al conectar con el servicio de películas.');
    }

    /**
     * Test que verifica la validación de campos requeridos.
     */
    public function test_search_requires_query(): void
    {
        $response = $this->actingAs($this->user)->post('/movies/search', []);

        $response->assertSessionHasErrors(['query']);
    }

    /**
     * Test que verifica la validación de longitud mínima.
     */
    public function test_search_query_minimum_length(): void
    {
        $response = $this->actingAs($this->user)->post('/movies/search', [
            'query' => 'a',
        ]);

        $response->assertSessionHasErrors(['query']);
    }

    /**
     * Test que verifica la paginación de resultados.
     */
    public function test_handles_pagination(): void
    {
        // Mock de respuesta con muchos resultados
        $searchResults = [];
        for ($i = 1; $i <= 20; $i++) {
            $searchResults[] = [
                'Title' => "Movie {$i}",
                'Year' => '2023',
                'imdbID' => "tt000000{$i}",
                'Type' => 'movie',
                'Poster' => "https://example.com/poster{$i}.jpg",
            ];
        }

        Http::fake([
            'omdbapi.com/*' => Http::response([
                'Search' => $searchResults,
                'totalResults' => '100',
                'Response' => 'True',
            ], 200),
        ]);

        $response = $this->actingAs($this->user)->post('/movies/search', [
            'query' => 'Movie',
            'page' => 2,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('search_results');
    }

    /**
     * Test que verifica el filtrado por tipo de contenido.
     */
    public function test_can_filter_by_type(): void
    {
        Http::fake([
            'omdbapi.com/*' => Http::response([
                'Search' => [
                    [
                        'Title' => 'The Matrix',
                        'Year' => '1999',
                        'imdbID' => 'tt0133093',
                        'Type' => 'movie',
                        'Poster' => 'https://example.com/poster.jpg',
                    ],
                ],
                'totalResults' => '1',
                'Response' => 'True',
            ], 200),
        ]);

        $response = $this->actingAs($this->user)->post('/movies/search', [
            'query' => 'Matrix',
            'type' => 'movie',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('search_results');
    }
}
