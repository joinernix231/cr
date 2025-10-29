<?php

namespace Database\Seeders;

use App\Models\Favorite;
use App\Models\Movie;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear usuario demo para la profesora
        $demoUser = User::create([
            'name' => 'Profesora Demo',
            'email' => 'profesora@demo.com',
            'password' => Hash::make('demo123'),
            'email_verified_at' => now(),
        ]);

        $this->command->info('✅ Usuario demo creado:');
        $this->command->info('   Email: profesora@demo.com');
        $this->command->info('   Contraseña: demo123');

        // Crear algunas películas de ejemplo
        $movies = [
            [
                'title' => 'The Matrix',
                'director' => 'The Wachowskis',
                'genre' => 'Sci-Fi',
                'year' => 1999,
                'poster' => 'https://m.media-amazon.com/images/M/MV5BNzQzOTk3OTAtNDQ0Zi00ZTVkLWI0MTEtMDllZjNkYzNjNTc4L2ltYWdlXkEyXkFqcGdeQXVyNjU0OTQ0OTY@._V1_SX300.jpg',
            ],
            [
                'title' => 'Inception',
                'director' => 'Christopher Nolan',
                'genre' => 'Sci-Fi',
                'year' => 2010,
                'poster' => 'https://m.media-amazon.com/images/M/MV5BMjAxMzY3NjcxNF5BMl5BanBnXkFtZTcwNTI5OTM0Mw@@._V1_SX300.jpg',
            ],
            [
                'title' => 'Pulp Fiction',
                'director' => 'Quentin Tarantino',
                'genre' => 'Crime',
                'year' => 1994,
                'poster' => 'https://m.media-amazon.com/images/M/MV5BNGNhMDIzZTUtNTBlZi00MTRlLWFjM2ItYzViMjE3YzI5MjljXkEyXkFqcGdeQXVyNzkwMjQ5NzM@._V1_SX300.jpg',
            ],
            [
                'title' => 'The Dark Knight',
                'director' => 'Christopher Nolan',
                'genre' => 'Action',
                'year' => 2008,
                'poster' => 'https://m.media-amazon.com/images/M/MV5BMTMxNTMwODM0NF5BMl5BanBnXkFtZTcwODAyMTk2Mw@@._V1_SX300.jpg',
            ],
            [
                'title' => 'Forrest Gump',
                'director' => 'Robert Zemeckis',
                'genre' => 'Drama',
                'year' => 1994,
                'poster' => 'https://m.media-amazon.com/images/M/MV5BNWIwODRlZTUtY2U3ZS00Yzg1LWJhNzYtMmZiYmEyNmU1NjMzXkEyXkFqcGdeQXVyMTQxNzMzNDI@._V1_SX300.jpg',
            ],
        ];

        foreach ($movies as $movieData) {
            Movie::create($movieData);
        }

        $this->command->info('✅ Películas de ejemplo creadas: '.count($movies));

        // Crear algunos favoritos para el usuario demo
        $favorites = [
            [
                'user_id' => $demoUser->id,
                'imdb_id' => 'tt0133093',
                'title' => 'The Matrix',
                'year' => '1999',
                'poster' => 'https://m.media-amazon.com/images/M/MV5BNzQzOTk3OTAtNDQ0Zi00ZTVkLWI0MTEtMDllZjNkYzNjNTc4L2ltYWdlXkEyXkFqcGdeQXVyNjU0OTQ0OTY@._V1_SX300.jpg',
            ],
            [
                'user_id' => $demoUser->id,
                'imdb_id' => 'tt1375666',
                'title' => 'Inception',
                'year' => '2010',
                'poster' => 'https://m.media-amazon.com/images/M/MV5BMjAxMzY3NjcxNF5BMl5BanBnXkFtZTcwNTI5OTM0Mw@@._V1_SX300.jpg',
            ],
        ];

        foreach ($favorites as $favoriteData) {
            Favorite::create($favoriteData);
        }

        $this->command->info('✅ Favoritos de ejemplo creados: '.count($favorites));

        $this->command->info('');
        $this->command->info('🎬 ================================================ 🎬');
        $this->command->info('   DATOS DEMO CREADOS EXITOSAMENTE');
        $this->command->info('🎬 ================================================ 🎬');
        $this->command->info('');
        $this->command->info('👤 Usuario Demo:');
        $this->command->info('   Email: profesora@demo.com');
        $this->command->info('   Contraseña: demo123');
        $this->command->info('');
        $this->command->info('🎭 Películas creadas: '.count($movies));
        $this->command->info('❤️ Favoritos creados: '.count($favorites));
        $this->command->info('');
        $this->command->info('🚀 La aplicación está lista para usar!');
    }
}
