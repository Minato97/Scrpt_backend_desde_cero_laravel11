# 🚀 Laravel Backend Complete Setup

Herramienta de automatización que levanta un proyecto **Laravel 11** completo con Docker y genera todo el backend (modelos, migraciones, controladores, FormRequests, Resources, rutas y seeders) a partir de un diagrama de base de datos creado en **MySQL Workbench** (`.mwb`).

---

## 📋 Requisitos previos

Antes de ejecutar el script asegúrate de tener instalado:

| Herramienta | Versión mínima | Verificar con |
|---|---|---|
| Docker | 20+ | `docker --version` |
| Docker Compose | v2 | `docker compose version` |
| Python | 3.8+ | `python3 --version` |
| Git | cualquier | `git --version` |

También necesitas tener en el mismo directorio:

```
backend-api-laravel11-main.zip  ← proyecto Laravel 11 base con docker-compose.yml
laravel_generator.py            ← generador de código
setup_laravel.py                ← script principal (este)
tu_modelo.mwb                   ← tu diagrama de Workbench
```

---

## ▶️ Cómo ejecutar

```bash
python3 setup_laravel.py
```

El script es interactivo y pedirá:

1. **Nombre del proyecto** — se crea una carpeta con ese nombre y se usa como prefijo de todos los contenedores Docker
2. **Nombre de la base de datos** — si se deja vacío usa el nombre del proyecto
3. **Ruta al archivo `.mwb`** — ruta completa o relativa al modelo de Workbench *(obligatorio)*
4. **URL del repositorio Git** — opcional, para hacer push automático al finalizar

> Los puertos se asignan por default: MySQL en `3306`, Redis en `6379`. No se pregunta al usuario para simplificar la configuración.

---

## ⚙️ Fases del proceso

```
FASE 1 → Descomprimir y configurar el proyecto Laravel 11 base
FASE 2 → Levantar contenedores Docker (app + nginx + mysql + phpmyadmin + redis)
FASE 3 → Instalar dependencias Composer, generar APP_KEY y JWT_SECRET
FASE 4 → Parsear el .mwb y generar todo el código backend
FASE 5 → Push al repositorio Git (opcional)
```

Al finalizar el backend queda corriendo con:

| Servicio | URL / Host |
|---|---|
| API Laravel | http://localhost:8000 |
| phpMyAdmin | http://localhost:8080 |
| MySQL | localhost:3306 |
| Redis | localhost:6379 |

---

## 🐳 Contenedores Docker

El `docker-compose.yml` levanta **5 servicios**, todos nombrados con el prefijo del proyecto:

| Servicio | Imagen | Descripción |
|---|---|---|
| `{proyecto}_app` | PHP 8.2 + FPM | Contenedor principal de Laravel |
| `{proyecto}_nginx` | nginx:latest | Servidor web, expone el puerto 8000 |
| `{proyecto}_mysql` | mysql:8.0 | Base de datos MySQL |
| `{proyecto}_phpmyadmin` | phpmyadmin:latest | Interfaz web de administración DB |
| `{proyecto}_redis` | redis:latest | Cache, sesiones y colas |

### Redis configurado automáticamente en `.env`

El script configura Laravel 11 para usar Redis en los tres drivers principales:

```dotenv
REDIS_HOST=redis
REDIS_PORT=6379
CACHE_STORE=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis
```

---

## 🆕 Novedades en Laravel 11

Esta herramienta está diseñada específicamente para **Laravel 11**. Los cambios más importantes respecto a versiones anteriores que afectan la generación de código:

### Estructura simplificada
Laravel 11 elimina varios archivos que existían en Laravel 10:
- Ya no existe `app/Http/Kernel.php` — el middleware se registra en `bootstrap/app.php`
- Ya no existe `app/Providers/RouteServiceProvider.php` — las rutas se cargan automáticamente
- El archivo `routes/api.php` **no existe por defecto** — se activa con `php artisan install:api`

### API routes con `install:api`
El script base ya viene configurado con las rutas API activadas. Si lo haces manualmente:

```bash
php artisan install:api
```

Esto crea `routes/api.php` y registra el prefijo `/api` automáticamente sin necesidad de `RouteServiceProvider`.

