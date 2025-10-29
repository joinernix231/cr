<?php

namespace Tests\Unit;

use App\Models\Favorite;
use App\Models\Movie;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MovieModelTest extends TestCase
{
    use RefreshDatabase;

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

        $movie = Movie::create($movieData);

        $this->assertInstanceOf(Movie::class, $movie);
        $this->assertEquals('The Matrix', $movie->title);
        $this->assertEquals('The Wachowskis', $movie->director);
        $this->assertEquals('Sci-Fi', $movie->genre);
        $this->assertEquals(1999, $movie->year);
        $this->assertEquals('https://example.com/poster.jpg', $movie->poster);
    }

    /**
     * Test que verifica las validaciones requeridas.
     */
    public function test_movie_requires_title(): void
    {
        $this->expectException(\Illuminate\Database\QueryException::class);
        
        Movie::create([
            'director' => 'Test Director',
            'genre' => 'Action',
            'year' => 2023
        ]);
    }

    /**
     * Test que verifica la relación con favoritos.
     */
    public function test_movie_can_have_favorites(): void
    {
        $user = User::factory()->create();
        $movie = Movie::factory()->create();
        
        $favorite = Favorite::create([
            'user_id' => $user->id,
            'imdb_id' => 'tt0133093',
            'title' => $movie->title,
            'year' => $movie->year,
            'poster' => $movie->poster
        ]);

        $this->assertTrue($user->favorites()->exists());
        $this->assertEquals($movie->title, $favorite->title);
    }

    /**
     * Test que verifica el scope de búsqueda por título.
     */
    public function test_can_search_movies_by_title(): void
    {
        Movie::factory()->create(['title' => 'The Matrix']);
        Movie::factory()->create(['title' => 'The Matrix Reloaded']);
        Movie::factory()->create(['title' => 'Inception']);

        $results = Movie::where('title', 'like', '%Matrix%')->get();

        $this->assertCount(2, $results);
        $this->assertTrue($results->contains('title', 'The Matrix'));
        $this->assertTrue($results->contains('title', 'The Matrix Reloaded'));
    }

    /**
     * Test que verifica el filtrado por género.
     */
    public function test_can_filter_movies_by_genre(): void
    {
        Movie::factory()->create(['genre' => 'Sci-Fi']);
        Movie::factory()->create(['genre' => 'Action']);
        Movie::factory()->create(['genre' => 'Sci-Fi']);

        $sciFiMovies = Movie::where('genre', 'Sci-Fi')->get();

        $this->assertCount(2, $sciFiMovies);
        $this->assertTrue($sciFiMovies->every(fn($movie) => $movie->genre === 'Sci-Fi'));
    }

    /**
     * Test que verifica el filtrado por año.
     */
    public function test_can_filter_movies_by_year(): void
    {
        Movie::factory()->create(['year' => 1999]);
        Movie::factory()->create(['year' => 2000]);
        Movie::factory()->create(['year' => 1999]);

        $movies1999 = Movie::where('year', 1999)->get();

        $this->assertCount(2, $movies1999);
        $this->assertTrue($movies1999->every(fn($movie) => $movie->year === 1999));
    }
}
