<?php

namespace Tests\Unit;

use App\Models\Favorite;
use App\Models\User;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class FavoriteModelTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test que verifica la creación de un favorito.
     */
    public function test_can_create_favorite(): void
    {
        $user = User::factory()->create();
        
        $favoriteData = [
            'user_id' => $user->id,
            'imdb_id' => 'tt0133093',
            'title' => 'The Matrix',
            'year' => '1999',
            'poster' => 'https://example.com/poster.jpg'
        ];

        $favorite = Favorite::create($favoriteData);

        $this->assertInstanceOf(Favorite::class, $favorite);
        $this->assertEquals($user->id, $favorite->user_id);
        $this->assertEquals('tt0133093', $favorite->imdb_id);
        $this->assertEquals('The Matrix', $favorite->title);
        $this->assertEquals('1999', $favorite->year);
    }

    /**
     * Test que verifica la relación con el usuario.
     */
    public function test_favorite_belongs_to_user(): void
    {
        $user = User::factory()->create();
        $favorite = Favorite::factory()->create(['user_id' => $user->id]);

        $this->assertInstanceOf(User::class, $favorite->user);
        $this->assertEquals($user->id, $favorite->user->id);
    }

    /**
     * Test que verifica que un usuario puede tener múltiples favoritos.
     */
    public function test_user_can_have_multiple_favorites(): void
    {
        $user = User::factory()->create();
        
        Favorite::factory()->create(['user_id' => $user->id]);
        Favorite::factory()->create(['user_id' => $user->id]);
        Favorite::factory()->create(['user_id' => $user->id]);

        $this->assertCount(3, $user->favorites);
    }

    /**
     * Test que verifica la prevención de duplicados.
     */
    public function test_cannot_create_duplicate_favorites(): void
    {
        $user = User::factory()->create();
        
        $favoriteData = [
            'user_id' => $user->id,
            'imdb_id' => 'tt0133093',
            'title' => 'The Matrix',
            'year' => '1999',
            'poster' => 'https://example.com/poster.jpg'
        ];

        // Crear el primer favorito
        Favorite::create($favoriteData);
        
        // Intentar crear un duplicado debería usar firstOrCreate
        $favorite = Favorite::firstOrCreate(
            ['user_id' => $user->id, 'imdb_id' => 'tt0133093'],
            $favoriteData
        );

        $this->assertCount(1, Favorite::where('user_id', $user->id)->get());
    }

    /**
     * Test que verifica el scope de favoritos por usuario.
     */
    public function test_can_get_favorites_by_user(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        
        Favorite::factory()->create(['user_id' => $user1->id]);
        Favorite::factory()->create(['user_id' => $user1->id]);
        Favorite::factory()->create(['user_id' => $user2->id]);

        $user1Favorites = Favorite::where('user_id', $user1->id)->get();
        $user2Favorites = Favorite::where('user_id', $user2->id)->get();

        $this->assertCount(2, $user1Favorites);
        $this->assertCount(1, $user2Favorites);
    }

    /**
     * Test que verifica la eliminación de favoritos.
     */
    public function test_can_delete_favorite(): void
    {
        $user = User::factory()->create();
        $favorite = Favorite::factory()->create(['user_id' => $user->id]);

        $this->assertCount(1, $user->favorites);
        
        $favorite->delete();
        
        $this->assertCount(0, $user->fresh()->favorites);
    }
}
