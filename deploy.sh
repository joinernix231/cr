#!/bin/bash

# 🚀 Script de Despliegue - Catálogo de Películas
# Este script automatiza el despliegue en producción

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
echo "🚀 ================================================ 🚀"
echo "   CATÁLOGO DE PELÍCULAS - DESPLIEGUE AUTOMÁTICO"
echo "🚀 ================================================ 🚀"
echo -e "${NC}"

# Verificar si estamos en el directorio correcto
if [ ! -f "composer.json" ]; then
    print_error "No se encontró composer.json. Ejecuta este script desde la raíz del proyecto."
    exit 1
fi

# Verificar que estamos en modo producción
if [ "$APP_ENV" != "production" ]; then
    print_warning "APP_ENV no está configurado como 'production'"
    print_message "Configurando entorno de producción..."
    export APP_ENV=production
fi

print_message "Iniciando despliegue en producción..."

# Crear backup de la base de datos actual
print_message "Creando backup de la base de datos..."
if [ -f "database/database.sqlite" ]; then
    BACKUP_FILE="backups/database-$(date +%Y%m%d-%H%M%S).sqlite"
    mkdir -p backups
    cp database/database.sqlite "$BACKUP_FILE"
    print_success "Backup creado: $BACKUP_FILE"
else
    print_warning "No se encontró base de datos para hacer backup"
fi

# Pull de los últimos cambios
print_message "Obteniendo últimos cambios del repositorio..."
if git pull origin main; then
    print_success "Cambios obtenidos correctamente"
else
    print_error "Error al obtener cambios del repositorio"
    exit 1
fi

# Instalar/actualizar dependencias PHP
print_message "Instalando dependencias PHP para producción..."
if composer install --no-dev --optimize-autoloader --no-interaction; then
    print_success "Dependencias PHP instaladas"
else
    print_error "Error al instalar dependencias PHP"
    exit 1
fi

# Instalar/actualizar dependencias Node.js
if command -v npm &> /dev/null; then
    print_message "Instalando dependencias Node.js..."
    if npm ci --silent; then
        print_success "Dependencias Node.js instaladas"
    else
        print_warning "Error al instalar dependencias Node.js"
    fi
else
    print_warning "NPM no disponible, saltando dependencias Node.js"
fi

# Compilar assets para producción
if command -v npm &> /dev/null; then
    print_message "Compilando assets para producción..."
    if npm run build --silent; then
        print_success "Assets compilados para producción"
    else
        print_warning "Error al compilar assets"
    fi
else
    print_warning "NPM no disponible, saltando compilación de assets"
fi

# Ejecutar migraciones
print_message "Ejecutando migraciones de base de datos..."
if php artisan migrate --force --no-interaction; then
    print_success "Migraciones ejecutadas"
else
    print_error "Error al ejecutar migraciones"
    exit 1
fi

# Limpiar y cachear configuración
print_message "Optimizando aplicación para producción..."

# Limpiar caches existentes
php artisan cache:clear --no-interaction
php artisan config:clear --no-interaction
php artisan route:clear --no-interaction
php artisan view:clear --no-interaction

# Cachear configuración
if php artisan config:cache --no-interaction; then
    print_success "Configuración cacheada"
else
    print_warning "Error al cachear configuración"
fi

# Cachear rutas
if php artisan route:cache --no-interaction; then
    print_success "Rutas cacheadas"
else
    print_warning "Error al cachear rutas"
fi

# Cachear vistas
if php artisan view:cache --no-interaction; then
    print_success "Vistas cacheadas"
else
    print_warning "Error al cachear vistas"
fi

# Verificar configuración
print_message "Verificando configuración..."
if php artisan config:show | grep -q "APP_KEY"; then
    print_success "Configuración verificada"
else
    print_warning "Problemas en la configuración detectados"
fi

# Verificar que la aplicación funciona
print_message "Verificando que la aplicación funciona..."
if php artisan serve --host=0.0.0.0 --port=8000 &
then
    SERVER_PID=$!
    sleep 5
    
    if curl -f http://localhost:8000 > /dev/null 2>&1; then
        print_success "Aplicación funcionando correctamente"
        kill $SERVER_PID
    else
        print_error "La aplicación no responde correctamente"
        kill $SERVER_PID
        exit 1
    fi
else
    print_warning "No se pudo verificar la aplicación automáticamente"
fi

# Configurar permisos (solo en sistemas Unix)
if [[ "$OSTYPE" != "msys" && "$OSTYPE" != "win32" ]]; then
    print_message "Configurando permisos..."
    chmod -R 755 storage bootstrap/cache
    chmod -R 644 public
    print_success "Permisos configurados"
fi

# Generar reporte de despliegue
print_message "Generando reporte de despliegue..."
REPORT_FILE="deployment-reports/deploy-$(date +%Y%m%d-%H%M%S).txt"
mkdir -p deployment-reports

cat > "$REPORT_FILE" << EOF
🎬 CATÁLOGO DE PELÍCULAS - REPORTE DE DESPLIEGUE
================================================

📅 Fecha: $(date)
🔗 Commit: $(git rev-parse HEAD)
👤 Autor: $(git log -1 --pretty=format:'%an')
📝 Mensaje: $(git log -1 --pretty=format:'%s')

✅ DESPLIEGUE EXITOSO

🔧 Configuración:
- APP_ENV: $APP_ENV
- PHP Version: $(php -r "echo PHP_VERSION;")
- Composer Version: $(composer --version | cut -d' ' -f3)

📊 Estadísticas:
- Archivos modificados: $(git diff --name-only HEAD~1 HEAD | wc -l)
- Líneas agregadas: $(git diff --stat HEAD~1 HEAD | tail -1 | cut -d'+' -f2 | cut -d' ' -f1)
- Líneas eliminadas: $(git diff --stat HEAD~1 HEAD | tail -1 | cut -d'-' -f2 | cut -d' ' -f1)

🚀 La aplicación está lista para producción
EOF

print_success "Reporte generado: $REPORT_FILE"

# Mensaje final
echo -e "${GREEN}"
echo "🎉 ================================================ 🎉"
echo "   DESPLIEGUE COMPLETADO EXITOSAMENTE"
echo "🎉 ================================================ 🎉"
echo -e "${NC}"

print_success "La aplicación está desplegada y lista para producción"
print_message "Para verificar el estado, ejecuta:"
echo -e "${YELLOW}  php artisan config:show${NC}"
echo -e "${YELLOW}  php artisan route:list${NC}"
echo -e "${YELLOW}  php artisan migrate:status${NC}"

print_message "Para monitorear logs:"
echo -e "${YELLOW}  tail -f storage/logs/laravel.log${NC}"

print_warning "Recuerda configurar tu servidor web (Nginx/Apache) para servir la aplicación"

echo -e "${BLUE}"
echo "📚 Documentación de despliegue:"
echo "  - DEPLOYMENT_GUIDE.md - Guía completa de despliegue"
echo "  - API_DOCUMENTATION.md - Documentación de la API"
echo -e "${NC}"

print_success "¡Despliegue completado! 🚀"
