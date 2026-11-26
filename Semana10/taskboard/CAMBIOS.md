# Registro de cambios · TaskBoard API

## 2026-11-26

### Corregido
- MT-013: `GET /api/transacciones?estado=...` responde 422 si `estado` no es `Iniciada`, `Completada` o `Fallida` (antes devolvía 200 con lista vacía).
  ⚠ Los clientes que enviaban estados mal escritos deben tratar ahora el código 422.

### Agregado
- MT-014: `GET /api/transacciones/filtrar` acepta `monto_min` y `monto_max`, ambos opcionales, con valores numéricos mayores o iguales a cero. `monto_max` debe ser mayor o igual que `monto_min` cuando ambos están presentes. Los filtros de estado y fechas no cambian.
