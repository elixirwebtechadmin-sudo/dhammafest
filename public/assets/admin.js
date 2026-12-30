/* Shared by every admin screen: drawing form fields, picking photos, ordering rows. */
const $ = (sel, root = document) => root.querySelector(sel);
const $$ = (sel, root = document) => [...root.querySelectorAll(sel)];

/** el('button', {class:'x', onclick:fn}, child, child) — text children are never treated as HTML. */
function el(tag, props = {}, ...kids) {
  const n = document.createElement(tag);
  for (const [k, v] of Object.entries(props)) {
    if (k.startsWith('on')) n.addEventListener(k.slice(2), v);
    else if (k === 'html') n.innerHTML = v;
    else if (k === 'value' || (k in n && typeof v !== 'string')) n[k] = v;
    else if (v !== null && v !== undefined) n.setAttribute(k, v);
  }
  n.append(...kids.flat().filter(k => k !== null && k !== undefined));
  return n;
}
const btn = (label, onclick, props = {}) => el('button', { type: 'button', onclick, ...props }, label);

function toast(text, bad = false) {
  $('.toast')?.remove();
  const t = el('p', { class: 'toast' + (bad ? ' bad' : ''), role: 'status' }, text);
  ($$('dialog[open]').pop() || document.body).append(t);
  setTimeout(() => t.remove(), bad ? 7000 : 3000);
}

