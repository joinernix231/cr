# 🎬 Catálogo de Películas - Documentación Técnica

## 📋 Resumen del Proyecto

Aplicación web desarrollada en **Laravel 12** que permite a los usuarios gestionar un catálogo personal de películas con funcionalidades de búsqueda externa, CRUD completo y sistema de favoritos. La aplicación integra la API de OMDb para obtener información dinámica de películas y posters.

## 🛠️ Stack Tecnológico

### Backend
- **Laravel 12.0** - Framework PHP moderno
- **PHP 8.2+** - Lenguaje de programación
- **SQLite** - Base de datos (desarrollo)
- **Laravel Breeze** - Sistema de autenticación
- **Laravel Pint** - Formateador de código PHP

### Frontend
- **Tailwind CSS 3.1** - Framework de CSS utilitario
- **Alpine.js 3.4** - Framework JavaScript ligero
- **Vite 7.0** - Herramienta de build moderna
- **Blade Templates** - Motor de plantillas de Laravel

### APIs Externas
- **OMDb API** - Base de datos de películas y series

### Herramientas de Desarrollo
- **Laravel Sail** - Entorno de desarrollo con Docker
- **Laravel Pail** - Monitor de logs en tiempo real
- **PHPUnit** - Testing framework
- **Concurrently** - Ejecución de múltiples procesos

## 🏗️ Arquitectura del Proyecto

### Estructura de Base de Datos

#### Tabla `movies` (CRUD Local)
```sql
- id (Primary Key)
- title (string) - Título de la película
- director (text, nullable) - Director
- genre (text, nullable) - Género
- poster (string, nullable) - URL del poster
- year (year, nullable) - Año de estreno
- timestamps (created_at, updated_at)
```

#### Tabla `favorites` (Películas Favoritas)
```sql
- id (Primary Key)
- user_id (Foreign Key) - Referencia a users
- imdb_id (string) - ID de IMDB
- title (string) - Título
- year (string, nullable) - Año
- poster (string, nullable) - URL del poster
- timestamps (created_at, updated_at)
```

#### Tabla `users` (Laravel Breeze)
```sql
- id, name, email, email_verified_at, password, remember_token
- timestamps (created_at, updated_at)
```

### Controladores Principales

#### 1. `DashboardController`
- **Propósito**: Punto central de la aplicación
- **Funcionalidades**:
  - Integración con OMDb API
  - Búsqueda de películas externas
  - Paginación de resultados
  - Manejo de errores de API
  - Visualización de favoritos del usuario

#### 2. `MovieController` (CRUD Local)
- **Métodos**:
  - `index()` - Listar películas locales
  - `create()` - Formulario de creación
  - `store()` - Guardar nueva película
  - `edit()` - Formulario de edición
  - `update()` - Actualizar película
  - `destroy()` - Eliminar película

#### 3. `ExternalMovieController`
- **Métodos**:
  - `searchForm()` - Formulario de búsqueda
  - `search()` - Procesar búsqueda y redirigir al dashboard

#### 4. `FavoriteController`
- **Métodos**:
  - `store()` - Agregar a favoritos
  - `destroy()` - Eliminar de favoritos
  - `index()` - Listar favoritos

## 🎯 Funcionalidades Implementadas

### ✅ Autenticación de Usuarios
- Registro de usuarios
- Inicio de sesión
- Cierre de sesión
- Protección de rutas con middleware `auth`
- Gestión de perfil de usuario

### ✅ CRUD de Películas Locales
- **Crear**: Formulario con validaciones
- **Leer**: Listado con posters y información
- **Actualizar**: Edición de películas existentes
- **Eliminar**: Borrado con confirmación
- **Validaciones**: Campos requeridos y formatos

### ✅ Integración con API Externa (OMDb)
- Búsqueda de películas por título
- Obtención de posters automáticamente
- Manejo de errores de API
- Paginación de resultados
- Integración visual en el dashboard

### ✅ Sistema de Favoritos
- Agregar películas de API externa a favoritos
- Listado de películas favoritas
- Eliminar de favoritos
- Prevención de duplicados con `firstOrCreate()`

### ✅ Interfaz de Usuario
- **Diseño Responsivo**: Adaptable a móviles y desktop
- **Tailwind CSS**: Estilos modernos y consistentes
- **Componentes Reutilizables**: Layouts y componentes Blade
- **UX Intuitiva**: Navegación clara y feedback visual
- **Formularios Validados**: Mensajes de error y éxito

## 🔧 Configuración del Proyecto

### Variables de Entorno Requeridas
```env
OMDB_API_KEY=tu_api_key_aqui
DB_CONNECTION=sqlite
DB_DATABASE=/path/to/database.sqlite
```

### Comandos de Instalación
```bash
# Instalar dependencias PHP
composer install

# Instalar dependencias Node.js
npm install

# Configurar base de datos
php artisan migrate

# Compilar assets
npm run build

# Ejecutar en desarrollo
composer run dev
```

## 📱 Características de UX/UI

### Dashboard Principal
- **Búsqueda Integrada**: Formulario en la parte superior
- **Títulos Dinámicos**: Cambian según el contexto (búsqueda vs recomendaciones)
- **Grid Responsivo**: Adaptable de 2 a 6 columnas según pantalla
- **Paginación**: Navegación entre páginas de resultados
- **Estados Vacíos**: Mensajes informativos cuando no hay datos

### Gestión de Películas
- **Vista de Tarjetas**: Posters prominentes con información
- **Acciones Rápidas**: Botones para agregar a favoritos
- **Feedback Visual**: Mensajes de éxito/error
- **Navegación Intuitiva**: Breadcrumbs y enlaces claros

## 🚀 Puntos Destacados de la Implementación

### 1. **Arquitectura Limpia**
- Separación clara de responsabilidades
- Controladores enfocados en una funcionalidad específica
- Modelos con relaciones bien definidas

### 2. **Integración de APIs**
- Manejo robusto de errores de API externa
- Fallbacks para imágenes no disponibles
- Paginación eficiente de resultados

### 3. **Seguridad**
- Validación de datos en frontend y backend
- Protección CSRF en formularios
- Autenticación requerida para todas las operaciones

### 4. **Performance**
- Consultas optimizadas con Eloquent
- Lazy loading de relaciones
- Assets compilados con Vite

### 5. **Mantenibilidad**
- Código bien documentado
- Estructura de archivos clara
- Uso de convenciones de Laravel

## 🧪 Testing

El proyecto incluye:
- **PHPUnit** configurado para testing
- Tests de autenticación (Laravel Breeze)
- Tests de perfil de usuario
- Estructura preparada para tests de funcionalidades

## 📊 Métricas del Proyecto

- **Líneas de Código**: ~2,000+ líneas
- **Controladores**: 4 principales
- **Modelos**: 3 (User, Movie, Favorite)
- **Vistas**: 15+ templates Blade
- **Rutas**: 15+ endpoints
- **Migraciones**: 6 tablas

## 🔮 Posibles Mejoras Futuras

1. **Cache de API**: Implementar Redis para cachear resultados de OMDb
2. **Búsqueda Avanzada**: Filtros por género, año, director
3. **Recomendaciones**: Sistema de recomendaciones basado en favoritos
4. **Exportación**: Exportar catálogo a PDF/Excel
5. **API REST**: Endpoints para aplicación móvil
6. **Notificaciones**: Sistema de notificaciones en tiempo real

---

**Desarrollado con ❤️ usando Laravel 12, Tailwind CSS y las mejores prácticas de desarrollo web moderno.**
