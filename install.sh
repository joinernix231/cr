#!/bin/bash

# 🎬 Script de Instalación - Catálogo de Películas
# Este script automatiza la instalación completa de la aplicación

set -e  # Salir si cualquier comando falla

# Colores para output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Función para imprimir mensajes con colores
print_message() {
    echo -e "${BLUE}[INFO]${NC} $1"
}

print_success() {
    echo -e "${GREEN}[SUCCESS]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

print_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

# Banner de inicio
echo -e "${BLUE}"
echo "🎬 ================================================ 🎬"
echo "   CATÁLOGO DE PELÍCULAS - INSTALACIÓN AUTOMÁTICA"
echo "🎬 ================================================ 🎬"
echo -e "${NC}"

# Verificar si estamos en el directorio correcto
if [ ! -f "composer.json" ]; then
    print_error "No se encontró composer.json. Ejecuta este script desde la raíz del proyecto."
    exit 1
fi

print_message "Iniciando instalación automática..."

# Verificar PHP
print_message "Verificando PHP..."
if ! command -v php &> /dev/null; then
    print_error "PHP no está instalado. Instala PHP 8.2+ primero."
    exit 1
fi

PHP_VERSION=$(php -r "echo PHP_VERSION;")
print_success "PHP $PHP_VERSION detectado"

# Verificar versión mínima de PHP
PHP_MAJOR=$(echo $PHP_VERSION | cut -d. -f1)
PHP_MINOR=$(echo $PHP_VERSION | cut -d. -f2)

if [ "$PHP_MAJOR" -lt 8 ] || ([ "$PHP_MAJOR" -eq 8 ] && [ "$PHP_MINOR" -lt 2 ]); then
    print_error "Se requiere PHP 8.2 o superior. Versión actual: $PHP_VERSION"
    exit 1
fi

# Verificar Composer
print_message "Verificando Composer..."
if ! command -v composer &> /dev/null; then
    print_error "Composer no está instalado. Instala Composer primero."
    exit 1
fi

COMPOSER_VERSION=$(composer --version | cut -d' ' -f3)
print_success "Composer $COMPOSER_VERSION detectado"

# Verificar Node.js
print_message "Verificando Node.js..."
if ! command -v node &> /dev/null; then
    print_warning "Node.js no está instalado. Algunas funcionalidades pueden no funcionar."
else
    NODE_VERSION=$(node --version)
    print_success "Node.js $NODE_VERSION detectado"
fi

# Verificar NPM
if command -v npm &> /dev/null; then
    NPM_VERSION=$(npm --version)
    print_success "NPM $NPM_VERSION detectado"
fi

# Instalar dependencias PHP
print_message "Instalando dependencias PHP..."
if composer install --no-interaction --prefer-dist --optimize-autoloader; then
    print_success "Dependencias PHP instaladas correctamente"
else
    print_error "Error al instalar dependencias PHP"
    exit 1
fi

# Instalar dependencias Node.js (si está disponible)
if command -v npm &> /dev/null; then
    print_message "Instalando dependencias Node.js..."
    if npm install --silent; then
        print_success "Dependencias Node.js instaladas correctamente"
    else
        print_warning "Error al instalar dependencias Node.js"
    fi
else
    print_warning "NPM no disponible, saltando instalación de dependencias Node.js"
fi

# Configurar archivo de entorno
print_message "Configurando archivo de entorno..."
if [ ! -f .env ]; then
    if cp .env.example .env; then
        print_success "Archivo .env creado desde .env.example"
    else
        print_error "Error al crear archivo .env"
        exit 1
    fi
else
    print_warning "El archivo .env ya existe, manteniendo configuración actual"
fi

# Generar clave de aplicación
print_message "Generando clave de aplicación..."
if php artisan key:generate --no-interaction; then
    print_success "Clave de aplicación generada"
else
    print_error "Error al generar clave de aplicación"
    exit 1
fi

# Configurar base de datos MySQL
print_message "Configurando base de datos MySQL..."
print_warning "IMPORTANTE: Asegúrate de tener MySQL instalado y configurado"
print_message "Configuración requerida en .env:"
echo -e "${YELLOW}  DB_CONNECTION=mysql${NC}"
echo -e "${YELLOW}  DB_HOST=127.0.0.1${NC}"
echo -e "${YELLOW}  DB_PORT=3306${NC}"
echo -e "${YELLOW}  DB_DATABASE=catalogo_peliculas${NC}"
echo -e "${YELLOW}  DB_USERNAME=root${NC}"
echo -e "${YELLOW}  DB_PASSWORD=tu_password${NC}"
print_message "Creando base de datos MySQL..."
if mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS catalogo_peliculas;" 2>/dev/null; then
    print_success "Base de datos MySQL creada"
else
    print_warning "No se pudo crear la base de datos automáticamente"
    print_message "Crea manualmente la base de datos 'catalogo_peliculas' en MySQL"
fi

# Ejecutar migraciones
print_message "Ejecutando migraciones de base de datos..."
if php artisan migrate --no-interaction --force; then
    print_success "Migraciones ejecutadas correctamente"
else
    print_error "Error al ejecutar migraciones"
    exit 1
fi

# Crear datos demo
print_message "Creando datos demo para evaluación..."
if php artisan db:seed --no-interaction; then
    print_success "Datos demo creados correctamente"
else
    print_error "Error al crear datos demo"
    exit 1
fi

# Compilar assets (si NPM está disponible)
if command -v npm &> /dev/null; then
    print_message "Compilando assets frontend..."
    if npm run build --silent; then
        print_success "Assets compilados correctamente"
    else
        print_warning "Error al compilar assets"
    fi
else
    print_warning "NPM no disponible, saltando compilación de assets"
fi

# Configurar permisos (solo en sistemas Unix)
if [[ "$OSTYPE" != "msys" && "$OSTYPE" != "win32" ]]; then
    print_message "Configurando permisos..."
    chmod -R 755 storage bootstrap/cache
    print_success "Permisos configurados"
fi

# Verificar instalación
print_message "Verificando instalación..."
if php artisan config:show | grep -q "APP_KEY"; then
    print_success "Configuración verificada"
else
    print_warning "Problemas en la configuración detectados"
fi

# Mensaje final
echo -e "${GREEN}"
echo "🎉 ================================================ 🎉"
echo "   INSTALACIÓN COMPLETADA EXITOSAMENTE"
echo "🎉 ================================================ 🎉"
echo -e "${NC}"

print_success "La aplicación está lista para usar"
print_message "Para iniciar la aplicación, ejecuta:"
echo -e "${YELLOW}  php artisan serve${NC}"
print_message "Luego visita:"
echo -e "${YELLOW}  http://localhost:8000${NC}"
print_message ""
print_message "👤 Usuario Demo para Evaluación:"
echo -e "${YELLOW}  Email: profesora@demo.com${NC}"
echo -e "${YELLOW}  Contraseña: demo123${NC}"

print_message "Para desarrollo con hot reload, ejecuta:"
echo -e "${YELLOW}  composer run dev${NC}"

print_warning "IMPORTANTE: Configuración requerida:"
echo -e "${YELLOW}  1. MySQL instalado y configurado${NC}"
echo -e "${YELLOW}  2. Base de datos 'catalogo_peliculas' creada${NC}"
echo -e "${YELLOW}  3. OMDB_API_KEY configurada en .env${NC}"
echo -e "${YELLOW}  4. Variables de BD configuradas en .env${NC}"

echo -e "${BLUE}"
echo "📚 Documentación disponible:"
echo "  - README.md - Información general"
echo "  - DOCUMENTACION_COMPLETA.md - Documentación técnica completa"
echo -e "${NC}"

print_success "¡Disfruta tu catálogo de películas! 🎬"
