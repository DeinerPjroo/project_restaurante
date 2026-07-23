Printer service (simulado)
===========================

Este servicio Node.js se conecta a un servidor compatible con el protocolo Pusher (por ejemplo Reverb o laravel-websockets) y escucha eventos en el canal `estacion.{estacion}`. Al recibir `PedidoEnviado` imprime en consola la comanda (modo simulación).

Instalación y uso

1. Instalar dependencias:

```bash
cd printer_service
npm install
```

2. Copiar el ejemplo de entorno y editar si es necesario:

```bash
cp .env.example .env
# editar variables: REVERB_HOST, REVERB_PORT, PUSHER_APP_KEY, PRINTER_STATION
```

3. Ejecutar el servicio:

```bash
npm start
```

Pruebas

- Asegúrate de que el backend emita eventos `PedidoEnviado` al canal `estacion.{estacion}`. Por ejemplo, si `PRINTER_STATION=cocina`, el servicio se suscribirá a `estacion.cocina`.
- Si no hay servidor Reverb disponible, configura `BROADCAST_DRIVER=log` en Laravel y prueba enviando manualmente la carga a través de la API.
