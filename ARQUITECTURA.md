# 🏗️ Arquitectura del Sistema - Catálogo de Películas

## Diagrama de Componentes

```
┌─────────────────────────────────────────────────────────────────┐
│                        FRONTEND (Vista)                        │
├─────────────────────────────────────────────────────────────────┤
│  ┌─────────────────┐  ┌─────────────────┐  ┌─────────────────┐  │
│  │   Dashboard     │  │  CRUD Movies    │  │   Favorites     │  │
│  │   (Principal)   │  │   (Local)       │  │   (OMDb API)    │  │
│  └─────────────────┘  └─────────────────┘  └─────────────────┘  │
│           │                     │                     │         │
│  ┌─────────────────┐  ┌─────────────────┐  ┌─────────────────┐  │
│  │  Search Form    │  │  Create/Edit    │  │  Favorites List │  │
│  │  (External)     │  │  Forms          │  │  Management     │  │
│  └─────────────────┘  └─────────────────┘  └─────────────────┘  │
└─────────────────────────────────────────────────────────────────┘
                                │
                                ▼
┌─────────────────────────────────────────────────────────────────┐
│                    CONTROLADORES (Lógica)                      │
├─────────────────────────────────────────────────────────────────┤
│  ┌─────────────────┐  ┌─────────────────┐  ┌─────────────────┐  │
│  │  Dashboard      │  │  Movie          │  │  ExternalMovie  │  │
│  │  Controller     │  │  Controller     │  │  Controller     │  │
│  └─────────────────┘  └─────────────────┘  └─────────────────┘  │
│           │                     │                     │         │
│  ┌─────────────────┐  ┌─────────────────┐  ┌─────────────────┐  │
│  │  Favorite       │  │  Profile        │  │  Auth           │  │
│  │  Controller     │  │  Controller     │  │  Controllers    │  │
│  └─────────────────┘  └─────────────────┘  └─────────────────┘  │
└─────────────────────────────────────────────────────────────────┘
                                │
                                ▼
┌─────────────────────────────────────────────────────────────────┐
│                      MODELOS (Datos)                           │
├─────────────────────────────────────────────────────────────────┤
│  ┌─────────────────┐  ┌─────────────────┐  ┌─────────────────┐  │
│  │      User       │  │     Movie       │  │    Favorite     │  │
│  │   (Laravel      │  │   (CRUD Local)  │  │  (OMDb API)     │  │
│  │    Breeze)      │  │                 │  │                 │  │
│  └─────────────────┘  └─────────────────┘  └─────────────────┘  │
└─────────────────────────────────────────────────────────────────┘
                                │
                                ▼
┌─────────────────────────────────────────────────────────────────┐
│                    BASE DE DATOS (SQLite)                      │
├─────────────────────────────────────────────────────────────────┤
│  ┌─────────────────┐  ┌─────────────────┐  ┌─────────────────┐  │
│  │     users       │  │     movies      │  │   favorites     │  │
│  │   (Auth Data)   │  │  (Local CRUD)   │  │  (User Favorites│  │
│  │                 │  │                 │  │   from OMDb)    │  │
│  └─────────────────┘  └─────────────────┘  └─────────────────┘  │
└─────────────────────────────────────────────────────────────────┘
                                │
                                ▼
┌─────────────────────────────────────────────────────────────────┐
│                    SERVICIOS EXTERNOS                          │
├─────────────────────────────────────────────────────────────────┤
│  ┌─────────────────────────────────────────────────────────────┐ │
│  │                    OMDb API                                 │ │
│  │  • Búsqueda de películas                                    │ │
│  │  • Obtención de posters                                     │ │
│  │  • Información detallada                                    │ │
│  │  • Paginación de resultados                                 │ │
│  └─────────────────────────────────────────────────────────────┘ │
└─────────────────────────────────────────────────────────────────┘
```

## Flujo de Datos

### 1. Búsqueda de Películas Externas
```
Usuario → Search Form → ExternalMovieController → DashboardController → OMDb API → Dashboard View
```

### 2. CRUD de Películas Locales
```
Usuario → Movie Forms → MovieController → Movie Model → SQLite → Movie Views
```

### 3. Sistema de Favoritos
```
Usuario → Add to Favorites → FavoriteController → Favorite Model → SQLite → Dashboard View
```

## Tecnologías por Capa

### 🎨 Frontend
- **Tailwind CSS**: Estilos y diseño responsivo
- **Alpine.js**: Interactividad JavaScript
- **Blade Templates**: Motor de plantillas
- **Vite**: Compilación de assets

### ⚙️ Backend
- **Laravel 12**: Framework PHP
- **Eloquent ORM**: Mapeo objeto-relacional
- **Laravel Breeze**: Autenticación
- **HTTP Client**: Consumo de APIs

### 🗄️ Base de Datos
- **SQLite**: Base de datos local
- **Migraciones**: Control de versiones de esquema
- **Relaciones**: Foreign keys y constraints

### 🌐 APIs Externas
- **OMDb API**: Base de datos de películas
- **HTTP Requests**: Comunicación asíncrona
- **Error Handling**: Manejo de fallos de API

## Patrones de Diseño Utilizados

### 1. **MVC (Model-View-Controller)**
- Separación clara de responsabilidades
- Modelos para lógica de datos
- Vistas para presentación
- Controladores para lógica de negocio

### 2. **Repository Pattern (Implícito)**
- Eloquent ORM actúa como repositorio
- Abstracción de acceso a datos
- Fácil testing y mantenimiento

### 3. **Service Layer (Parcial)**
- Controladores manejan lógica de negocio
- Separación entre lógica de presentación y datos
- Reutilización de código

## Seguridad Implementada

### 🔐 Autenticación
- Middleware `auth` en rutas protegidas
- Laravel Breeze para gestión de usuarios
- Protección CSRF en formularios

### 🛡️ Validación
- Validación en frontend (HTML5)
- Validación en backend (Laravel Rules)
- Sanitización de datos de entrada

### 🔒 Autorización
- Usuarios solo pueden ver sus propios favoritos
- Protección contra acceso no autorizado
- Validación de ownership en operaciones

## Performance y Optimización

### ⚡ Caching
- Cache de configuración de Laravel
- Optimización de consultas Eloquent
- Compilación de assets con Vite

### 📊 Consultas Optimizadas
- Uso de `select()` para campos específicos
- Eager loading cuando es necesario
- Paginación eficiente

### 🚀 Assets
- Compilación con Vite para desarrollo rápido
- Minificación en producción
- Tree shaking para JavaScript

---

**Esta arquitectura garantiza escalabilidad, mantenibilidad y una excelente experiencia de usuario.**
