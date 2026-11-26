# Laboratorio 4 - Escenarios

## Caso E - Sistema de citas para una red de clínicas

**Framework elegido:** ASP.NET Core.

- Criterio 1: el equipo en C# puede reutilizar experiencia, modelos, patrones y herramientas de Microsoft.
- Criterio 2: integración directa con Windows, Active Directory y servicios de Azure.
- Cambiaría de opinión si el equipo eliminara C# y Microsoft como restricciones o si migrara a un hosting PHP/Python más económico.

## Caso F - Portal educativo con panel administrativo

**Framework elegido:** Django.

- Criterio 1: los dos desarrolladores dominan Python.
- Criterio 2: Django Admin permite administrar contenido sin construir todo el panel desde cero.
- Cambiaría de opinión si el equipo necesitara una arquitectura JavaScript desacoplada o ya existiera una interfaz administrativa definida.

## Caso G - Miles de sensores por segundo

**Framework elegido:** Express o Fastify sobre Node.js. Se elige Express por flexibilidad y ecosistema.

- Criterio 1: JavaScript y ejecución ligera pueden manejar muchas conexiones concurrentes.
- Criterio 2: el ecosistema ofrece brokers, WebSockets y herramientas de mensajería para ingesta distribuida.
- Cambiaría de opinión si las métricas reales exigieran mayor rendimiento; en ese caso se compararían Fastify y Go o se probaría el sistema con carga real.

## Caso H - Pago municipal en línea

**Framework elegido:** Laravel.

- Criterio 1: el desarrollador domina PHP y puede entregar en dos meses.
- Criterio 2: el hosting compartido económico y el ecosistema PHP reducen infraestructura y costo.
- Cambiaría de opinión si el proveedor migrara a infraestructura Windows/.NET o si la alcaldía exigiera componentes incompatibles con PHP.
