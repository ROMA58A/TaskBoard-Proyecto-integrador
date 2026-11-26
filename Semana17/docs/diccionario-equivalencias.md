# Laboratorio 2 - Diccionario Laravel / Django REST Framework

| Concepto | Laravel | Django REST Framework | Fuente oficial |
|---|---|---|---|
| Crear un proyecto | `composer create-project laravel/laravel nombre` | `django-admin startproject nombre` | [Laravel installation](https://laravel.com/docs/12.x/installation), [Django tutorial](https://docs.djangoproject.com/en/5.2/intro/tutorial01/) |
| Rutas | `routes/api.php` | `urlpatterns` y un `DefaultRouter` para ViewSets | [Laravel routing](https://laravel.com/docs/12.x/routing), [DRF routers](https://www.django-rest-framework.org/api-guide/routers/) |
| Controlador | `Controller` / clase en `app/Http/Controllers` | `ViewSet` o `APIView` en Django REST Framework | [Laravel controllers](https://laravel.com/docs/12.x/controllers), [DRF ViewSets](https://www.django-rest-framework.org/api-guide/viewsets/) |
| ORM | Eloquent | Django ORM | [Laravel Eloquent](https://laravel.com/docs/12.x/eloquent), [Django queries](https://docs.djangoproject.com/en/5.2/topics/db/queries/) |
| Migraciones | `php artisan migrate` | `django-admin makemigrations` y `django-admin migrate` | [Laravel migrations](https://laravel.com/docs/12.x/migrations), [Django migrations](https://docs.djangoproject.com/en/5.2/topics/migrations/) |
| Validación | Form Request / `validate()` | Serializers de DRF y reglas como `validate_<field>()` | [Laravel validation](https://laravel.com/docs/12.x/validation), [DRF serializers](https://www.django-rest-framework.org/api-guide/serializers/) |
| Salida JSON | API Resource / JsonResource | `Response` y `Serializer.data`; DRF puede usar Serializers de modelo | [Laravel API resources](https://laravel.com/docs/12.x/eloquent-resources), [DRF serialization](https://www.django-rest-framework.org/api-guide/serializers/) |
| Autenticación de API | Laravel Sanctum, externo integrado por paquete | Django REST Framework incluye autenticación configurable; Sanctum no es equivalente directo. | [Laravel Sanctum](https://laravel.com/docs/12.x/sanctum), [DRF authentication](https://www.django-rest-framework.org/api-guide/authentication/) |
| Pruebas | PHPUnit con `php artisan test` y `postJson()` | Django TestCase y DRF `APITestCase` / `APIClient` | [Laravel testing](https://laravel.com/docs/12.x/testing), [DRF testing](https://www.django-rest-framework.org/api-guide/testing/) |
| Consola | `artisan` | `django-admin` y `manage.py` | [Laravel Artisan](https://laravel.com/docs/12.x/artisan), [Django django-admin](https://docs.djangoproject.com/en/5.2/ref/django-admin/) |

## Laboratorio 1 - Equivalencias visibles

| Función | Laravel | Spring Boot | Django REST Framework | Express |
|---|---|---|---|---|
| Ruta y verbo | `Route::post(...)` o `apiResource` | `@PostMapping("/api/transacciones")` | `ViewSet` registrado en un router / URLconf | `router.post('/transacciones', ...)` |
| Protección | `auth:sanctum` | `Principal usuario` y protección de seguridad del método | `permission_classes = [IsAuthenticated]` | Middleware `auth` |
| Validación | Form Request / `@Valid` equivalente conceptual | `@Valid @RequestBody NuevaTransaccion datos` | Validación del Serializer antes de `perform_create` | Middleware `validar(esquemaTransaccion)` |
| Comercio del usuario | Relación del usuario y consulta con `comercio_id` más filtro propietario | La capa `servicio.registrar(...)` recibe `Principal` y debe aplicar la regla | `get_object_or_404(... usuario=self.request.user)` | `prisma.comercio.findFirst({ where: { id, usuarioId: req.user.id } })` |
| Respuesta 201 JSON | API Resource con respuesta HTTP 201 | `ResponseEntity.status(201).body(...)` | `serializer.save(...)`; el status 201 típico depende del `create()` del framework | `res.status(201).json({ data: t })` |

### Análisis

1. Django REST Framework delega más trabajo visible al framework: router, permisos, ViewSet, Serializer y autenticación trabajan juntos.
2. Sin el filtro `usuarioId`, Express podría permitir que un usuario registre una transacción en el comercio de otro usuario. Aparece IDOR/BOLA.
3. Spring separa la lógica en `servicio.registrar(...)`; la lógica de negocio no queda en el controlador ni en el serializador HTTP.