### Migraciones
Laravel 11 incluye por defecto las migraciones de `users`, `cache` y `jobs`. El generador respeta esto: **no crea una migración nueva para `users`**, sino una migración `add_columns` que solo agrega los campos extras definidos en tu Workbench.

---

## 🔐 Autenticación con Sanctum

Esta herramienta usa **Laravel Sanctum** como sistema de autenticación de API — la opción recomendada y oficial en Laravel 11.

### ¿Por qué Sanctum y no JWT?

| Característica | Sanctum | JWT |
|---|---|---|
| Mantenimiento | Oficial Laravel | Paquete de terceros |
| Instalación en L11 | Incluido (`install:api`) | Requiere `php-open-source-saver/jwt-auth` |
| Tipo de token | Opaco (guardado en DB) | Firmado (stateless) |
| Revocación inmediata | ✅ Sí | ⚠️ Requiere blacklist |
| Multi-dispositivo | ✅ Token por dispositivo | ❌ No nativo |
| Ideal para | Apps móviles, SPAs | Microservicios |

**Sanctum es la elección correcta** para APIs consumidas por apps móviles (Flutter, React Native) o SPAs (Vue, React, Next.js). JWT solo tiene ventaja real en arquitecturas de microservicios donde no hay base de datos compartida.

### Cómo proteger rutas con Sanctum

En `routes/api.php`, envuelve las rutas protegidas con el middleware `auth:sanctum`:

```php
use Illuminate\Support\Facades\Route;

// Rutas públicas
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// Rutas protegidas
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::apiResource('reportes', ReportController::class);
    Route::apiResource('centros-reciclaje', CentrosreciclajeController::class);
    // ... resto de rutas generadas
});
```

### Login y generación de token

```php
// En AuthController@login
public function login(Request $request)
{
    if (!Auth::attempt($request->only('email', 'password'))) {
        return response()->json(['message' => 'Credenciales incorrectas'], 401);
    }

    $user = Auth::user();
    $token = $user->createToken('auth_token')->plainTextToken;

    return response()->json([
        'access_token' => $token,
        'token_type'   => 'Bearer',
        'user'         => $user,
    ]);
}

// En AuthController@logout
public function logout(Request $request)
{
    $request->user()->currentAccessToken()->delete();
    return response()->json(['message' => 'Sesión cerrada']);
}
```

El cliente manda el token en cada request:

```
Authorization: Bearer 1|abc123xyz...
```

---

## 📐 Lo que genera automáticamente

Por cada tabla del modelo Workbench se generan **5 archivos**:

### 1. Migración
- Tipos correctos, nullable, defaults y foreign keys con sintaxis moderna `foreignId()->constrained()`
- Detección automática de `SoftDeletes` si existe columna `deleted_at`
- **Para la tabla `users`**: genera `add_columns_to_users_table` en lugar de `create_users_table` — agrega solo los campos que no trae la migración base de Laravel

### 2. Modelo Eloquent
- `$fillable` con todos los campos no automáticos
- `$casts` inferidos por tipo de columna (`datetime`, `boolean`, `decimal`, etc.)
- Relaciones `belongsTo` y `hasMany` detectadas automáticamente desde las FKs del diagrama
- `use SoftDeletes` si la tabla tiene columna `deleted_at`
- **La tabla `users` no genera modelo** — se respeta el `User.php` existente de Laravel

### 3. Controlador API
- CRUD completo (`index`, `store`, `show`, `update`, `destroy`)
- Usa `StoreXxxRequest` y `UpdateXxxRequest` en lugar de `Request` inline
- Llama `$request->validated()` directamente — sin `$request->validate([...])` en el controlador
- Eager loading automático de relaciones con `->with([...])` en `index` y `->load([...])` en store/update/show

### 4. FormRequests — **nuevo**
Por cada tabla se generan **dos** FormRequests:

| Archivo | Uso | Comportamiento de `required` |
|---|---|---|
| `StoreXxxRequest.php` | Método `store()` | `required` en campos NOT NULL |
| `UpdateXxxRequest.php` | Método `update()` | `sometimes\|required` (PATCH-friendly) |

