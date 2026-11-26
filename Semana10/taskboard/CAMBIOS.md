# Registro de cambios · TaskBoard API

## 2026-11-26

### Corregido
- MT-013: `GET /api/transacciones?estado=...` responde 422 si `estado` no es `Iniciada`, `Completada` o `Fallida` (antes devolvía 200 con lista vacía).
  ⚠ Los clientes que enviaban estados mal escritos deben tratar ahora el código 422.

### Agregado
- MT-014: `GET /api/transacciones/filtrar` acepta `monto_min` y `monto_max`, ambos opcionales, con valores numéricos mayores o iguales a cero. `monto_max` debe ser mayor o igual que `monto_min` cuando ambos están presentes. Los filtros de estado y fechas no cambian.

## 2026-11-26

### Cambiado
- Semana 18: refactorizado el registro y cambio de estado de transacciones hacia `TransaccionService`.
- Agregada una calculadora de comisiones con reglas abiertas a extensión para tarjeta, transferencia y billetera.
- Agregado `EstadoTransaccion` como Enum respaldado por string y validaciones con `Rule::enum`.
- El controlador conserva solo coordinación HTTP; las reglas de propiedad, estado y auditoría viven en el servicio.
