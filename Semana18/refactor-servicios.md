# Semana 18 - Refactor hacia servicios

## Cambios realizados

- `StoreTransaccionRequest` valida comercio, monto, método y cliente.
- `UpdateTransaccionRequest` valida el estado con `EstadoTransaccion`.
- `TransaccionService` contiene registro, comisiones, propiedad del comercio, cambio de estado, eventos y logs.
- `TransaccionApiController` coordina solicitudes y respuestas HTTP.
- `CalculadoraComision` aplica el principio abierto/cerrado mediante reglas independientes.
- Se agregó `ComisionBilletera` sin modificar las reglas existentes ni la calculadora.
- `EstadoTransaccion` reemplaza textos mágicos de estado mediante un Enum respaldado por string.

## Responsabilidades

- Ruta: expone URLs y verbos HTTP.
- Form Request: valida datos de entrada.
- Controlador: recibe datos validados, llama al servicio y construye la respuesta.
- Servicio: aplica reglas de negocio y operaciones transaccionales.
- Modelo: representa datos y relaciones.
- Resource: define el contrato JSON.

## Justificación

El controlador quedó delgado porque ya no consulta ni modifica la base de datos. El servicio concentra reglas que pueden cambiar por el dominio, como la comisión, el estado cerrado y la auditoría. Las comisiones dependen de una interfaz y pueden extenderse agregando una clase, sin modificar `CalculadoraComision`. El Enum centraliza los estados y evita diferencias entre validación, modelo y respuestas.

## Resultados

- Registro con tarjeta: comisión `3.50`.
- Transferencia: comisión fija `1.50`.
- Billetera: comisión `2.00`.
- Comercio ajeno: `404`.
- Datos inválidos: `422`.
- Sin token: `401`.
- Actualización por propietario: `200`.
- Transacción cerrada: `422`.
- Actualización por otro propietario: `404`.

## Comandos de verificación

```powershell
php artisan test --filter="RegistrarTransaccion|ActualizarTransaccion"
php artisan test
php artisan route:list --path=api/transacciones
```
