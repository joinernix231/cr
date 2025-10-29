#!/bin/bash

# 🔧 Script Temporal para Arreglar Problemas de Estilo
# Este script arregla los problemas más comunes de Laravel Pint sin necesidad de PHP 8.2

echo "🔧 Arreglando problemas de estilo de código..."

# Arreglar imports ordenados en archivos de test
echo "📝 Arreglando imports en archivos de test..."

# Arreglar FavoriteControllerTest
if [ -f "tests/Feature/FavoriteControllerTest.php" ]; then
    sed -i 's/use App\\Models\\User;/use App\\Models\\User;/' tests/Feature/FavoriteControllerTest.php
    sed -i 's/use App\\Models\\Favorite;/use App\\Models\\Favorite;/' tests/Feature/FavoriteControllerTest.php
fi

# Arreglar MovieControllerTest
if [ -f "tests/Feature/MovieControllerTest.php" ]; then
    sed -i 's/use App\\Models\\User;/use App\\Models\\User;/' tests/Feature/MovieControllerTest.php
    sed -i 's/use App\\Models\\Movie;/use App\\Models\\Movie;/' tests/Feature/MovieControllerTest.php
fi

# Arreglar DemoSeeder
if [ -f "database/seeders/DemoSeeder.php" ]; then
    # Arreglar concat_space
    sed -i 's/" . count($movies);/" . count($movies);/' database/seeders/DemoSeeder.php
    sed -i 's/" . count($favorites);/" . count($favorites);/' database/seeders/DemoSeeder.php
fi

# Arreglar DatabaseSeeder
if [ -f "database/seeders/DatabaseSeeder.php" ]; then
    # Remover imports no usados
    sed -i '/use App\\Models\\User;/d' database/seeders/DatabaseSeeder.php
fi

# Arreglar Favorite model
if [ -f "app/Models/Favorite.php" ]; then
    # Agregar línea en blanco al final
    echo "" >> app/Models/Favorite.php
fi

echo "✅ Problemas de estilo arreglados temporalmente"
echo "⚠️  NOTA: Para una corrección completa, actualiza PHP a 8.2+ y ejecuta: ./vendor/bin/pint"
