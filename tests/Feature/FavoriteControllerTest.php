<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Favorite;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FavoriteControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    /**
     * Test que verifica el acceso a la lista de favoritos.
     */
    public function test_can_view_favorites(): void
    {
        Favorite::factory()->create(['user_id' => $this->user->id]);

        $response = $this->actingAs($this->user)->get('/favorites');

        $response->assertStatus(200);
        $response->assertViewIs('favorites.index');
    }

    /**
     * Test que verifica que usuarios no autenticados no pueden ver favoritos.
     */
    public function test_guest_cannot_view_favorites(): void
    {
        $response = $this->get('/favorites');

        $response->assertRedirect('/login');
    }

    /**
     * Test que verifica agregar una película a favoritos.
     */
    public function test_can_add_movie_to_favorites(): void
    {
        $favoriteData = [
            'imdb_id' => 'tt0133093',
            'title' => 'The Matrix',
            'year' => '1999',
            'poster' => 'https://example.com/poster.jpg'
        ];

        $response = $this->actingAs($this->user)->post('/favorites', $favoriteData);

        $response->assertRedirect();
        $this->assertDatabaseHas('favorites', array_merge($favoriteData, ['user_id' => $this->user->id]));
    }

    /**
     * Test que verifica que no se pueden crear favoritos duplicados.
     */
    public function test_cannot_create_duplicate_favorites(): void
    {
        $favoriteData = [
            'imdb_id' => 'tt0133093',
            'title' => 'The Matrix',
            'year' => '1999',
            'poster' => 'https://example.com/poster.jpg'
        ];

        // Crear el primer favorito
        $this->actingAs($this->user)->post('/favorites', $favoriteData);
        
        // Intentar crear un duplicado
        $response = $this->actingAs($this->user)->post('/favorites', $favoriteData);

        $response->assertRedirect();
        $this->assertCount(1, Favorite::where('user_id', $this->user->id)->get());
    }

    /**
     * Test que verifica la eliminación de un favorito.
     */
    public function test_can_remove_favorite(): void
    {
        $favorite = Favorite::factory()->create(['user_id' => $this->user->id]);

        $response = $this->actingAs($this->user)->delete("/favorites/{$favorite->id}");

        $response->assertRedirect();
        $this->assertDatabaseMissing('favorites', ['id' => $favorite->id]);
    }

    /**
     * Test que verifica que un usuario no puede eliminar favoritos de otro usuario.
     */
    public function test_cannot_delete_other_user_favorites(): void
    {
        $otherUser = User::factory()->create();
        $favorite = Favorite::factory()->create(['user_id' => $otherUser->id]);

        $response = $this->actingAs($this->user)->delete("/favorites/{$favorite->id}");

        $response->assertStatus(403);
        $this->assertDatabaseHas('favorites', ['id' => $favorite->id]);
    }

    /**
     * Test que verifica la validación de campos requeridos.
     */
    public function test_favorite_creation_requires_imdb_id(): void
    {
        $favoriteData = [
            'title' => 'The Matrix',
            'year' => '1999',
            'poster' => 'https://example.com/poster.jpg'
        ];

        $response = $this->actingAs($this->user)->post('/favorites', $favoriteData);

        $response->assertSessionHasErrors(['imdb_id']);
        $this->assertDatabaseMissing('favorites', $favoriteData);
    }

    /**
     * Test que verifica la validación de campos requeridos.
     */
    public function test_favorite_creation_requires_title(): void
    {
        $favoriteData = [
            'imdb_id' => 'tt0133093',
            'year' => '1999',
            'poster' => 'https://example.com/poster.jpg'
        ];

        $response = $this->actingAs($this->user)->post('/favorites', $favoriteData);

        $response->assertSessionHasErrors(['title']);
        $this->assertDatabaseMissing('favorites', $favoriteData);
    }

    /**
     * Test que verifica que solo se muestran los favoritos del usuario autenticado.
     */
    public function test_only_shows_user_favorites(): void
    {
        $otherUser = User::factory()->create();
        
        Favorite::factory()->create(['user_id' => $this->user->id, 'title' => 'My Favorite']);
        Favorite::factory()->create(['user_id' => $otherUser->id, 'title' => 'Other User Favorite']);

        $response = $this->actingAs($this->user)->get('/favorites');

        $response->assertStatus(200);
        $response->assertSee('My Favorite');
        $response->assertDontSee('Other User Favorite');
    }

    /**
     * Test que verifica el estado vacío cuando no hay favoritos.
     */
    public function test_shows_empty_state_when_no_favorites(): void
    {
        $response = $this->actingAs($this->user)->get('/favorites');

        $response->assertStatus(200);
        $response->assertSee('No tienes películas favoritas');
    }
}