- Validaciones de tipo inferidas: `integer`, `numeric`, `string`, `date`, `boolean`, `array`
- Largo máximo incluido: `max:45`, `max:255`, etc.
- Validación `exists:tabla,id` automática para columnas FK
- Validación `unique:tabla,email` automática para campos de email (solo en Store)
- Método `messages()` vacío listo para personalizar

### 5. Seeder
- 10 registros de prueba con Faker en español (`es_MX`)
- Precarga de IDs de tablas relacionadas con `->pluck('id')` para respetar FKs
- Las tablas `users`, `roles` y `estatus` no generan seeder — se asume que tienen `UserSeeder`, `RolSeeder` y `EstatusSeeder` propios

### + Rutas y DatabaseSeeder
- `Route::apiResource()` por cada tabla en `routes/api.php`
- `DatabaseSeeder.php` con todas las llamadas en **orden topológico correcto** respetando dependencias de FK

---

## 📁 Estructura generada

```
<proyecto>/
├── app/
│   └── Http/
│       ├── Controllers/
│       │   └── Api/
│       │       ├── ReportController.php        ← CRUD con FormRequests
│       │       ├── CentrosreciclajeController.php
│       │       └── ...
│       └── Requests/                           ← nuevo
│           ├── StoreReportRequest.php
│           ├── UpdateReportRequest.php
│           ├── StoreCentrosreciclajeRequest.php
│           └── ...
├── app/
│   └── Models/
│       ├── Report.php                          ← con relaciones y casts
│       ├── Centrosreciclaje.php
│       └── ...
├── database/
│   ├── migrations/
│   │   ├── ..._create_roles_table.php          ← ordenadas por FK
│   │   ├── ..._create_estatus_table.php
│   │   ├── ..._add_columns_to_users_table.php  ← solo agrega campos extra
│   │   ├── ..._create_tipoResiduo_table.php
│   │   ├── ..._create_reportes_table.php
│   │   └── ...
│   └── seeders/
│       ├── DatabaseSeeder.php                  ← orden correcto de FK
│       ├── ReportSeeder.php                    ← 10 registros Faker es_MX
│       └── ...
└── routes/
    └── api.php                                 ← apiResource por tabla
```

---

## 🔢 Orden de migraciones

El generador ordena las migraciones usando un algoritmo **DFS topológico** sobre el grafo de dependencias FK. Cada migración recibe un timestamp con 1 segundo de diferencia, garantizando el orden correcto independientemente de cuándo se ejecute el generador.

Para tu modelo `vertederos` el orden resultante es:

```
roles            → sin dependencias
estatus          → sin dependencias
add_columns users → depende de roles y estatus
tipoResiduo      → sin dependencias
centrosReciclaje → sin dependencias
reportes         → depende de tipoResiduo, users, estatus, centrosReciclaje
guiasSeparacion  → sin dependencias
```

---

## ⚠️ REQUISITOS DEL MODELO EN WORKBENCH

> Esta es la parte más importante. Un modelo mal definido produce migraciones con errores, seeders con datos incorrectos o fallas al ejecutar. Sigue estas reglas al diseñar tu `.mwb`.

### 1. Asigna el tipo correcto a cada columna

**Nunca dejes el tipo en `VARCHAR` si el campo no es texto.** El script intenta corregir algunos casos obvios, pero no puede adivinar todos. Asigna el tipo manualmente en Workbench:

| Si el campo es... | Tipo que debes usar en Workbench |
|---|---|
| Llave primaria entera | `INT` o `BIGINT` con AI (Auto Increment) |
| Llave foránea | `INT` o `BIGINT` (mismo tipo que el PK referenciado) |
| Nombre, apellido, texto corto | `VARCHAR` |
| Descripción larga | `TEXT` |
| Precio, costo, monto | `DECIMAL` |
| Edad, cantidad, número entero | `INT` |
| Fecha (solo día/mes/año) | `DATE` |
| Fecha y hora | `DATETIME` |
| Solo hora | `TIME` |
| Verdadero / Falso | `TINYINT(1)` o `BOOLEAN` |
| Datos JSON | `JSON` |

---

