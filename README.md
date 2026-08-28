# La Buena Mesa API

API RESTful para administrar el menú del restaurante **La Buena Mesa**. Construida con Laravel 13 y PHP 8.3 o posterior. Incluye categorías, sucursales, disponibilidad, validación, paginación, seeders y pruebas automatizadas.

## Requisitos e instalación

- PHP 8.3 o posterior con PDO y SQLite (o MySQL)
- Composer 2

```bash
unzip la-buena-mesa-api.zip
cd la-buena-mesa-api
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

La API estará disponible en `http://127.0.0.1:8000/api`. En Windows, cree manualmente el archivo vacío `database/database.sqlite` si `touch` no está disponible. Para reiniciar los datos use `php artisan migrate:fresh --seed`.

### Uso con MySQL

Cree una base de datos y cambie estas variables en `.env`; después ejecute `php artisan migrate --seed`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=la_buena_mesa
DB_USERNAME=root
DB_PASSWORD=
```

## Endpoints

Envíe `Accept: application/json`. POST, PUT y PATCH requieren también `Content-Type: application/json`.

| Método | Endpoint | Descripción |
|---|---|---|
| GET | `/api/menu-items` | Lista paginada de platillos |
| GET | `/api/menu-items/{id}` | Obtiene un platillo |
| POST | `/api/menu-items` | Crea un platillo |
| PUT/PATCH | `/api/menu-items/{id}` | Actualiza un platillo |
| DELETE | `/api/menu-items/{id}` | Elimina un platillo |
| GET | `/api/menu-items/category/{category}` | Filtra por ID o slug de categoría |

El listado acepta `available=true|false`, `branch_id=1`, `per_page=15` y `page=1`.

```bash
curl "http://127.0.0.1:8000/api/menu-items?available=true&per_page=10" \
  -H "Accept: application/json"
```

### Crear un platillo

```bash
curl -X POST http://127.0.0.1:8000/api/menu-items \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{
    "category_id": 2,
    "branch_id": 1,
    "name": "Risotto tropical",
    "slug": "risotto-tropical",
    "description": "Risotto con coco, camarón y piña asada.",
    "price": 18.90,
    "is_available": true,
    "image_url": "https://example.com/risotto.jpg"
  }'
```

Son obligatorios `category_id`, `name`, `slug` y `price`. `slug` debe ser único. El precio admite hasta dos decimales.

### Actualizar y eliminar

```bash
curl -X PATCH http://127.0.0.1:8000/api/menu-items/1 \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"price": 13.25, "is_available": false}'

curl -X DELETE http://127.0.0.1:8000/api/menu-items/1 \
  -H "Accept: application/json"
```

`PATCH` acepta únicamente los campos que cambian. `PUT` requiere `category_id`, `name`, `slug` y `price`. Una eliminación correcta responde HTTP 204; recursos inexistentes responden 404 y datos inválidos 422.

## Estructura principal

```text
app/
├── Http/Controllers/Api/MenuItemController.php
├── Http/Requests/StoreMenuItemRequest.php
├── Http/Requests/UpdateMenuItemRequest.php
├── Http/Resources/MenuItemResource.php
└── Models/{Branch,Category,MenuItem}.php
database/
├── factories/
├── migrations/
└── seeders/DatabaseSeeder.php
routes/api.php
tests/Feature/MenuItemApiTest.php
```

`branch_id` permite separar el menú por sucursal; si es `null`, el platillo puede considerarse global. Los índices de categoría, sucursal y disponibilidad facilitan el crecimiento.

## Pruebas

```bash
php artisan test
```

## Producción

La API no incluye autenticación para mantener el alcance del caso de estudio. Antes de exponerla públicamente agregue autenticación (por ejemplo, Laravel Sanctum), autorización por roles, HTTPS, límites de solicitudes, copias de seguridad y `APP_DEBUG=false`.
