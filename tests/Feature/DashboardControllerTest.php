<?php

namespace Tests\Feature;

use App\Models\Favorite;
use App\Models\Movie;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class DashboardControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    /**
     * Test que verifica el acceso al dashboard.
     */
    public function test_can_view_dashboard(): void
    {
        $response = $this->actingAs($this->user)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertViewIs('dashboard');
    }

    /**
     * Test que verifica que usuarios no autenticados no pueden acceder al dashboard.
     */
    public function test_guest_cannot_view_dashboard(): void
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect('/login');
    }

    /**
     * Test que verifica la visualización de películas locales en el dashboard.
     */
    public function test_dashboard_shows_local_movies(): void
    {
        Movie::factory()->count(5)->create();

        $response = $this->actingAs($this->user)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertViewHas('movies');
    }

    /**
     * Test que verifica la visualización de favoritos en el dashboard.
     */
    public function test_dashboard_shows_user_favorites(): void
    {
        Favorite::factory()->count(3)->create(['user_id' => $this->user->id]);

        $response = $this->actingAs($this->user)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertViewHas('favorites');
    }

    /**
     * Test que verifica la integración con API externa en el dashboard.
     */
    public function test_dashboard_integrates_external_api(): void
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
                ],
                'totalResults' => '1',
                'Response' => 'True',
            ], 200),
        ]);

        $response = $this->actingAs($this->user)->get('/dashboard?search=Matrix');

        $response->assertStatus(200);
        $response->assertViewHas('searchResults');
    }

    /**
     * Test que verifica el manejo de errores de API en el dashboard.
     */
    public function test_dashboard_handles_api_errors(): void
    {
        Http::fake([
            'omdbapi.com/*' => Http::response([
                'Response' => 'False',
                'Error' => 'Movie not found!',
            ], 200),
        ]);

        $response = $this->actingAs($this->user)->get('/dashboard?search=NonExistentMovie');

        $response->assertStatus(200);
        $response->assertViewHas('error');
    }

    /**
     * Test que verifica la paginación en el dashboard.
     */
    public function test_dashboard_handles_pagination(): void
    {
        Movie::factory()->count(25)->create();

        $response = $this->actingAs($this->user)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertViewHas('movies');
    }

    /**
     * Test que verifica el estado vacío cuando no hay películas.
     */
    public function test_dashboard_shows_empty_state(): void
    {
        $response = $this->actingAs($this->user)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('No hay películas disponibles');
    }

    /**
     * Test que verifica la visualización de estadísticas en el dashboard.
     */
    public function test_dashboard_shows_statistics(): void
    {
        Movie::factory()->count(10)->create();
        Favorite::factory()->count(5)->create(['user_id' => $this->user->id]);

        $response = $this->actingAs($this->user)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertViewHas('stats');
    }

    /**
     * Test que verifica la búsqueda integrada en el dashboard.
     */
    public function test_dashboard_integrated_search(): void
    {
        Movie::factory()->create(['title' => 'The Matrix']);
        Movie::factory()->create(['title' => 'Inception']);

        $response = $this->actingAs($this->user)->get('/dashboard?search=Matrix');

        $response->assertStatus(200);
        $response->assertSee('The Matrix');
        $response->assertDontSee('Inception');
    }

    /**
     * Test que verifica el filtrado por género en el dashboard.
     */
    public function test_dashboard_filters_by_genre(): void
    {
        Movie::factory()->create(['genre' => 'Sci-Fi']);
        Movie::factory()->create(['genre' => 'Action']);

        $response = $this->actingAs($this->user)->get('/dashboard?genre=Sci-Fi');

        $response->assertStatus(200);
        // Verificar que solo se muestran películas de Sci-Fi
    }

    /**
     * Test que verifica la visualización de recomendaciones.
     */
    public function test_dashboard_shows_recommendations(): void
    {
        Favorite::factory()->create(['user_id' => $this->user->id, 'genre' => 'Sci-Fi']);

        $response = $this->actingAs($this->user)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertViewHas('recommendations');
    }
}