### 2. ⚡ OBLIGATORIO: Define el largo (Length) en VARCHAR

Este es el error más común. Cuando agregas una columna de tipo `VARCHAR` en Workbench, **debes escribir el número de caracteres máximos** en el campo `Length`.

```
✅ CORRECTO                    ❌ INCORRECTO
VARCHAR(100)  → nombres        VARCHAR  → nombres (sin largo)
VARCHAR(255)  → descripcion    VARCHAR  → descripcion
VARCHAR(20)   → telefono       VARCHAR  → telefono
```

Si dejas `VARCHAR` sin largo, el script asigna `255` por default y la regla de validación quedará `max:255` aunque el campo sea corto.

**Largos recomendados según el tipo de dato:**

| Campo típico | Largo sugerido |
|---|---|
| Nombre, apellido | `100` |
| Email | `150` |
| Teléfono | `20` |
| Dirección | `255` |
| Ciudad, estado | `100` |
| Código postal | `10` |
| Título | `200` |
| Descripción corta | `255` |
| Contraseña (hash bcrypt) | `255` |
| UUID | `36` |
| Token | `64` o `255` |
| URL | `500` |

---

### 3. Define precisión y escala en DECIMAL

Para campos de tipo `DECIMAL` (precios, montos, coordenadas) debes definir:

- **Precision** — total de dígitos (enteros + decimales)
- **Scale** — cuántos de esos dígitos son decimales

```
DECIMAL(10, 2) → hasta 99,999,999.99  ← precios normales
DECIMAL(8, 2)  → hasta 999,999.99     ← precios menores
DECIMAL(10, 6) → hasta 9999.999999    ← coordenadas GPS
```

Si no defines precisión/escala, el script usa `DECIMAL(8,2)` por default.

---

### 4. Marca correctamente NOT NULL vs NULL

En Workbench la columna `NN` (Not Null) de la pestaña Columns determina si el campo es obligatorio:

- ✅ **Marcado (NN)** → campo obligatorio → `required` en Store / `sometimes|required` en Update → sin `->nullable()` en migración
- ☐ **Desmarcado** → campo opcional → `nullable` en ambos requests → `->nullable()` en migración

---

### 5. Define bien las Foreign Keys

Para que las relaciones entre tablas se generen correctamente:

1. La columna FK debe ser del **mismo tipo** que el PK al que apunta
2. Dibuja la relación en el diagrama (línea entre tablas) — no solo pongas la columna
3. Nombra las FK con el patrón `tabla_referenciada_id`
   - ✅ `roles_id`, `estatus_id`, `tipoResiduo_id`
   - ❌ `id_rol`, `rolID`, `fk1`

---

### 6. Columnas especiales reconocidas automáticamente

| Columna | Comportamiento |
|---|---|
| `id` (INT/BIGINT AI) | Se genera como `$table->id()` |
| `created_at`, `updated_at` | Se omiten — Laravel los maneja con `$table->timestamps()` |
| `deleted_at` | Activa `SoftDeletes` en el modelo y `$table->softDeletes()` |
| Columna terminada en `_id` | Se trata como FK automáticamente |
| Columna con "email" en el nombre | Agrega `->unique()` en migración y `unique:tabla,campo` en StoreRequest |

---

## 🌱 Seeders generados

Cada tabla (excepto `users`, `roles`, `estatus`) recibe un seeder con **10 registros de prueba** usando Faker en español (`es_MX`). El generador detecta el tipo de dato esperado por el nombre de la columna:

| Nombre de columna contiene... | Dato generado |
|---|---|
| `nombre`, `nombres` | Nombre de pila real |
| `apellido`, `apellido_paterno`, `apellido_materno` | Apellido real |
| `email`, `correo` | Email único válido |
| `telefono`, `celular` | Número telefónico |
| `cargo`, `puesto`, `especialidad` | Título de trabajo real |
| `precio`, `costo`, `monto`, `total` | Decimal (10.00 – 9999.99) |
| `fecha_*` | Fecha `Y-m-d` contextual (nacimiento, inicio, fin, etc.) |
| `hora_*` | Hora `H:i:s` |
| `foto`, `imagen` | URL de imagen (640x480) |
| `descripcion`, `comentario`, `nota` | Oración coherente |
| `password`, `contrasena` | Hash bcrypt |
| Columna FK (`*_id`) | ID aleatorio de la tabla referenciada con `pluck('id')` |

