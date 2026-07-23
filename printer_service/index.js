require('dotenv').config();
const Pusher = require('pusher-js/node');

const key = process.env.PUSHER_APP_KEY || 'local';
const cluster = process.env.PUSHER_APP_CLUSTER || 'mt1';
const host = process.env.REVERB_HOST || '127.0.0.1';
const port = parseInt(process.env.REVERB_PORT || '6001', 10);
const scheme = process.env.REVERB_SCHEME === 'wss' ? 'wss' : 'ws';
const station = process.env.PRINTER_STATION || 'cocina';

console.log(`Printer service starting — station=${station} connect ${host}:${port}`);

const pusher = new Pusher(key, {
  cluster: cluster,
  wsHost: host,
  wsPort: port,
  enabledTransports: ['ws'],
  forceTLS: false,
  disableStats: true,
});

function prettyPrintComanda(ronda) {
  const mesa = ronda.pedido?.mesa ?? (ronda.pedido_id ? `Pedido ${ronda.pedido_id}` : 'Mesa');
  console.log('='.repeat(40));
  console.log(`COMANDA - Estación: ${station}`);
  console.log(`Mesa / Pedido: ${mesa}`);
  console.log(`Ronda: ${ronda.numero_ronda ?? ronda.numero ?? '1'}`);
  console.log(`Hora: ${new Date().toLocaleString()}`);
  console.log('-'.repeat(40));

  if (ronda.items && ronda.items.length > 0) {
    ronda.items.forEach(it => {
      const nombre = it.producto?.nombre ?? `Producto ${it.producto_id}`;
      const notas = it.notas ? ` (${it.notas})` : '';
      console.log(`${it.cantidad} x ${nombre}${notas}`);
      if (it.modificadores && it.modificadores.length) {
        it.modificadores.forEach(m => {
          console.log(`   - +${m.nombre} (+${m.precio_extra || 0})`);
        });
      }
    });
  } else {
    console.log('(sin ítems)');
  }

  console.log('='.repeat(40));
}

const channelName = `estacion.${station}`;
console.log('Subscribing to channel', channelName);

const channel = pusher.subscribe(channelName);

function bindEvents() {
  // Laravel broadcasts class-based events, client may receive names with namespace
  const candidates = ['PedidoEnviado', 'App\\Events\\PedidoEnviado', 'App.Events.PedidoEnviado'];
  candidates.forEach(eventName => {
    channel.bind(eventName, data => {
      console.log('Received event', eventName);
      const payload = data?.ronda ? data.ronda : data;
      try {
        prettyPrintComanda(payload);
      } catch (err) {
        console.error('Error printing comanda:', err);
      }
    });
  });

  channel.bind_global && channel.bind_global((event, data) => {
    console.log('global event', event, data);
  });
}

channel.bind('pusher:subscription_succeeded', () => {
  console.log('Subscription succeeded to', channelName);
  bindEvents();
});

channel.bind('pusher:subscription_error', (status) => {
  console.error('Subscription error', status);
});

process.on('uncaughtException', err => {
  console.error('Uncaught exception', err);
});

process.on('SIGINT', () => {
  console.log('Shutting down printer service');
  pusher.disconnect();
  process.exit(0);
});
