const state = { identity: 'customer-1', page: 'shop', products: [], identities: [], orders: [], cart: {}, query: '', category: '', editing: null };
const app = document.querySelector('#app');
const identitySelect = document.querySelector('#identity');
const notice = document.querySelector('#notice');
const labels = { diterima: 'Diterima', disiapkan: 'Disiapkan', siap: 'Siap diantar', diantar: 'Sedang diantar', selesai: 'Selesai', dibatalkan: 'Dibatalkan' };
const money = n => 'Rp ' + Number(n).toLocaleString('id-ID');
const escapeHtml = value => String(value ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c]);
const current = () => state.identities.find(i => i.id === state.identity) || {};
const cartCount = () => Object.values(state.cart).reduce((a, b) => a + b, 0);
const cartItems = () => Object.entries(state.cart).map(([id, qty]) => ({ product: state.products.find(p => p.id === id), qty })).filter(x => x.product);
const subtotal = () => cartItems().reduce((sum, x) => sum + x.product.price * x.qty, 0);
function message(value, error = false) {
  notice.textContent = value;
  notice.className = error ? 'notice error' : 'notice';
  notice.hidden = !value;
}
async function api(path, method = 'GET', body) {
  const response = await fetch(path, { method, headers: { 'Content-Type': 'application/json', 'x-demo-identity': state.identity }, ...(body === undefined ? {} : { body: JSON.stringify(body) }) });
  const data = await response.json();
  if (!response.ok) throw new Error(data.error || 'Permintaan gagal.');
  return data;
}
function art(kind = 'bread') {
  const common = '<svg viewBox="0 0 240 160" role="img" aria-label="Ilustrasi produk bakery" xmlns="http://www.w3.org/2000/svg">';
  const plate = '<ellipse cx="120" cy="132" rx="91" ry="13" fill="#694326" opacity=".13"/>';
  const cake = '<path d="M48 72 151 42 195 70 195 112 96 136 48 105Z" fill="#a95f39" stroke="#78452d" stroke-width="2"/><path d="M48 72 96 98 195 70 195 84 96 112 48 85Z" fill="#fff0ce"/><path d="M48 88 96 115 195 88 195 96 96 124 48 98Z" fill="#e6aa73"/><path d="M48 72 151 42 195 70 96 98Z" fill="#f7d9b1" stroke="#78452d" stroke-width="2"/><path d="M136 58q-7-12 3-18 12-5 16 8 1 11-11 15Z" fill="#a64a42"/><path d="m142 41 4-8 4 8" fill="#63754a"/>';
  const pastry = '<path d="M36 108q9-34 40-49 30-25 67-13 40 5 59 38l-8 27-29 12-18-18q-24 12-48 7l-23 16-31-7Z" fill="#cd8244" stroke="#81502c" stroke-width="2.5"/><path d="M75 61q18 17 19 49M99 48q23 19 25 62M128 45q20 17 26 55M157 53q20 17 23 55M52 79q16 13 20 40" fill="none" stroke="#965828" stroke-width="4"/><path d="M82 66q23-16 43-13" stroke="#efb978" stroke-width="5" fill="none" stroke-linecap="round"/>';
  const bread = '<path d="M35 105q-5-28 23-47 24-18 62-18 47-1 75 26 19 19 9 43-10 19-85 21-69 0-84-25Z" fill="#c68042" stroke="#80502d" stroke-width="2.5"/><path d="M43 91q21-35 77-40 46 0 74 27" fill="none" stroke="#e3a963" stroke-width="7" stroke-linecap="round"/><path d="M78 65q-12 16-12 31 12-7 22-28ZM113 55q-12 18-9 35 12-10 19-34ZM149 57q-9 15-4 31 10-12 15-28Z" fill="#f0bd7d" stroke="#9c5d31" stroke-width="2"/>';
  return common + plate + (kind === 'cake' ? cake : kind === 'pastry' ? pastry : bread) + '</svg>';
}
function kindOf(p) {
  const s = (p.category + ' ' + p.name).toLowerCase();
  if (s.includes('cake') || s.includes('kue') || s.includes('tart')) return 'cake';
  if (s.includes('pastry') || s.includes('croissant') || s.includes('danish')) return 'pastry';
  return 'bread';
}
function productCards() {
  const list = state.products.filter(p => (!state.category || p.category === state.category) && (!state.query || (p.name + ' ' + p.description).toLowerCase().includes(state.query.toLowerCase())));
  return list.length ? list.map(p => '<article class="product"><div class="product-art ' + kindOf(p) + '">' + art(kindOf(p)) + '</div><div class="product-info"><span class="eyebrow">' + escapeHtml(p.category) + '</span><h3>' + escapeHtml(p.name) + '</h3><p>' + escapeHtml(p.description) + '</p><div class="row"><strong>' + money(p.price) + '</strong><button class="primary" data-action="add" data-id="' + escapeHtml(p.id) + '" ' + (p.stock < 1 ? 'disabled' : '') + '>' + (p.stock < 1 ? 'Habis' : 'Tambah') + '</button></div></div></article>').join('') : '<p class="empty">Produk tidak ditemukan.</p>';
}
function shop() {
  const categories = [...new Set(state.products.map(p => p.category))];
  app.innerHTML = '<section class="hero"><div class="hero-copy"><span class="eyebrow">RENA’S BAKERY</span><h1>Roti hangat, setiap hari.</h1><p>Pilihan roti, pastry, dan kue untuk menemani hari Anda.</p></div><div class="hero-art">' + art('bread') + '</div></section><section><div class="toolbar"><div><span class="eyebrow">KATALOG</span><h2>Jelajahi produk</h2></div><div class="actions"><input id="search" type="search" placeholder="Cari produk" value="' + escapeHtml(state.query) + '" aria-label="Cari produk"><select id="category" aria-label="Kategori"><option value="">Semua kategori</option>' + categories.map(c => '<option ' + (state.category === c ? 'selected' : '') + '>' + escapeHtml(c) + '</option>').join('') + '</select></div></div><div class="grid" id="products">' + productCards() + '</div></section>';
}
function cart() {
  const items = cartItems();
  app.innerHTML = '<h1>Keranjang</h1>' + (!items.length ? '<div class="panel empty">Keranjang masih kosong. <button data-action="page" data-page="shop">Lihat katalog</button></div>' : '<div class="split"><div class="panel stack">' + items.map(({product:p, qty}) => '<div class="line"><div><strong>' + escapeHtml(p.name) + '</strong><p>' + money(p.price) + '</p></div><div class="actions"><button data-action="minus" data-id="' + escapeHtml(p.id) + '">−</button><span>' + qty + '</span><button data-action="add" data-id="' + escapeHtml(p.id) + '">+</button></div></div>').join('') + '</div><form class="panel stack" id="checkout"><h2>Detail pengantaran</h2><label class="field">Alamat lengkap<textarea name="address" required minlength="8" placeholder="Jalan, nomor rumah, kecamatan"></textarea></label><p>Subtotal <strong>' + money(subtotal()) + '</strong></p><p>Biaya pengantaran dihitung saat pesanan dibuat. Pembayaran merupakan simulasi.</p><button class="primary">Buat pesanan</button></form></div>');
}
function orderCard(o) {
  return '<article class="panel stack"><div class="row"><strong>' + escapeHtml(o.id) + '</strong><span class="badge">' + escapeHtml(labels[o.status] || o.status) + '</span></div><p>' + escapeHtml(o.customerName) + ' · ' + escapeHtml(o.address) + '</p><div>' + o.items.map(i => '<div class="row"><span>' + escapeHtml(i.name) + ' × ' + i.qty + '</span><span>' + money(i.price * i.qty) + '</span></div>').join('') + '</div><div class="row"><strong>Total</strong><strong>' + money(o.total) + '</strong></div>';
}
function orders() {
  app.innerHTML = '<h1>Pesanan saya</h1><div class="stack">' + (state.orders.map(o => orderCard(o) + '</article>').join('') || '<p class="panel empty">Belum ada pesanan.</p>') + '</div>';
}
function courier() {
  app.innerHTML = '<h1>Pengantaran</h1><p>Daftar pesanan yang ditugaskan kepada Anda.</p><div class="stack">' + (state.orders.map(o => orderCard(o) + '<div class="actions">' + (o.status === 'siap' ? '<button class="primary" data-action="status" data-id="' + escapeHtml(o.id) + '" data-status="diantar">Mulai antar</button>' : o.status === 'diantar' ? '<button class="primary" data-action="status" data-id="' + escapeHtml(o.id) + '" data-status="selesai">Selesaikan</button>' : '') + '</div></article>').join('') || '<p class="panel empty">Belum ada tugas pengantaran.</p>') + '</div>';
}
function admin() {
  const p = state.products.find(x => x.id === state.editing) || {};
  const couriers = state.identities.filter(i => i.role === 'courier');
  app.innerHTML = '<h1>Panel admin</h1><section class="stack"><h2>Kelola produk</h2><form id="product-form" class="panel stack"><div class="split"><label class="field">Nama<input name="name" required value="' + escapeHtml(p.name) + '"></label><label class="field">Kategori<input name="category" required value="' + escapeHtml(p.category) + '"></label><label class="field">Harga<input type="number" min="1" name="price" required value="' + escapeHtml(p.price) + '"></label><label class="field">Stok<input type="number" min="0" name="stock" required value="' + escapeHtml(p.stock) + '"></label></div><label class="field">Deskripsi<textarea name="description" required>' + escapeHtml(p.description) + '</textarea></label><div class="actions"><button class="primary">' + (p.id ? 'Simpan perubahan' : 'Tambah produk') + '</button>' + (p.id ? '<button type="button" data-action="edit" data-id="">Batal</button>' : '') + '</div></form><div class="panel stack">' + state.products.map(x => '<div class="line"><div><strong>' + escapeHtml(x.name) + '</strong><p>' + money(x.price) + ' · Stok ' + x.stock + '</p></div><button data-action="edit" data-id="' + escapeHtml(x.id) + '">Edit</button></div>').join('') + '</div><h2>Kelola pesanan</h2>' + (state.orders.map(o => orderCard(o) + '<div class="actions">' + (o.status === 'diterima' ? '<button data-action="status" data-id="' + escapeHtml(o.id) + '" data-status="disiapkan">Siapkan</button>' : '') + (o.status === 'disiapkan' ? '<button data-action="status" data-id="' + escapeHtml(o.id) + '" data-status="siap">Tandai siap</button>' : '') + (o.status === 'siap' ? '<select aria-label="Pilih pengantar" id="courier-' + escapeHtml(o.id) + '">' + couriers.map(c => '<option value="' + escapeHtml(c.id) + '">' + escapeHtml(c.name) + '</option>').join('') + '</select><button data-action="assign" data-id="' + escapeHtml(o.id) + '">Tugaskan</button>' : '') + (['diterima','disiapkan','siap'].includes(o.status) ? '<button data-action="status" data-id="' + escapeHtml(o.id) + '" data-status="dibatalkan">Batalkan</button>' : '') + '</div></article>').join('') || '<p class="panel empty">Belum ada pesanan.</p>') + '</section>';
}
function render() {
  identitySelect.innerHTML = state.identities.map(i => '<option value="' + escapeHtml(i.id) + '" ' + (i.id === state.identity ? 'selected' : '') + '>' + escapeHtml(i.name) + '</option>').join('');
  document.querySelector('#nav').innerHTML = (current().role === 'customer' ? [['shop','Katalog'],['cart','Keranjang (' + cartCount() + ')'],['orders','Pesanan']] : current().role === 'courier' ? [['courier','Pengantaran']] : [['admin','Admin']]).map(([page, label]) => '<button data-action="page" data-page="' + page + '" ' + (state.page === page ? 'aria-current="page"' : '') + '>' + label + '</button>').join('');
  ({ shop, cart, orders, courier, admin }[state.page] || shop)();
}
async function refresh() {
  const catalog = await api('/api/catalog');
  state.products = catalog.products;
  state.identities = catalog.identities;
  state.orders = await api('/api/orders');
}
document.addEventListener('click', async e => {
  const b = e.target.closest('[data-action]');
  if (!b) return;
  const { action, id, page, status } = b.dataset;
  try {
    message('');
    if (action === 'page') { state.page = page; render(); }
    if (action === 'add') {
      const p = state.products.find(x => x.id === id);
      if (p && (state.cart[id] || 0) < p.stock) state.cart[id] = (state.cart[id] || 0) + 1;
      else message('Stok tidak mencukupi.', true);
      render();
    }
    if (action === 'minus') { state.cart[id] = Math.max(0, (state.cart[id] || 0) - 1); if (!state.cart[id]) delete state.cart[id]; render(); }
    if (action === 'edit') { state.editing = id || null; render(); }
    if (action === 'status') { await api('/api/orders/' + encodeURIComponent(id) + '/status', 'POST', { status }); await refresh(); render(); message('Status diperbarui.'); }
    if (action === 'assign') { const courierId = document.getElementById('courier-' + id).value; await api('/api/orders/' + encodeURIComponent(id) + '/assign', 'POST', { courierId }); await refresh(); render(); message('Pengantar ditugaskan.'); }
  } catch (err) { message(err.message, true); }
});
document.addEventListener('input', e => {
  if (e.target.id === 'search') { state.query = e.target.value; document.querySelector('#products').innerHTML = productCards(); }
});
document.addEventListener('change', async e => {
  try {
    if (e.target.id === 'category') { state.category = e.target.value; document.querySelector('#products').innerHTML = productCards(); }
    if (e.target === identitySelect) {
      state.identity = e.target.value;
      await refresh();
      state.page = current().role === 'admin' ? 'admin' : current().role === 'courier' ? 'courier' : 'shop';
      state.editing = null; message(''); render();
    }
  } catch (err) { message(err.message, true); }
});
document.addEventListener('submit', async e => {
  if (!['checkout','product-form'].includes(e.target.id)) return;
  e.preventDefault();
  const form = Object.fromEntries(new FormData(e.target));
  try {
    if (e.target.id === 'checkout') {
      await api('/api/orders', 'POST', { address: form.address, items: Object.entries(state.cart).map(([productId, qty]) => ({ productId, qty })) });
      state.cart = {}; state.page = 'orders'; await refresh(); render(); message('Pesanan berhasil dibuat.');
    } else {
      const body = { ...form, price: Number(form.price), stock: Number(form.stock) };
      await api(state.editing ? '/api/products/' + encodeURIComponent(state.editing) : '/api/products', state.editing ? 'PUT' : 'POST', body);
      state.editing = null; await refresh(); render(); message('Produk berhasil disimpan.');
    }
  } catch (err) { message(err.message, true); }
});
refresh().then(render).catch(err => message(err.message, true));

