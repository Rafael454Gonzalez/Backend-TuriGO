# TuriGo - Backend API

Aplicación móvil de turismo local ecuatoriano. Backend Laravel con API REST.

## Requisitos

- PHP 8.2+
- Composer
- PostgreSQL o MySQL
- Node.js (para Vite)

## Instalación

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Configurar base de datos en `.env`:

```
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=backend_turigo
DB_USERNAME=root
DB_PASSWORD=
```

Ejecutar migraciones y seeders:

```bash
php artisan migrate --seed
php artisan storage:link
```

Iniciar servidor:

```bash
php artisan serve
```

## Credenciales de prueba

| Rol | Usuario | Correo | Contraseña |
|---|---|---|---|
| Admin | admin | admin@turigo.com | Admin123! |

## Arquitectura

```
app/
├── Http/
│   ├── Controllers/   # Auth, Admin, Turismo, Cliente, Public
│   ├── Requests/       # Validación de formularios
│   └── Resources/      # Transformación de respuestas JSON
├── Models/             # Eloquent ORM (11 modelos)
├── Services/           # Lógica de negocio
├── Repositories/       # Acceso a datos
├── Middleware/         # CheckRole (protección de rutas)
└── Providers/          # AppServiceProvider
```

## API Endpoints

### Públicos
```
GET  /api/biblioteca
GET  /api/biblioteca/por-tipo/{tipo}
GET  /api/biblioteca/por-tag/{tag}
GET  /api/biblioteca/{slug}
GET  /api/configuracion/grupo/{grupo}
GET  /api/configuracion/{clave}
GET  /api/apariencia
GET  /api/apariencia/pantalla/{pantalla}
GET  /api/media/{modelType}/{modelId}
```

### Autenticación
```
POST /api/auth/login
POST /api/auth/register
POST /api/auth/check-username
POST /api/auth/check-email
POST /api/auth/logout           (auth)
GET  /api/auth/perfil           (auth)
PUT  /api/auth/perfil           (auth)
```

### Turismo
```
GET  /api/turismo/categorias
GET  /api/turismo/clima?lat={lat}&lng={lng}
GET  /api/turismo/ruta?origin_lat={lat}&origin_lng={lng}&dest_lat={lat}&dest_lng={lng}
GET  /api/turismo/lugares/{id}
GET  /api/turismo/{tipo}        (zonas|hoteles|restaurantes)
POST /api/turismo/lugares/{id}/comentarios  (auth)
GET  /api/turismo/lugares/{id}/comentarios  (auth)
```

### Favoritos (auth)
```
GET  /api/favoritos
POST /api/favoritos/{lugarId}/toggle
GET  /api/favoritos/{lugarId}/check
```

### Admin (auth + role:admin)
```
GET/POST    /api/admin/categorias
GET/PUT/DEL /api/admin/categorias/{id}
GET/POST    /api/admin/subcategorias
GET/PUT/DEL /api/admin/subcategorias/{id}
GET/POST    /api/admin/lugares
GET/PUT/DEL /api/admin/lugares/{id}
POST        /api/admin/lugares/{id}/toggle-status
GET         /api/admin/comentarios/pendientes
POST        /api/admin/comentarios/{id}/aprobar
POST        /api/admin/comentarios/{id}/rechazar
DEL         /api/admin/comentarios/{id}
GET/POST    /api/admin/biblioteca
GET/PUT/DEL /api/admin/biblioteca/{id}
POST        /api/admin/biblioteca/{id}/toggle
POST        /api/admin/biblioteca/upload
PUT         /api/admin/apariencia/branding
PUT         /api/admin/apariencia/tema
GET/PUT     /api/admin/configuracion
GET         /api/admin/configuracion/{id}/historial
POST        /api/admin/configuracion/{id}/restaurar
GET/POST    /api/admin/configuracion/exportar|importar
POST/DEL    /api/admin/media/asociar|desasociar
POST        /api/admin/upload
```

## Modelos de datos

- **roles** → users (role_id)
- **users** → comentarios, favoritos, biblioteca_multimedia
- **categorias** → subcategorias, lugares
- **subcategorias** → lugares
- **lugares** → comentarios, favoritos
- **biblioteca_multimedia** → configuraciones, media_morph (polimórfico)
- **configuraciones** → configuracion_historial

## Funcionalidades nativas integradas

- GPS (expo-location): captura ubicación en registro
- Mapas (react-native-maps Google): visualización y rutas
- Cámara/Galería (expo-image-picker): subida de imágenes
- Clima (Open-Meteo API): consulta meteorológica
- Rutas (OSRM API): cálculo de distancia entre puntos
- Almacenamiento local (AsyncStorage): sesión persistente
