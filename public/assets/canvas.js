/* Runs inside the builder's preview frame. Shows the sections and reports what the person does. */
(() => {
  if (parent === window) return;
  const root = document.getElementById('canvas');
  const send = msg => parent.postMessage(msg, location.origin);
  const cache = new Map();
  const line = document.createElement('div');
  line.className = 'drop-line';
  let dragId = null;

  function build(b) {
    const box = document.createElement('div'), inner = document.createElement('div'), bar = document.createElement('div');
    box.className = 'bb'; box.dataset.id = b.id; inner.className = 'bb-in'; bar.className = 'bb-bar';
    const name = document.createElement('span');
    name.draggable = true; name.title = 'Drag to move'; bar.append(name);
    for (const [act, label, title] of [['up', '↑', 'Move up'], ['down', '↓', 'Move down'], ['copy', 'Copy', 'Copy this section'], ['hide', 'Hide', 'Hide from visitors'], ['remove', 'Remove', 'Remove this section']]) {
      const x = document.createElement('button'); x.type = 'button'; x.textContent = label; x.title = title; x.dataset.act = act; bar.append(x);
    }
    name.addEventListener('dragstart', e => { dragId = b.id; e.dataTransfer.setData('text/x-move', b.id); e.dataTransfer.effectAllowed = 'move'; document.body.classList.add('drag'); });
    name.addEventListener('dragend', endDrag);
    box.append(inner, bar);
    return box;
  }
  function endDrag() { dragId = null; line.remove(); document.body.classList.remove('drag'); }

  function show(blocks, selected) {
    const seen = new Set();
    let prev = null;
    root.querySelector('.empty-page')?.remove();
    for (const b of blocks) {
      seen.add(b.id);
      let c = cache.get(b.id);
      if (!c) { c = { box: build(b), html: null }; cache.set(b.id, c); }
      const inner = c.box.firstChild;
      // Never redraw the words someone is typing in.
      if (c.html !== b.html && !inner.querySelector('[data-edit]:focus')) {
        inner.innerHTML = b.html; c.html = b.html;
        inner.querySelectorAll('[data-edit]').forEach(n => { n.contentEditable = 'plaintext-only'; if (n.contentEditable !== 'plaintext-only') n.contentEditable = 'true'; n.spellcheck = true; });
      }
      c.box.classList.toggle('off', b.hidden);
      c.box.querySelector('.bb-bar span').textContent = '⠿ ' + b.name + (b.hidden ? ' (hidden)' : '');
      c.box.querySelector('[data-act=hide]').textContent = b.hidden ? 'Show' : 'Hide';
      const want = prev ? prev.nextSibling : root.firstChild;
      if (want !== c.box) root.insertBefore(c.box, want);
      prev = c.box;
    }
    for (const [id, c] of cache) if (!seen.has(id)) { c.box.remove(); cache.delete(id); }
    if (!blocks.length) { const p = document.createElement('p'); p.className = 'empty-page'; p.textContent = 'Drag a section here to start the page.'; root.append(p); }
    mark(selected);
    send({ do: 'shown' });
  }
  function mark(id, jump) {
    for (const [k, c] of cache) c.box.classList.toggle('on', k === id);
    if (jump) cache.get(id)?.box.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
  }

  addEventListener('message', e => {
    if (e.source !== parent || e.origin !== location.origin) return;
    if (e.data.do === 'show') show(e.data.blocks, e.data.selected);
    if (e.data.do === 'select') mark(e.data.id, e.data.jump);
    if (e.data.do === 'dragging') { document.body.classList.toggle('drag', e.data.on); if (!e.data.on) line.remove(); }
  });

  document.addEventListener('click', e => {
    if (e.target.closest('a,summary,button[type=submit]')) e.preventDefault();
    const box = e.target.closest('.bb'), act = e.target.closest('[data-act]');
    if (!box) return;
    if (act) send({ do: 'act', name: act.dataset.act, id: box.dataset.id });
    else if (!box.classList.contains('on')) send({ do: 'select', id: box.dataset.id });
  });
  document.addEventListener('submit', e => e.preventDefault());
  root.addEventListener('input', e => {
    const n = e.target.closest('[data-edit]');
    if (n) send({ do: 'type', id: n.closest('.bb').dataset.id, path: n.dataset.edit, value: n.innerText.replace(/\u00a0/g, ' ').replace(/\n$/, '') });
  });
  root.addEventListener('keydown', e => { if (e.key === 'Enter' && e.target.matches?.('h1,h2,h3,a,dt,summary span') && !e.shiftKey) { e.preventDefault(); e.target.blur(); } });
  document.addEventListener('keydown', e => {
    if ((e.ctrlKey || e.metaKey) && ['z', 'y', 's'].includes(e.key.toLowerCase())) { e.preventDefault(); document.activeElement?.blur?.(); send({ do: 'key', key: e.key, ctrlKey: e.ctrlKey, metaKey: e.metaKey, shiftKey: e.shiftKey }); }
  });

  /* dropping new sections from the panel, or moving existing ones */
  const spot = y => { const boxes = [...root.querySelectorAll('.bb')]; const i = boxes.findIndex(b => { const r = b.getBoundingClientRect(); return y < r.top + r.height / 2; }); return i < 0 ? boxes.length : i; };
  document.addEventListener('dragover', e => {
    if (![...e.dataTransfer.types].some(t => t === 'text/x-new' || t === 'text/x-move')) return;
    e.preventDefault();
    const i = spot(e.clientY), at = root.querySelectorAll('.bb')[i] || null;
    if (line.nextSibling !== at || !line.isConnected) root.insertBefore(line, at);
    if (e.clientY < 60) scrollBy(0, -18); else if (e.clientY > innerHeight - 60) scrollBy(0, 18);
  });
  document.addEventListener('drop', e => {
    const type = e.dataTransfer.getData('text/x-new'), id = e.dataTransfer.getData('text/x-move');
    if (!type && !id) return;
    e.preventDefault();
    const to = spot(e.clientY);
    endDrag();
    send(type ? { do: 'new', type, to } : { do: 'act', name: 'move', id, to });
  });
  send({ do: 'ready' });
})();
