document.documentElement.classList.add('js');
document.addEventListener('DOMContentLoaded', () => {
  const btn = document.querySelector('.menu-btn'), nav = document.getElementById('menu');
  const setMenu = open => { nav.classList.toggle('open', open); btn.setAttribute('aria-expanded', open); };
  btn?.addEventListener('click', () => setMenu(!nav.classList.contains('open')));
  document.addEventListener('keydown', e => { if (e.key === 'Escape' && nav?.classList.contains('open')) { setMenu(false); btn.focus(); } });

  // After sending a form, bring the result into view.
  (document.querySelector('.sent') || document.querySelector('.form .err'))?.scrollIntoView({ block: 'center' });

  // Photos open in a viewer; without scripts they open as plain images.
  const links = [...document.querySelectorAll('[data-photo]')];
  if (!links.length) return;
  const dlg = document.createElement('dialog');
  dlg.className = 'viewer';
  dlg.innerHTML = '<img alt=""><p></p><div><button>Previous</button><button>Next</button><button>Close</button></div>';
  document.body.append(dlg);
  const [prev, next, close] = dlg.querySelectorAll('button'), img = dlg.querySelector('img');
  let at = 0;
  const show = i => { at = (i + links.length) % links.length; const t = links[at].querySelector('img'); img.src = links[at].href; img.alt = t.alt; dlg.querySelector('p').textContent = t.alt; };
  links.forEach((a, i) => a.addEventListener('click', e => { e.preventDefault(); show(i); dlg.showModal(); }));
  prev.onclick = () => show(at - 1); next.onclick = () => show(at + 1); close.onclick = () => dlg.close();
  dlg.addEventListener('keydown', e => { if (e.key === 'ArrowLeft') show(at - 1); if (e.key === 'ArrowRight') show(at + 1); });
  dlg.addEventListener('click', e => { if (e.target === dlg) dlg.close(); });
});
