// Same-origin session + CSRF. No bearer token or credentials stored in JS storage.
export class ApiError extends Error {
    constructor(status, body, retryAfter) { super(body?.message || `HTTP ${status}`); this.status = status; this.body = body; this.retryAfter = retryAfter; }
}
export async function requestJson(base, path, csrf, options = {}) {
    // Refuse absolute URLs, network paths and dot-segment escape before sending CSRF.
    const origin = typeof window !== 'undefined' ? window.location.origin : 'http://localhost';
    if (base !== '/api/v1' || typeof path !== 'string' || !path.startsWith('/') || path.startsWith('//') || /[\\\r\n]/.test(path)) throw new Error('Path API tidak valid.');
    const target = new URL(`${base}${path}`, origin);
    if (target.origin !== origin || !target.pathname.startsWith('/api/v1/') || target.hash || /%(?:2f|5c|00|2e)/i.test(target.pathname)) throw new Error('Path API tidak valid.');
    const response = await fetch(`${target.pathname}${target.search}`, {
        method: options.method || 'GET', credentials: 'same-origin', cache: 'no-store', redirect: 'error',
        // Sanctum recognizes first-party browser requests by Origin/Referer.
        // Override document no-referrer only for same-origin API fetch, sending the origin root (no path/query).
        ...(typeof window !== 'undefined' ? {referrer: `${window.location.origin}/`, referrerPolicy: 'same-origin'} : {}),
        headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrf, ...(options.body ? { 'Content-Type': 'application/json' } : {}) },
        ...(options.body ? { body: JSON.stringify(options.body) } : {}),
    });
    if (response.status === 204) return null;
    const body = await response.json().catch(() => null);
    if (!response.ok) throw new ApiError(response.status, body, response.headers.get('Retry-After'));
    if (!body) throw new Error('Respons JSON tidak valid.');
    return body;
}
export function errorMessage(error) {
    const messages = {401:'Sesi berakhir. Masuk kembali melalui website.',403:'Anda tidak memiliki izin untuk tindakan ini.',404:'Data tidak ditemukan. Muat ulang daftar.',419:'Sesi tidak berlaku. Muat ulang halaman.',422:'Data tidak valid atau melanggar aturan bisnis.',429:`Terlalu banyak permintaan. Coba lagi${error.retryAfter ? ` dalam ${error.retryAfter} detik` : ' nanti'}.`};
    return messages[error.status] || 'Gagal memuat data. Periksa koneksi atau muat ulang halaman.';
}
function init(root) {
    const $ = selector => root.querySelector(selector);
    const api = (path, options) => requestJson(root.dataset.base, path, root.dataset.csrf, options);
    let page = 1, last = 1, editId = null, busy = false, categoriesReady = false;
    const filter = $('[data-filter]'), editor = $('[data-editor]'), form = $('[data-device-form]'), tbody = $('[data-rows]');
    const message = (text, bad = false) => { const el = $('[data-message]'); el.textContent = text; el.className = `rounded-lg border p-3 text-sm ${bad ? 'text-red-700 bg-red-50 border-red-200' : 'text-emerald-700 bg-emerald-50 border-emerald-200'}`; };
    function loading(on) { busy = on; $('[data-loading]').classList.toggle('hidden', !on); root.setAttribute('aria-busy', String(on)); root.querySelectorAll('button').forEach(b => b.disabled = on); if (!on) { $('[data-prev]').disabled = page <= 1; $('[data-next]').disabled = page >= last; } }
    function fail(error) { const text = errorMessage(error); message(text, true); if (error.status === 422 && form) { const box = $('[data-validation]'); box.textContent = Object.values(error.body?.errors || {}).flat().join('\n') || error.message; box.classList.remove('hidden'); } }
    async function categories() {
        let current = 1, result;
        for (const sel of root.querySelectorAll('[data-filter-category],[data-form-category]')) while(sel.options.length > 1) sel.remove(1);
        do { result = await api(`/categories?per_page=100&page=${current}`); for (const category of result.data) for (const sel of root.querySelectorAll('[data-filter-category],[data-form-category]')) sel.add(new Option(category.name, category.id)); current++; } while (current <= result.last_page);
        categoriesReady = true;
    }
    function button(text, action) { const b = document.createElement('button'); b.type = 'button'; b.className = 'text-royal underline mr-3'; b.textContent = text; b.addEventListener('click', action); return b; }
    function render(records) { tbody.replaceChildren(); for (const d of records) { const tr = document.createElement('tr'); tr.className = 'border-b border-slate-200'; for (const value of [`${d.brand} ${d.model}`, d.category?.name, d.customer?.name, d.serial_number]) { const td = document.createElement('td'); td.className = 'p-3'; td.textContent = value || '—'; tr.append(td); } const td = document.createElement('td'); td.className = 'p-3'; if (d.can_update && form) td.append(button('Edit', () => run(async () => open((await api(`/devices/${d.id}`)).data)))); if (d.can_delete) td.append(button('Hapus', () => { if (window.confirm('Hapus perangkat ini?')) run(async () => { await api(`/devices/${d.id}`, {method:'DELETE'}); message('Barang berhasil dihapus.'); await load(page); }); })); if (!td.childNodes.length) td.textContent = '—'; tr.append(td); tbody.append(tr); } $('[data-empty]').classList.toggle('hidden', records.length !== 0); $('[data-table]').classList.toggle('hidden', records.length === 0); }
    async function load(target = 1) { const params = new URLSearchParams(new FormData(filter)); params.set('page', target); params.set('per_page','10'); const result = await api(`/devices?${params}`); page = result.meta.current_page; last = result.meta.last_page; if (page > last && page > 1) return load(last); render(result.data); $('[data-page]').textContent = `Halaman ${page} / ${last} · ${result.meta.total} perangkat`; }
    function open(d = null) { if (!form) return; form.reset(); editId = d?.id ?? null; $('[data-validation]').classList.add('hidden'); $('[data-editor-title]').textContent = d ? 'Edit perangkat' : 'Tambah perangkat'; if ($('[data-owner]')) { $('[data-owner]').classList.toggle('hidden', !!d); form.elements.customer_id.disabled = !!d; form.elements.customer_id.required = !d; } if (d) for (const key of ['brand','model','category_id','serial_number']) form.elements[key].value = d[key] ?? ''; editor.classList.remove('hidden'); form.elements.brand.focus(); }
    async function run(fn) { if (busy) return; loading(true); try { await fn(); } catch(e) { fail(e); } finally { loading(false); } }
    filter.addEventListener('submit', e => { e.preventDefault(); run(() => load(1)); });
    $('[data-refresh]').addEventListener('click', () => run(async () => { if (!categoriesReady) await categories(); await load(page); }));
    $('[data-prev]').addEventListener('click', () => run(() => load(page-1))); $('[data-next]').addEventListener('click', () => run(() => load(page+1)));
    $('[data-add]')?.addEventListener('click', () => open()); $('[data-close]')?.addEventListener('click', () => editor.classList.add('hidden'));
    form?.addEventListener('submit', e => { e.preventDefault(); run(async () => { $('[data-validation]').classList.add('hidden'); const body = Object.fromEntries(new FormData(form)); if (editId || root.dataset.own === '1') delete body.customer_id; await api(editId ? `/devices/${editId}` : '/devices', {method: editId ? 'PUT':'POST', body}); editor.classList.add('hidden'); message('Barang berhasil disimpan.'); await load(1); }); });
    // Promise chaining and async/await are both exercised by the actual page.
    run(() => categories().then(() => load(1)));
}
if (typeof document !== 'undefined') { const root = document.querySelector('#device-api'); if (root) init(root); }
