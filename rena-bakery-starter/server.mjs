import http from 'node:http';
import { readFile, writeFile, mkdir, rename } from 'node:fs/promises';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { randomUUID } from 'node:crypto';

const root = path.dirname(fileURLToPath(import.meta.url));
const dataDir = path.resolve(process.env.DATA_DIR || path.join(root, 'data'));
const dataFile = path.join(dataDir, 'store.json');
const identities = [
  { id: 'customer-1', name: 'Rina', role: 'customer' },
  { id: 'courier-1', name: 'Dimas', role: 'courier' },
  { id: 'courier-2', name: 'Ayu', role: 'courier' },
  { id: 'admin-1', name: 'Admin Rena', role: 'admin' }
];
const seed = [
  { id: 'roti-susu', name: 'Roti Susu', category: 'Roti', price: 18000, stock: 24, description: 'Roti lembut dengan aroma susu dan mentega.' },
  { id: 'sourdough', name: 'Sourdough', category: 'Roti', price: 48000, stock: 12, description: 'Roti berkulit renyah dengan rasa sedikit asam.' },
  { id: 'croissant', name: 'Butter Croissant', category: 'Pastry', price: 26000, stock: 18, description: 'Pastry berlapis dengan mentega.' },
  { id: 'cake', name: 'Strawberry Cake', category: 'Cake', price: 39000, stock: 10, description: 'Potongan cake dengan krim dan stroberi.' }
];
await mkdir(dataDir, { recursive: true });
let store;
try { store = JSON.parse(await readFile(dataFile, 'utf8')); }
catch (err) {
  if (err.code !== 'ENOENT') throw err;
  store = { products: seed, orders: [] };
  await writeFile(dataFile, JSON.stringify(store, null, 2));
}
let saves = Promise.resolve();
function save() {
  const snapshot = JSON.stringify(store, null, 2);
  const task = saves.then(async () => {
    const temp = dataFile + '.tmp';
    await writeFile(temp, snapshot);
    await rename(temp, dataFile);
  });
  saves = task.catch(() => {});
  return task;
}
function fail(status, message) { throw Object.assign(new Error(message), { status }); }
function json(res, status, data) {
  res.writeHead(status, { 'Content-Type': 'application/json; charset=utf-8' });
  res.end(JSON.stringify(data));
}
async function body(req) {
  let raw = '';
  for await (const chunk of req) {
    raw += chunk;
    if (raw.length > 100000) fail(413, 'Data terlalu besar.');
  }
  try { return JSON.parse(raw || '{}'); } catch { fail(400, 'Data tidak valid.'); }
}
function requireRole(user, role) {
  if (user.role !== role) fail(403, 'Peran tidak sesuai.');
}
function productInput(input) {
  const name = String(input.name || '').trim();
  const category = String(input.category || '').trim();
  const description = String(input.description || '').trim();
  const price = Number(input.price), stock = Number(input.stock);
  if (!name || !category || !description || name.length > 100 || category.length > 60 || description.length > 500 ||
      !Number.isSafeInteger(price) || price < 1 || price > 100000000 ||
      !Number.isSafeInteger(stock) || stock < 0 || stock > 100000) fail(400, 'Data produk tidak valid.');
  return { name, category, description, price, stock };
}
async function handle(req, res) {
  const url = new URL(req.url, 'http://localhost');
  const route = url.pathname;
  if (!route.startsWith('/api/')) {
    const files = { '/': ['index.html','text/html'], '/styles.css': ['styles.css','text/css'], '/app.js': ['app.js','text/javascript'] };
    const file = files[route];
    if (!file || req.method !== 'GET') return json(res, 404, { error: 'Halaman tidak ditemukan.' });
    const content = await readFile(path.join(root, 'public', file[0]));
    res.writeHead(200, { 'Content-Type': file[1] + '; charset=utf-8' });
    return res.end(content);
  }
  const user = identities.find(i => i.id === req.headers['x-demo-identity']);
  if (!user) fail(400, 'Pilih identitas demo.');
  if (route === '/api/catalog' && req.method === 'GET') return json(res, 200, { products: store.products, identities });
  if (route === '/api/orders' && req.method === 'GET') {
    const orders = store.orders.filter(o => user.role === 'admin' || (user.role === 'customer' ? o.customerId === user.id : o.courierId === user.id));
    return json(res, 200, orders);
  }
  if (route === '/api/orders' && req.method === 'POST') {
    requireRole(user, 'customer');
    const input = await body(req);
    const address = String(input.address || '').trim();
    if (address.length < 8 || address.length > 500 || !Array.isArray(input.items) || !input.items.length) fail(400, 'Alamat atau isi keranjang tidak valid.');
    const quantities = new Map();
    for (const item of input.items) {
      if (!item || !Number.isSafeInteger(item.qty) || item.qty < 1 || item.qty > 100) fail(400, 'Jumlah produk tidak valid.');
      quantities.set(item.productId, (quantities.get(item.productId) || 0) + item.qty);
    }
    const items = [];
    for (const [id, qty] of quantities) {
      const p = store.products.find(x => x.id === id);
      if (!p || qty > p.stock || qty > 100) fail(400, 'Produk atau stok tidak mencukupi.');
      items.push({ productId: p.id, name: p.name, price: p.price, qty });
    }
    const subtotal = items.reduce((sum, i) => sum + i.price * i.qty, 0);
    const shipping = 10000;
    const order = { id: 'RB-' + randomUUID().slice(0, 8).toUpperCase(), customerId: user.id, customerName: user.name, address, items, subtotal, shipping, total: subtotal + shipping, status: 'diterima', courierId: null, createdAt: new Date().toISOString() };
    for (const i of items) store.products.find(p => p.id === i.productId).stock -= i.qty;
    store.orders.unshift(order);
    await save();
    return json(res, 201, order);
  }
  if (route === '/api/products' && req.method === 'POST') {
    requireRole(user, 'admin');
    const product = { id: randomUUID(), ...productInput(await body(req)) };
    store.products.push(product);
    await save();
    return json(res, 201, product);
  }
  const productMatch = route.match(/^\/api\/products\/([^/]+)$/);
  if (productMatch && req.method === 'PUT') {
    requireRole(user, 'admin');
    const p = store.products.find(x => x.id === productMatch[1]);
    if (!p) fail(404, 'Produk tidak ditemukan.');
    Object.assign(p, productInput(await body(req)));
    await save();
    return json(res, 200, p);
  }
  const orderMatch = route.match(/^\/api\/orders\/([^/]+)\/(status|assign)$/);
  if (orderMatch && req.method === 'POST') {
    const input = await body(req);
    const o = store.orders.find(x => x.id === orderMatch[1]);
    if (!o) fail(404, 'Pesanan tidak ditemukan.');
    if (orderMatch[2] === 'assign') {
      requireRole(user, 'admin');
      if (o.status !== 'siap' || !identities.some(i => i.id === input.courierId && i.role === 'courier')) fail(400, 'Penugasan tidak valid.');
      o.courierId = input.courierId;
    } else {
      const adminNext = { diterima: 'disiapkan', disiapkan: 'siap' };
      const allowed = user.role === 'admin' && (adminNext[o.status] === input.status || (input.status === 'dibatalkan' && ['diterima','disiapkan','siap'].includes(o.status))) ||
        user.role === 'courier' && o.courierId === user.id && ((o.status === 'siap' && input.status === 'diantar') || (o.status === 'diantar' && input.status === 'selesai'));
      if (!allowed || (input.status === 'diantar' && !o.courierId)) fail(400, 'Perubahan status tidak valid.');
      if (input.status === 'dibatalkan') for (const i of o.items) {
        const p = store.products.find(x => x.id === i.productId);
        if (p) p.stock += i.qty;
      }
      o.status = input.status;
    }
    await save();
    return json(res, 200, o);
  }
  fail(404, 'Endpoint tidak ditemukan.');
}
const server = http.createServer((req, res) => {
  handle(req, res).catch(err => {
    if (!err.status) console.error(err);
    if (!res.headersSent) json(res, err.status || 500, { error: err.status ? err.message : 'Terjadi kesalahan pada server.' });
    else res.end();
  });
});
server.listen(Number(process.env.PORT || 3000), '127.0.0.1', () => console.log('Rena’s Bakery berjalan di http://127.0.0.1:' + server.address().port));

