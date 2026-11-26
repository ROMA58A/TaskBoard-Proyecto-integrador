# Anexo A - Comparativo de frameworks

| Criterio | Laravel | Django REST Framework |
|---|---|---|
| Lenguaje y ecosistema | PHP 8, Composer y Laravel ofrecen rutas, Eloquent, Sanctum, Resources y PHPUnit con integración integrada. | Python y Django REST Framework ofrecen un ecosistema maduro, Django Admin y paquetes para autenticación y APIs. |
| Curva de aprendizaje | Favorable para el equipo actual, que ya domina PHP, Laravel, Artisan y Composer. | Moderada: requiere aprender Python, el ORM de Django, URLconfs y las convenciones de REST Framework. |
| ORM y acceso a datos | Eloquent y migraciones con `php artisan migrate`; relaciones expresivas y protección mediante consulta construida por Eloquent. | Django ORM y migraciones con `django-admin makemigrations` y `migrate`; ViewSets y Serializers organizan las operaciones de API. |
| Autenticación de API | Laravel Sanctum protege rutas con `auth:sanctum` y tokens personales. | DRF permite autenticación y permisos como `IsAuthenticated`; pueden agregarse JWT, OAuth u otros esquemas. |
| Herramientas de pruebas | PHPUnit integrado a Laravel mediante `php artisan test` y métodos HTTP como `postJson`, `getJson` y aserciones. | Django incluye pruebas unitarias e integración; DRF ofrece `APITestCase`, `APIClient` y respuesta a nivel HTTP. |
| Despliegue y hosting | Compatible con hosting compartido económico, PHP-FPM y proveedores comunes de Laravel. | Requiere normalmente WSGI/ASGI y una configuración de servidor más específica, aunque tiene opciones administradas ampliamente disponibles. |
| Escenario donde conviene más | TaskBoard, por experiencia PHP del equipo, entrega rápida, integración del proyecto y hosting previsto. | Sistemas Python, administración incorporada, personalizaciones de datos y equipos que ya dominan Django. |

## Conclusión

Para TaskBoard elegimos Laravel porque el equipo ya trabaja con PHP y Laravel, el plazo de entrega es corto y el proyecto puede desplegarse en un hosting PHP económico sin cambiar el entorno. Laravel también nos ofrece una integración consistente de rutas, validación, Sanctum, Eloquent y pruebas, que permitió reutilizar el mismo patrón durante las semanas de API y mantenimiento. Django REST Framework sería preferible si el equipo tuviera experiencia principal en Python o si necesitara intensamente su panel administrativo de Django, pero en nuestro caso la curva adicional de migración no compensa el costo y retrasaría la entrega.

## Fuentes oficiales

- Laravel: https://laravel.com/docs/12.x
- Sanctum: https://laravel.com/docs/12.x/sanctum
- Eloquent: https://laravel.com/docs/12.x/eloquent
- PHPUnit con Laravel: https://laravel.com/docs/12.x/testing
- Django: https://docs.djangoproject.com/en/5.2/
- Django migrations: https://docs.djangoproject.com/en/5.2/topics/migrations/
- Django ORM: https://docs.djangoproject.com/en/5.2/topics/db/queries/
- Django REST Framework ViewSets: https://www.django-rest-framework.org/api-guide/viewsets/
- Django REST Framework permissions: https://www.django-rest-framework.org/api-guide/permissions/
- Django REST Framework authentication: https://www.django-rest-framework.org/api-guide/authentication/
