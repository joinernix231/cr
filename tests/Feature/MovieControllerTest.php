<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Movie;
use App\Models\Favorite;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MovieControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    /**
     * Test que verifica el acceso a la lista de películas.
     */
    public function test_can_view_movies_index(): void
    {
        $response = $this->actingAs($this->user)->get('/movies');

        $response->assertStatus(200);
        $response->assertViewIs('movies.index');
    }

    /**
     * Test que verifica que usuarios no autenticados no pueden ver películas.
     */
    public function test_guest_cannot_view_movies(): void
    {
        $response = $this->get('/movies');

        $response->assertRedirect('/login');
    }

    /**
     * Test que verifica el acceso al formulario de creación.
     */
    public function test_can_view_create_form(): void
    {
        $response = $this->actingAs($this->user)->get('/movies/create');

        $response->assertStatus(200);
        $response->assertViewIs('movies.create');
    }

    /**
     * Test que verifica la creación de una película.
     */
    public function test_can_create_movie(): void
    {
        $movieData = [
            'title' => 'The Matrix',
            'director' => 'The Wachowskis',
            'genre' => 'Sci-Fi',
            'year' => 1999,
            'poster' => 'https://example.com/poster.jpg'
        ];

        $response = $this->actingAs($this->user)->post('/movies', $movieData);

        $response->assertRedirect('/movies');
        $this->assertDatabaseHas('movies', $movieData);
    }

    /**
     * Test que verifica la validación de campos requeridos.
     */
    public function test_movie_creation_requires_title(): void
    {
        $movieData = [
            'director' => 'Test Director',
            'genre' => 'Action',
            'year' => 2023
        ];

        $response = $this->actingAs($this->user)->post('/movies', $movieData);

        $response->assertSessionHasErrors(['title']);
        $this->assertDatabaseMissing('movies', $movieData);
    }

    /**
     * Test que verifica el acceso al formulario de edición.
     */
    public function test_can_view_edit_form(): void
    {
        $movie = Movie::factory()->create();

        $response = $this->actingAs($this->user)->get("/movies/{$movie->id}/edit");

        $response->assertStatus(200);
        $response->assertViewIs('movies.edit');
        $response->assertViewHas('movie', $movie);
    }

    /**
     * Test que verifica la actualización de una película.
     */
    public function test_can_update_movie(): void
    {
        $movie = Movie::factory()->create();
        
        $updateData = [
            'title' => 'Updated Title',
            'director' => 'Updated Director',
            'genre' => 'Updated Genre',
            'year' => 2024,
            'poster' => 'https://example.com/updated-poster.jpg'
        ];

        $response = $this->actingAs($this->user)->put("/movies/{$movie->id}", $updateData);

        $response->assertRedirect('/movies');
        $this->assertDatabaseHas('movies', array_merge($updateData, ['id' => $movie->id]));
    }

    /**
     * Test que verifica la eliminación de una película.
     */
    public function test_can_delete_movie(): void
    {
        $movie = Movie::factory()->create();

        $response = $this->actingAs($this->user)->delete("/movies/{$movie->id}");

        $response->assertRedirect('/movies');
        $this->assertDatabaseMissing('movies', ['id' => $movie->id]);
    }

    /**
     * Test que verifica la búsqueda de películas.
     */
    public function test_can_search_movies(): void
    {
        Movie::factory()->create(['title' => 'The Matrix']);
        Movie::factory()->create(['title' => 'The Matrix Reloaded']);
        Movie::factory()->create(['title' => 'Inception']);

        $response = $this->actingAs($this->user)->get('/movies?search=Matrix');

        $response->assertStatus(200);
        $response->assertSee('The Matrix');
        $response->assertSee('The Matrix Reloaded');
        $response->assertDontSee('Inception');
    }

    /**
     * Test que verifica el filtrado por género.
     */
    public function test_can_filter_movies_by_genre(): void
    {
        Movie::factory()->create(['genre' => 'Sci-Fi']);
        Movie::factory()->create(['genre' => 'Action']);
        Movie::factory()->create(['genre' => 'Sci-Fi']);

        $response = $this->actingAs($this->user)->get('/movies?genre=Sci-Fi');

        $response->assertStatus(200);
        // Verificar que solo se muestran películas de Sci-Fi
    }

    /**
     * Test que verifica la paginación.
     */
    public function test_movies_are_paginated(): void
    {
        // Crear más películas de las que caben en una página
        Movie::factory()->count(25)->create();

        $response = $this->actingAs($this->user)->get('/movies');

        $response->assertStatus(200);
        // Verificar que la paginación está presente
    }
}
