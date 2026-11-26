# Ficha de uso crítico de IA · Semana 16

## Datos

- Estudiante:
- Fecha: 2026-11-26
- Herramienta de IA usada: Copilot SDK

## Caso C · MT-013

- Tipo de mantenimiento: Correctivo
- ¿Usé IA?: Sí, para revisar la implementación y generar pruebas.
- Capas que toqué: rutas protegidas, validación del controlador, pruebas y documentación.
- Decisión C-4: `completada` en minúsculas debe responder 422; los estados válidos son exactos y distinguen mayúsculas.

### Justificación

- Qué cambié: agregué validación con `Rule::in([...])` al `index()` de `TransaccionApiController.php`.
- Por qué: `Pagada` no pertenece a los estados válidos y antes devolvía una lista vacía con 200.
- Cómo lo verifiqué: pruebas Feature para 422, filtro válido, sin estado y aislamiento por propietario.
- Impacto: cambio riesgoso para clientes que enviaban estados mal escritos; reciben 422 y deben corregir el valor.

## Caso D · MT-014

- Tipo de mantenimiento: Evolutivo
- Pedido a la IA: agregar `monto_min` y `monto_max` opcionales al filtro, validar números no negativos y exigir `monto_max >= monto_min` solo si ambos existen, sin modificar fechas, estado ni propiedad.
- Cambios aceptados: validaciones y filtros `>=`/`<=`.
- Cambios corregidos: mantener `hasta` como límite por fecha inclusivo y mantener el filtro por `user_id`; no cambiar el formato de respuesta.
- Cambios rechazados: cambios de fechas, SQL crudo, filtros globales, paginación y renombres de campos no pedidos.

### Justificación

- Qué cambié: extendí `filtrar()` y conservé el resto de sus condiciones.
- Por qué: implementar el criterio MT-014 sin romper el contrato actual.
- Cómo lo verifiqué: pruebas Feature para mínimos, máximos, rango invertido, texto inválido, negativos y combinación con estado.
- Impacto: cambio seguro; parámetros opcionales agregados sin cambiar respuestas ni filtros existentes.

## Declaración

Declaro que revisé, entendí y probé todo el código generado con IA incluido en el proyecto y puedo explicar cada cambio realizado.
