/* The page builder. `blocks` is the single source of truth; the server turns it into HTML
   and canvas.js (inside the frame) shows it and reports clicks, typing and drops. */
document.addEventListener('DOMContentLoaded', () => {
  const C = CONFIG, frame = $('#frame'), panel = $('#panel'), status = $('#b-status');
  let blocks = C.blocks, selected = null, tab = 'order', version = C.version;
  let changed = C.changed, live = C.live, saving = null, saveTimer, renderTimer, renderNo = 0, ready = false, stopped = false, edits = 0;
  const post = msg => frame.contentWindow.postMessage(msg, location.origin);
  const find = id => blocks.find(b => b.id === id);
  const newId = () => 'b' + Array.from(crypto.getRandomValues(new Uint8Array(6)), n => n.toString(16).padStart(2, '0')).join('');

  /* ----- undo ----- */
  const past = [], future = [];
  let last = JSON.stringify(blocks), lastEdit = 0;
  function remember(merge) {
    const now = JSON.stringify(blocks);
    if (now === last) return false;
    // Typing in one go counts as a single step.
    if (!(merge && Date.now() - lastEdit < 900 && past.length)) { past.push(last); if (past.length > 100) past.shift(); }
    lastEdit = merge ? Date.now() : 0;
    last = now; future.length = 0;
    return true;
  }
  function step(from, to) {
    if (!from.length) return;
    to.push(last); last = from.pop(); blocks = JSON.parse(last); lastEdit = 0;
    if (selected && !find(selected)) selected = null;
    touched(); draw(); render(0);
  }

  /* ----- saving ----- */
  function touched() { changed = true; edits++; show(); clearTimeout(saveTimer); saveTimer = setTimeout(() => save(), 1500); }
  function show(text) {
    status.textContent = text || (stopped ? 'Not saved' : saving ? 'Saving…' : !live ? 'Draft, not published yet' : changed ? 'Draft saved, not published yet' : 'Published');
    $('#undo').disabled = !past.length; $('#redo').disabled = !future.length;
    $('#publish').disabled = live && !changed;
    $('#view').hidden = !live; $('#view').href = C.url.view;
  }
  async function save(extra = {}) {
    clearTimeout(saveTimer);
    while (saving) await saving;
    if (stopped) return false;
    const at = edits;
    saving = api(C.url.save, { blocks, version, ...extra });
    show();
    let ok = true;
    try {
      const r = await saving;
      version = r.version; live = r.live; C.slug = r.slug; C.title = r.title; C.url.view = r.view;
      changed = r.changed || edits !== at;
      savedAt = at;
      $('#b-title').textContent = r.title;
    } catch (e) {
      ok = false; stopped = e.status === 409; toast(e.message, true);
      if (!stopped) saveTimer = setTimeout(() => save(), 8000);
    }
    saving = null; show(ok ? '' : 'Not saved');
    return ok;
  }
  let savedAt = 0;
  addEventListener('beforeunload', e => { if (edits !== savedAt) e.preventDefault(); });

  /* ----- preview ----- */
  function render(wait = 250) {
    clearTimeout(renderTimer);
    renderTimer = setTimeout(async () => {
      const no = ++renderNo;
      try { const r = await api(C.url.render, { blocks }); if (no === renderNo && ready) post({ do: 'show', blocks: r.blocks.map(b => ({ ...b, hidden: !!find(b.id)?.hidden, name: C.defs[find(b.id)?.type]?.name })), selected }); }
      catch (e) { toast(e.message, true); }
    }, wait);
  }

  /* ----- changes to the list of sections ----- */
  const act = {
    add(type, at = blocks.length) { const b = { id: newId(), type, hidden: false, data: defaults(C.defs[type].fields) }; blocks.splice(at, 0, b); selected = b.id; done(true); },
    move(id, to) { const from = blocks.findIndex(b => b.id === id); if (from < 0) return; if (to > from) to--; if (to === from || to < 0) return; blocks = moved(blocks, from, to); done(); },
    up(id) { const i = blocks.findIndex(b => b.id === id); if (i > 0) { blocks = moved(blocks, i, i - 1); done(true); } },
    down(id) { const i = blocks.findIndex(b => b.id === id); if (i < blocks.length - 1) { blocks = moved(blocks, i, i + 1); done(true); } },
    copy(id) { const i = blocks.findIndex(b => b.id === id), b = structuredClone(blocks[i]); b.id = newId(); blocks.splice(i + 1, 0, b); selected = b.id; done(true); },
    hide(id) { const b = find(id); b.hidden = !b.hidden; done(); },
    remove(id) { blocks = blocks.filter(b => b.id !== id); if (selected === id) selected = null; done(); toast('Section removed. Press Undo to bring it back.'); },
  };
  let scroll = false;
  function done(jump = false) { scroll = jump; if (remember()) touched(); draw(); render(0); }
  function select(id, jump) { selected = id; draw(); post({ do: 'select', id, jump }); }

  /* ----- left panel ----- */
  function draw() {
    const b = selected && find(selected);
    $$('[data-tab]').forEach(t => t.setAttribute('aria-pressed', !b && t.dataset.tab === tab));
    panel.replaceChildren(...(b ? editor(b) : tab === 'add' ? palette() : order()));
    show();
  }
  function editor(b) {
    const def = C.defs[b.type];
    const fields = drawFields(def.fields, b.data, () => { if (remember(true)) { touched(); render(); } });
    return [btn('Back to sections', () => { selected = null; tab = 'order'; draw(); post({ do: 'select', id: null }); }), el('h2', { style: 'margin-top:1rem' }, def.name),
      ...(fields.length ? fields : [el('p', { class: 'muted' }, 'This section needs no settings.')]),
      ...(def.group === 'From your records' ? [el('p', { class: 'muted' }, 'The items themselves are edited under Content in the admin.')] : [])];
  }
  function palette() {
    const groups = {};
    for (const [type, d] of Object.entries(C.defs)) (groups[d.group] ??= []).push([type, d]);
    return [el('p', { class: 'muted' }, 'Drag a section onto the page, or click to add it at the end.'), ...Object.entries(groups).flatMap(([g, list]) => [el('h3', {}, g), el('div', { class: 'pal' }, list.map(([type, d]) =>
      btn('', () => act.add(type), { draggable: true, 'data-type': type, ondragstart: e => { e.dataTransfer.setData('text/x-new', type); e.dataTransfer.effectAllowed = 'copy'; post({ do: 'dragging', on: true }); }, ondragend: () => post({ do: 'dragging', on: false }), html: '' })))])]
      .map(n => { $$('[data-type]', n).forEach(b => b.append(C.defs[b.dataset.type].name, el('small', {}, C.defs[b.dataset.type].desc))); return n; });
  }
  function order() {
    if (!blocks.length) return [el('p', { class: 'empty' }, 'This page is empty. Open “Add section” to start.')];
    const rows = blocks.map((b, i) => {
      const words = b.data.title || b.data.heading || b.data.text || '';
      return el('div', { class: 'row' + (b.hidden ? ' off' : '') }, el('div', { class: 'row-head' }, el('span', { class: 'hand', 'aria-hidden': 'true' }, '⠿'),
        btn(C.defs[b.type].name + (words ? `: ${words}` : ''), () => select(b.id, true), { class: 'name' }),
        btn('↑', () => act.up(b.id), { 'aria-label': 'Move up', disabled: i === 0 }), btn('↓', () => act.down(b.id), { 'aria-label': 'Move down', disabled: i === blocks.length - 1 })));
    });
    sortable(rows, r => $('.hand', r), (a, b) => { blocks = moved(blocks, a, b); done(); });
    return [el('p', { class: 'muted', style: 'margin-bottom:.8rem' }, 'Click a section to edit it. Drag to reorder.'), el('div', { class: 'rows' }, rows)];
  }

  /* ----- messages from the preview ----- */
  addEventListener('message', e => {
    if (e.source !== frame.contentWindow || e.origin !== location.origin) return;
    const m = e.data;
    if (m.do === 'ready') { ready = true; render(0); }
    if (m.do === 'shown') { if (scroll && selected) post({ do: 'select', id: selected, jump: true }); scroll = false; }
    if (m.do === 'select' && find(m.id)) select(m.id, false);
    if (m.do === 'act' && act[m.name] && (find(m.id))) act[m.name](m.id, m.to);
    if (m.do === 'new' && C.defs[m.type]) act.add(m.type, m.to);
    if (m.do === 'key') keys(m);
    if (m.do === 'type') {
      const b = find(m.id); if (!b) return;
      const path = m.path.split('.'), key = path.pop(), into = path.reduce((o, k) => o?.[k], b.data);
      if (!into || typeof into[key] !== 'string') return;
      into[key] = m.value;
      if (remember(true)) touched();
      const input = $(`[data-path="${m.path}"]`, panel); if (input) input.value = m.value;
    }
  });

  /* ----- top bar ----- */
  $$('[data-tab]').forEach(t => t.addEventListener('click', () => { selected = null; tab = t.dataset.tab; draw(); post({ do: 'select', id: null }); }));
  $('#undo').onclick = () => step(past, future);
  $('#redo').onclick = () => step(future, past);
  $$('[data-width]').forEach(b => b.addEventListener('click', () => { frame.style.width = b.dataset.width ? b.dataset.width + 'px' : ''; $$('[data-width]').forEach(x => x.setAttribute('aria-pressed', x === b)); }));
  $('#publish').onclick = async () => { if (await save({ publish: true })) toast('Published. Visitors see this version now.'); };
  function keys(e) {
    const k = e.key.toLowerCase();
    if (!(e.ctrlKey || e.metaKey)) return false;
    if (k === 'z' && !e.shiftKey) { step(past, future); return true; }
    if (k === 'y' || (k === 'z' && e.shiftKey)) { step(future, past); return true; }
    if (k === 's') { save(); return true; }
    return false;
  }
  addEventListener('keydown', e => { if (!$('dialog[open]') && keys(e)) e.preventDefault(); });

  $('#page-settings').onclick = () => {
    const meta = { title: C.title, slug: C.slug, description: C.description };
    const text = (k, label, help, props = {}) => el('label', {}, label, el('input', { value: meta[k], oninput: e => { meta[k] = e.target.value; }, ...props }), help ? el('small', {}, help) : null);
    const d = dialog('Page settings', text('title', 'Page name'), C.fixed ? null : text('slug', 'Web address', 'Small letters, numbers and hyphens. Old links to this page stop working if you change it.'),
      el('label', {}, 'Description for Google and WhatsApp', el('textarea', { rows: 3, maxlength: 300, value: meta.description, oninput: e => { meta.description = e.target.value; } })),
      btn('Save page settings', async () => { if (await save({ meta })) { C.description = meta.description; d.close(); toast('Page settings saved.'); } }, { class: 'primary' }),
      el('h2', { style: 'margin-top:1.6rem' }, 'Earlier versions'),
      C.revisions.length ? el('ul', { class: 'todo' }, C.revisions.map(r => el('li', {}, `${new Date(r.created_at.replace(' ', 'T')).toLocaleString('en-IN', { dateStyle: 'medium', timeStyle: 'short' })}, by ${r.user_name} `, btn('Bring back', async () => { try { blocks = (await api(`${C.url.revision}/${r.id}`)).blocks; selected = null; done(); d.close(); toast('Brought back as a draft. Publish to show it to visitors.'); } catch (e) { toast(e.message, true); } })))) : el('p', { class: 'muted' }, 'Versions are listed here after you publish and reopen the page.'),
      live && changed ? el('p', { style: 'margin-top:1.2rem' }, btn('Discard draft changes', () => { if (confirm('Throw away every change since the page was last published?')) { edits = savedAt; $('#discard').submit(); } }, { class: 'danger' })) : null);
    d.classList.add('small');
  };

  draw();
  // The frame may have announced itself before this script was listening.
  const start = () => { if (!ready && frame.contentDocument?.getElementById('canvas')) { ready = true; render(0); } };
  frame.addEventListener('load', start);
  if (frame.contentDocument?.readyState === 'complete') start();
});
