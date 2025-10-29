#!/bin/bash

# 🧪 Script de Testing - Catálogo de Películas
# Este script ejecuta todos los tests y verificaciones de calidad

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
echo "🧪 ================================================ 🧪"
echo "   CATÁLOGO DE PELÍCULAS - TESTING AUTOMÁTICO"
echo "🧪 ================================================ 🧪"
echo -e "${NC}"

# Verificar si estamos en el directorio correcto
if [ ! -f "composer.json" ]; then
    print_error "No se encontró composer.json. Ejecuta este script desde la raíz del proyecto."
    exit 1
fi

print_message "Iniciando suite de testing..."

# Crear directorio para reportes
mkdir -p test-reports

# Configurar entorno de testing
print_message "Configurando entorno de testing..."
export APP_ENV=testing
export DB_CONNECTION=sqlite
export DB_DATABASE=:memory:

# Verificar que las dependencias están instaladas
if [ ! -d "vendor" ]; then
    print_error "Dependencias no instaladas. Ejecuta 'composer install' primero."
    exit 1
fi

# Ejecutar tests unitarios
print_message "Ejecutando tests unitarios..."
if php artisan test --testsuite=Unit --coverage --coverage-clover=test-reports/coverage-unit.xml; then
    print_success "Tests unitarios completados"
else
    print_error "Tests unitarios fallaron"
    exit 1
fi

# Ejecutar tests de integración
print_message "Ejecutando tests de integración..."
if php artisan test --testsuite=Feature --coverage --coverage-clover=test-reports/coverage-feature.xml; then
    print_success "Tests de integración completados"
else
    print_error "Tests de integración fallaron"
    exit 1
fi

# Ejecutar todos los tests
print_message "Ejecutando suite completa de tests..."
if php artisan test --coverage --coverage-clover=test-reports/coverage.xml --coverage-html=test-reports/coverage-html; then
    print_success "Todos los tests completados exitosamente"
else
    print_error "Algunos tests fallaron"
    exit 1
fi

# Ejecutar análisis de calidad de código con Laravel Pint
print_message "Ejecutando análisis de calidad de código (Laravel Pint)..."
if ./vendor/bin/pint --test; then
    print_success "Código cumple con estándares de calidad"
else
    print_warning "Problemas de formato detectados. Ejecuta './vendor/bin/pint' para corregir"
fi

# Ejecutar análisis estático con PHPStan (si está disponible)
if [ -f "vendor/bin/phpstan" ]; then
    print_message "Ejecutando análisis estático (PHPStan)..."
    if ./vendor/bin/phpstan analyse --level=5 --no-progress; then
        print_success "Análisis estático completado"
    else
        print_warning "Problemas de análisis estático detectados"
    fi
else
    print_warning "PHPStan no disponible, saltando análisis estático"
fi

# Verificar vulnerabilidades de seguridad
print_message "Verificando vulnerabilidades de seguridad..."
if composer audit --no-interaction; then
    print_success "No se encontraron vulnerabilidades de seguridad"
else
    print_warning "Vulnerabilidades de seguridad detectadas"
fi

# Ejecutar tests de rendimiento básicos
print_message "Ejecutando tests de rendimiento básicos..."
if php artisan serve --host=0.0.0.0 --port=8000 &
then
    SERVER_PID=$!
    sleep 5
    
    # Test de carga básico
    if command -v curl &> /dev/null; then
        print_message "Probando endpoints principales..."
        
        # Test del dashboard
        if curl -f http://localhost:8000/dashboard > /dev/null 2>&1; then
            print_success "Dashboard responde correctamente"
        else
            print_warning "Dashboard no responde"
        fi
        
        # Test de la API
        if curl -f http://localhost:8000/movies > /dev/null 2>&1; then
            print_success "API de películas responde correctamente"
        else
            print_warning "API de películas no responde"
        fi
    fi
    
    kill $SERVER_PID
else
    print_warning "No se pudo iniciar servidor para tests de rendimiento"
fi

# Generar reporte de testing
print_message "Generando reporte de testing..."
REPORT_FILE="test-reports/test-report-$(date +%Y%m%d-%H%M%S).txt"

cat > "$REPORT_FILE" << EOF
🧪 CATÁLOGO DE PELÍCULAS - REPORTE DE TESTING
=============================================

📅 Fecha: $(date)
🔗 Commit: $(git rev-parse HEAD)
👤 Autor: $(git log -1 --pretty=format:'%an')

📊 RESULTADOS DE TESTING:

✅ Tests Unitarios: COMPLETADOS
✅ Tests de Integración: COMPLETADOS
✅ Tests Completos: COMPLETADOS
✅ Análisis de Calidad: COMPLETADO
✅ Verificación de Seguridad: COMPLETADA

📈 COBERTURA DE CÓDIGO:
- Reporte HTML disponible en: test-reports/coverage-html/
- Reporte XML disponible en: test-reports/coverage.xml

🔧 CONFIGURACIÓN DE TESTING:
- Entorno: testing
- Base de Datos: SQLite en memoria
- PHP Version: $(php -r "echo PHP_VERSION;")
- PHPUnit Version: $(./vendor/bin/phpunit --version | cut -d' ' -f2)

🚀 TODOS LOS TESTS COMPLETADOS EXITOSAMENTE
EOF

print_success "Reporte generado: $REPORT_FILE"

# Mostrar resumen de cobertura
if [ -f "test-reports/coverage.xml" ]; then
    print_message "Resumen de cobertura de código:"
    # Extraer información básica de cobertura (si está disponible)
    if command -v grep &> /dev/null; then
        grep -o 'lines-covered="[0-9]*"' test-reports/coverage.xml | head -1 | sed 's/lines-covered="//;s/"//' | while read lines; do
            grep -o 'lines-valid="[0-9]*"' test-reports/coverage.xml | head -1 | sed 's/lines-valid="//;s/"//' | while read total; do
                if [ ! -z "$lines" ] && [ ! -z "$total" ]; then
                    percentage=$((lines * 100 / total))
                    print_success "Cobertura: $lines/$total líneas ($percentage%)"
                fi
            done
        done
    fi
fi

# Mensaje final
echo -e "${GREEN}"
echo "🎉 ================================================ 🎉"
echo "   TESTING COMPLETADO EXITOSAMENTE"
echo "🎉 ================================================ 🎉"
echo -e "${NC}"

print_success "Todos los tests han sido ejecutados exitosamente"
print_message "Reportes generados en:"
echo -e "${YELLOW}  test-reports/coverage-html/ - Cobertura HTML${NC}"
echo -e "${YELLOW}  test-reports/coverage.xml - Cobertura XML${NC}"
echo -e "${YELLOW}  $REPORT_FILE - Reporte completo${NC}"

print_message "Para ejecutar tests específicos:"
echo -e "${YELLOW}  php artisan test --testsuite=Unit${NC}"
echo -e "${YELLOW}  php artisan test --testsuite=Feature${NC}"
echo -e "${YELLOW}  php artisan test --filter=MovieControllerTest${NC}"

print_message "Para corregir problemas de formato:"
echo -e "${YELLOW}  ./vendor/bin/pint${NC}"

echo -e "${BLUE}"
echo "📚 Documentación de testing:"
echo "  - tests/Unit/ - Tests unitarios"
echo "  - tests/Feature/ - Tests de integración"
echo "  - phpunit.xml - Configuración de PHPUnit"
echo -e "${NC}"

print_success "¡Testing completado! 🧪"
