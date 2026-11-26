# Laboratorio 3 - Matriz ponderada

## Contexto

TaskBoard es un proyecto de equipo pequeño donde el equipo trabaja principalmente con PHP y ya domina Laravel, Composer y Artisan. El plazo es corto, el presupuesto es limitado y el hosting disponible es PHP económico. La carga esperada es de API moderada para comercios y transacciones.

## Matriz

| Criterio | Peso | Laravel | Django REST Framework | Express |
|---|---:|---:|---:|---:|
| Experiencia del equipo | 30% | 5 | 2 | 3 |
| Tiempo de entrega | 25% | 5 | 3 | 3 |
| Ecosistema API y autenticación | 20% | 5 | 4 | 3 |
| Costo de hosting | 15% | 5 | 4 | 4 |
| Comunidad y soporte | 10% | 5 | 4 | 5 |
| **Total ponderado** | **100%** | **5.00** | **3.25** | **3.50** |

### Cálculo completo de Laravel

- Experiencia: `30% × 5 = 1.50`
- Tiempo: `25% × 5 = 1.25`
- Ecosistema: `20% × 5 = 1.00`
- Hosting: `15% × 5 = 0.75`
- Comunidad: `10% × 5 = 0.50`
- Total: `1.50 + 1.25 + 1.00 + 0.75 + 0.50 = 5.00`

## Sensibilidad

Se trasladan 15 puntos de experiencia a ecosistema: experiencia 15%, ecosistema 35%.

| Opción | Total resultante |
|---|---:|
| Laravel | 5.00 |
| Django REST Framework | 3.45 |
| Express | 3.45 |

El ganador no cambia. La decisión es robusta en este contexto; Django gana puntos por su ecosistema, pero no compensa la experiencia ni la velocidad del equipo con Laravel.