---

## 🐛 Errores comunes y soluciones

### Las migraciones fallan con "Table already exists" en users
**Causa:** La migración generada intenta crear `users` que ya existe en Laravel 11.
**Solución:** El generador ya maneja esto — genera `add_columns_to_users_table` en lugar de `create_users_table`. Si tienes una versión anterior del generador, actualiza a la versión actual.

### Las migraciones fallan con "Column not found" o "Unknown column"
**Causa:** Una FK apunta a una tabla que aún no existe.
**Solución:** Verifica que las relaciones estén bien dibujadas en Workbench. El script ordena las migraciones automáticamente por dependencias, pero necesita que las foreign keys estén definidas en el diagrama, no solo las columnas `_id`.

### Los seeders fallan con "SQLSTATE: foreign key constraint fails"
**Causa:** Se intenta insertar un registro con un `_id` que no existe en la tabla padre.
**Solución:** Corre los seeders en orden. El `DatabaseSeeder.php` generado ya maneja esto. Si ejecutas seeders manualmente asegúrate del orden de dependencias.

### Los seeders fallan con "Class not found"
**Causa:** El seeder fue copiado pero Composer no lo conoce.
**Solución:**
```bash
docker exec <container_app> composer dump-autoload
```

### Error de validación en API: "The X field is required"
**Causa:** Estás enviando un PATCH/PUT sin todos los campos y el StoreRequest tiene `required`.
**Solución:** Para actualizaciones parciales usa el endpoint `PATCH` — el `UpdateXxxRequest` generado usa `sometimes|required` que permite enviar solo los campos que cambian.

### Re-ejecutar solo los seeders sin borrar las tablas
```bash
docker exec <container_app> php artisan db:seed --force
```

### Re-ejecutar migraciones y seeders desde cero
```bash
docker exec <container_app> php artisan migrate:fresh --seed
```

---

## 📝 Comandos útiles

```bash
# Ver logs en tiempo real
docker compose -p <proyecto> logs -f

# Entrar al contenedor de la app
docker compose -p <proyecto> exec app bash

# Detener contenedores
docker compose -p <proyecto> down

# Reiniciar contenedores
docker compose -p <proyecto> restart

# Ver estado de los contenedores
docker compose -p <proyecto> ps

# Limpiar caché de Laravel
docker exec <container_app> php artisan cache:clear
docker exec <container_app> php artisan config:clear
docker exec <container_app> php artisan route:clear

# Ver rutas registradas
docker exec <container_app> php artisan route:list

# Crear token Sanctum manualmente (desde tinker)
docker exec <container_app> php artisan tinker
# >>> $user = App\Models\User::first(); $user->createToken('test')->plainTextToken;
```

---

## 📖 Resumen de cambios respecto a versión anterior

| Área | Antes | Ahora |
|---|---|---|
| Laravel | 10 | **11** |
| Autenticación | JWT (tymon/jwt-auth) | **Sanctum** (oficial) |
| Validación en controladores | `$request->validate([...])` inline | **FormRequests** separados |
| Archivos por tabla | 4 (migración, modelo, controlador, seeder) | **5** (+ StoreRequest + UpdateRequest) |
| Migración de `users` | `create_users_table` (conflicto) | **`add_columns_to_users_table`** |
| Orden de migraciones | Timestamp del momento de ejecución (posibles colisiones) | **Timestamps incrementales +1s** |
| Contenedores | app + nginx + mysql + phpmyadmin | **+ Redis** |
| Redis | No configurado | **Cache + sesiones + colas** |
| Nombres de contenedores | Fijos (`backend_api_*`) | **`{proyecto}_*`** (multi-proyecto) |
| Puerto MySQL | Preguntado al usuario | **3306 por default** |
| `sometimes\|required` en Update | ❌ No | ✅ Sí (PATCH-friendly) |
| `unique` en email | Solo migración | **Migración + StoreRequest** |