const token = () => $('meta[name=csrf]')?.content || '';
async function api(url, body) {
  const form = body instanceof FormData;
  const opts = body === undefined ? {} : { method: 'POST', body: form ? body : JSON.stringify(body) };
  opts.headers = { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': token(), ...(form || body === undefined ? {} : { 'Content-Type': 'application/json' }) };
  let res, data;
  try { res = await fetch(url, opts); } catch { throw new Error('No connection to the server. Check your internet and try again.'); }
  try { data = await res.json(); } catch { data = {}; }
  if (!res.ok) throw Object.assign(new Error(data.error || 'The server could not do this. Reload the page and try again.'), { status: res.status });
  return data;
}

function dialog(title, ...body) {
  const d = el('dialog', {}, el('div', { class: 'bar' }, el('h2', {}, title), btn('Close', () => d.close())), ...body);
  d.addEventListener('close', () => d.remove());
  document.body.append(d);
  d.showModal();
  return d;
}

/* Drag to reorder. The dragged row is marked by index; `done(from, to)` gets the result. */
function sortable(rows, handle, done) {
  let from = -1;
  rows.forEach((row, i) => {
    const h = handle(row);
    h.draggable = true;
    h.addEventListener('dragstart', e => { from = i; e.dataTransfer.effectAllowed = 'move'; e.dataTransfer.setData('text/x-row', String(i)); e.dataTransfer.setDragImage(row, 10, 10); });
    h.addEventListener('dragend', () => { from = -1; rows.forEach(r => r.classList.remove('over')); });
    row.addEventListener('dragover', e => { if (from < 0) return; e.preventDefault(); e.stopPropagation(); rows.forEach(r => r.classList.toggle('over', r === row)); });
    row.addEventListener('drop', e => { if (from < 0) return; e.preventDefault(); e.stopPropagation(); const f = from; from = -1; if (f !== i) done(f, i); else row.classList.remove('over'); });
  });
}
const moved = (list, from, to) => { const a = [...list]; a.splice(to, 0, ...a.splice(from, 1)); return a; };

/* ---------- photos and files ---------- */
/* Phone photos are often larger than a server accepts, so shrink them here first. */
async function shrink(file) {
  if (file.size < 1.2e6 || !/^image\/(jpeg|png|webp)$/.test(file.type)) return file;
  try {
    const img = await createImageBitmap(file, { imageOrientation: 'from-image' });
    const scale = Math.min(1, 2000 / Math.max(img.width, img.height));
    const c = el('canvas', { width: Math.round(img.width * scale), height: Math.round(img.height * scale) });
    c.getContext('2d').drawImage(img, 0, 0, c.width, c.height);
    const type = file.type === 'image/jpeg' ? 'image/jpeg' : 'image/webp';
    const blob = await new Promise(done => c.toBlob(done, type, 0.86));
    return blob && blob.size < file.size ? new File([blob], file.name, { type: blob.type }) : file;
  } catch { return file; }
}
async function uploadAll(files, say) {
  const done = [];
  let n = 0;
  for (const f of files) {
    say(`Uploading ${++n} of ${files.length}…`);
    const fd = new FormData();
    fd.append('file', await shrink(f));
    try { done.push((await api(CONFIG.mediaUpload, fd)).file); } catch (e) { toast(`${f.name}: ${e.message}`, true); }
  }
  say(done.length ? `${done.length} uploaded.` : '');
  return done;
}
function dropZone(zone, after) {
  const say = t => { $('[data-status]', zone).textContent = t; };
  const go = async files => { if (files.length) after(await uploadAll([...files], say)); };
  $('input[type=file]', zone).addEventListener('change', e => { go(e.target.files); });
  zone.addEventListener('dragover', e => { e.preventDefault(); zone.classList.add('over'); });
  zone.addEventListener('dragleave', () => zone.classList.remove('over'));
  zone.addEventListener('drop', e => { e.preventDefault(); zone.classList.remove('over'); go(e.dataTransfer.files); });
}
async function pickFile(kind, done) {
  const isImage = kind === 'image';
  const zone = el('div', { class: 'drop' }, el('label', { class: 'btn primary' }, 'Upload from this device', el('input', { class: 'sr', type: 'file', accept: isImage ? 'image/jpeg,image/png,image/webp,image/gif' : 'application/pdf' })), el('p', { 'data-status': '', role: 'status' }));
  const grid = el('ul', { class: 'media' });
  const d = dialog(isImage ? 'Choose a photo' : 'Choose a file', zone, grid);
  const choose = f => { done(f.path); d.close(); };
  dropZone(zone, files => { const f = files.find(x => x.image === isImage); if (f) choose(f); else if (files.length) toast(isImage ? 'That is not a picture.' : 'That is not a PDF.', true); });
  try {
    const files = (await api(CONFIG.mediaList)).files.filter(f => f.image === isImage);
    grid.append(...files.map(f => el('li', {}, el('button', { type: 'button', class: 'pick', onclick: () => choose(f) }, isImage ? el('img', { src: f.url, alt: '', loading: 'lazy' }) : el('span', { class: 'pdf' }, 'PDF'), f.name))));
    if (!files.length) grid.replaceWith(el('p', { class: 'muted' }, 'Nothing uploaded yet.'));
  } catch (e) { toast(e.message, true); }
}

/* ---------- fields ---------- */
let CONFIG = {}, uid = 0;

function defaults(fields) {
  const out = {};
  for (const [k, f] of Object.entries(fields)) out[k] = structuredClone(f.default ?? (f.type === 'list' ? [] : f.type === 'toggle' ? false : f.type === 'number' ? 0 : f.type === 'select' ? (f.options[0]?.[0] ?? '') : ''));
  return out;
}
const wrapField = (f, id, ...inner) => el('div', { class: 'fld' }, el('label', { for: id, style: 'margin:0' }, f.label), f.help ? el('small', {}, f.help) : null, ...inner);

/** Draws inputs for `fields`, writing straight into `data` and calling change() after every edit. */
function drawFields(fields, data, change, path = '') {
  return Object.entries(fields).map(([key, f]) => {
    const id = `f${++uid}`, at = path + key;
    if (data[key] === undefined || data[key] === null) data[key] = defaults({ [key]: f })[key];
    const set = v => { data[key] = v; change(at); };
    switch (f.type) {
      case 'textarea': return wrapField(f, id, el('textarea', { id, 'data-path': at, value: String(data[key]), rows: 3, oninput: e => set(e.target.value) }));
      case 'number': return wrapField(f, id, el('input', { id, type: 'number', min: 0, max: 100, value: String(data[key]), oninput: e => set(Number(e.target.value) || 0) }));
      case 'toggle': return el('label', { class: 'check' }, el('input', { type: 'checkbox', checked: !!data[key], onchange: e => set(e.target.checked) }), f.label);
      case 'select': return wrapField(f, id, el('select', { id, onchange: e => set(e.target.value) }, f.options.map(([v, t]) => el('option', { value: v, selected: v === String(data[key]) }, t))));
      case 'url': return wrapField(f, id, el('input', { id, list: linkList(), placeholder: 'Choose a page or paste a link', value: data[key], oninput: e => set(e.target.value) }));
      case 'image': case 'file': return fileField(f, id, data[key], set);
      case 'motif': return motifField(f, id, data[key], set);
      case 'rich': return richField(f, id, data[key], set);
      case 'list': return listField(f, id, data[key], set, change, at);
      default: return wrapField(f, id, el('input', { id, 'data-path': at, value: data[key], oninput: e => set(e.target.value) }));
    }
  });
}
function linkList() {
  if (!$('#links')) document.body.append(el('datalist', { id: 'links' }, CONFIG.links.map(l => el('option', { value: l.url }, l.title))));
  return 'links';
}
function fileField(f, id, value, set) {
  const box = el('div', { class: 'imgf' });
  const draw = v => box.replaceChildren(...[
    v && f.type === 'image' ? el('img', { src: CONFIG.base + v, alt: '' }) : null,
    v && f.type === 'file' ? el('a', { href: CONFIG.base + v, target: '_blank', rel: 'noopener' }, 'Open the file') : null,
    btn(v ? 'Change' : (f.type === 'image' ? 'Choose photo' : 'Choose file'), () => pickFile(f.type, p => { set(p); draw(p); }), { id }),
    v ? btn('Remove', () => { set(''); draw(''); }) : null].filter(Boolean));
  draw(value);
  return wrapField(f, id, box);
}
function motifField(f, id, value, set) {
  const all = [['', { name: 'None', svg: '' }], ...Object.entries(CONFIG.motifs)];
  const box = el('div', { class: 'motifs', id, role: 'group', 'aria-label': f.label });
  box.append(...all.map(([k, m]) => btn('', e => { set(k); $$('button', box).forEach(b => b.setAttribute('aria-pressed', b === e.currentTarget)); }, { title: m.name, 'aria-label': m.name, 'aria-pressed': String(k === value), html: m.svg || 'None' })));
  return wrapField(f, id, box);
}
function richField(f, id, value, set) {
  const box = el('div', { class: 'richbox', id, contenteditable: 'true', role: 'textbox', 'aria-multiline': 'true', 'aria-label': f.label, html: value });
  const save = () => set(box.innerHTML);
  const cmd = (c, v) => { box.focus(); document.execCommand(c, false, v); save(); };
  box.addEventListener('focus', () => document.execCommand('defaultParagraphSeparator', false, 'p'));
  box.addEventListener('input', save);
  // Paste words only, so formatting from Word or WhatsApp does not come along.
  box.addEventListener('paste', e => { e.preventDefault(); const t = e.clipboardData.getData('text/plain'); const parts = t.split(/\r?\n\s*\r?\n/); if (parts.length > 1) document.execCommand('insertHTML', false, parts.map(p => el('p', {}, p.trim()).outerHTML).join('')); else document.execCommand('insertText', false, t); });
  const link = () => {
    const sel = getSelection(), range = sel.rangeCount && box.contains(sel.anchorNode) ? sel.getRangeAt(0).cloneRange() : null;
    if (!range || range.collapsed) return toast('Select the words that should become a link first.');
    const input = el('input', { list: linkList(), placeholder: '/about or https://…' });
    const d = dialog('Add a link', el('label', {}, 'Goes to', input), btn('Add link', () => {
      const v = input.value.trim(); d.close(); box.focus(); sel.removeAllRanges(); sel.addRange(range);
      if (/^(https?:\/\/|mailto:|tel:|\/(?!\/)|#)/i.test(v)) { document.execCommand('createLink', false, v); save(); } else if (v) toast('Start the link with / for this site, or https:// for another.', true);
    }, { class: 'primary' }));
    d.classList.add('small');
  };
  const tools = [['Bold', () => cmd('bold')], ['Italic', () => cmd('italic')], ['Heading', () => cmd('formatBlock', 'h3')], ['Paragraph', () => cmd('formatBlock', 'p')], ['Bullets', () => cmd('insertUnorderedList')], ['Numbers', () => cmd('insertOrderedList')], ['Link', link], ['Clear', () => { cmd('unlink'); cmd('removeFormat'); }]];
  return wrapField(f, id, el('div', { class: 'richbar' }, tools.map(([t, fn]) => btn(t, fn, { onmousedown: e => e.preventDefault() }))), box);
}
function listField(f, id, rows, set, change, at) {
  const box = el('div', { class: 'rows', id });
  let open = -1;
  const nameOf = r => { const words = Object.keys(f.fields).filter(k => ['text', 'textarea'].includes(f.fields[k].type) && r[k]).map(k => r[k]); return words.length ? words.join('  ') : (r.image ? 'Photo' : 'Empty'); };
  const update = list => { rows = list; set(rows); draw(); };
  const draw = () => {
    const items = rows.map((r, i) => {
      const name = btn(nameOf(r), () => { open = open === i ? -1 : i; draw(); }, { class: 'name', 'aria-expanded': String(open === i) });
      const row = el('div', { class: 'row' },
        el('div', { class: 'row-head' }, el('span', { class: 'hand', 'aria-hidden': 'true' }, '⠿'), name,
          btn('↑', () => { open = -1; update(moved(rows, i, i - 1)); }, { 'aria-label': 'Move up', disabled: i === 0 }), btn('↓', () => { open = -1; update(moved(rows, i, i + 1)); }, { 'aria-label': 'Move down', disabled: i === rows.length - 1 }),
          btn('Remove', () => { open = -1; update(rows.filter((_, x) => x !== i)); })));
      if (open === i) row.append(el('div', { class: 'row-body' }, drawFields(f.fields, r, p => { name.textContent = nameOf(r); change(p); }, `${at}.${i}.`)));
      return row;
    });
    box.replaceChildren(...items, btn('Add', () => { open = rows.length; update([...rows, defaults(f.fields)]); }));
    sortable(items, r => $('.hand', r), (a, b) => { open = -1; update(moved(rows, a, b)); });
  };
  draw();
  return wrapField(f, id, box);
}

/* ---------- ordinary screens ---------- */
document.addEventListener('DOMContentLoaded', () => {
  const cfg = $('#form-config');
  if (cfg) CONFIG = JSON.parse(cfg.textContent);

  $('.side-btn')?.addEventListener('click', e => { const o = $('.side nav').classList.toggle('open'); e.target.setAttribute('aria-expanded', o); });

  $$('form[data-confirm]').forEach(f => f.addEventListener('submit', e => { if (!confirm(f.dataset.confirm)) e.preventDefault(); }));

  // Parts of a form that apply only to one choice, e.g. data-when="driver=MySQLi".
  $$('[data-when]').forEach(box => {
    const [name, want] = box.dataset.when.split('='), form = box.closest('form');
    const sync = () => { box.hidden = new FormData(form).get(name) !== want; };
    form.addEventListener('change', sync); sync();
  });

  const form = $('form[data-form]');
  if (form) {
    let dirty = false;
    const data = CONFIG.data, change = () => { dirty = true; };
    const target = $('[data-fields]', form);
    if (CONFIG.sections) for (const [name, fields] of Object.entries(CONFIG.sections)) target.append(el('h2', {}, name), ...drawFields(fields, data, change));
    else target.append(...drawFields(CONFIG.fields, data, change));
    form.addEventListener('input', change);
    form.addEventListener('submit', () => { dirty = false; form.elements.data.value = JSON.stringify(data); });
    addEventListener('beforeunload', e => { if (dirty) e.preventDefault(); });
  }

  const zone = $('[data-drop]');
  if (zone) dropZone(zone, files => { if (files.length) location.reload(); });

  const table = $('table[data-order]');
  if (table) {
    const body = $('tbody', table);
    const save = async rows => { body.append(...rows); wire(); try { await api(table.dataset.order, { ids: rows.map(r => r.dataset.id) }); toast('Order saved.'); } catch (e) { toast(e.message, true); } };
    const wire = () => { const rows = $$('tr', body); rows.forEach(r => r.classList.remove('over')); table.rowsNow = rows; };
    wire();
    let from = null;
    $$('tr', body).forEach(row => {
      const h = $('.grip span', row); h.draggable = true;
      h.addEventListener('dragstart', e => { from = row; e.dataTransfer.setData('text/x-row', '1'); e.dataTransfer.setDragImage(row, 10, 10); });
      h.addEventListener('dragend', () => { from = null; wire(); });
      row.addEventListener('dragover', e => { if (from) { e.preventDefault(); $$('tr', body).forEach(r => r.classList.toggle('over', r === row)); } });
      row.addEventListener('drop', e => { if (from && from !== row) { e.preventDefault(); const r = table.rowsNow; save(moved(r, r.indexOf(from), r.indexOf(row))); } });
      $$('[data-move]', row).forEach(b => b.addEventListener('click', () => { const r = table.rowsNow, i = r.indexOf(row), to = i + Number(b.dataset.move); if (to >= 0 && to < r.length) save(moved(r, i, to)).then(() => b.focus()); }));
    });
  }
});
