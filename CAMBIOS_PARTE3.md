# Monolitic_Change – Parte 3 (Laravel_Changeorg_part3)

## Para ponerlo en marcha

```bash
php artisan migrate      # crea la tabla nueva "files"
php artisan db:seed      # (opcional) categorías, usuarios y peticiones de ejemplo con imagen
php artisan serve
```

Usuario de prueba del seeder: **juan@example.com / password** (también ana@example.com).

## Apartados del PDF

| Apartado | Dónde está |
|---|---|
| Authentication | Breeze ya estaba instalado. `login` y `register` ahora hacen `@extends('layouts.public')`. Tras login/registro se va a `/` |
| Copia de rutas | `routes/web_old.php` |
| Layout | Enlaces Register/Login con `route('register')` y `route('login')`; usuario logueado a la derecha con imagen y desplegable (perfil, mis peticiones, firmadas, logout) |
| Acciones sin autenticación | `PeticioneController::middleware()` → `auth` excepto `index` y `show` |
| List action | `index`: peticiones con estado `aceptada` ordenadas por fecha |
| View detail | `show` + `petitions/show.blade.php` (con imagen y botón de firmar) |
| List mine | `listMine` → `/mispeticiones` |
| Sign a Peticion | `firmar` → `/peticiones/firmar/{id}` + relación `firmas()` en `Peticione` y `User` |
| Add a new Peticione | `create` (GET) → `petitions/edit-add.blade.php`; `store` (POST) + `fileUpload` |
| Exercise 2 (fichero) | Validación `required|image|max:5120`; imagen en `public/peticiones`; modelo `File` + migración `files` |
| Peticiones firmadas | `VoyagerUsersController@peticionesFirmadas` → `/peticionesfirmadas` |
| Functional errors | `@error('campo')` en cada campo de `edit-add` |
| Technical errors | `try/catch` con `back()->withError(...)` en todos los métodos; el layout muestra `session('error')` |
| Custom error pages | `php artisan vendor:publish --tag=laravel-errors`; `errors/404.blade.php` con el layout |
| Pagination | `paginate(5)` en index, listMine y peticionesFirmadas + `{!! $peticiones->links() !!}` |

## Diferencias con el PDF por ser Laravel 12

- `$this->middleware('auth')->except([...])` en el constructor ya no funciona en Laravel 11/12 → se usa `implements HasMiddleware` con `public static function middleware()`. Hace exactamente lo mismo.
- `RouteServiceProvider::HOME` ya no existe → la redirección a `/` está en `AuthenticatedSessionController` y `RegisteredUserController`.
- `$this->validate()` no viene en el `Controller` base → `$request->validate()`.
- `Paginator::useBootstrapFive()` en `AppServiceProvider` para que la paginación salga con estilo Bootstrap (si no, sale con clases de Tailwind y se ve rota).
