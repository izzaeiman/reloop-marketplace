(function () {
  'use strict';

  /* Mobile menu */
  var burger = document.getElementById('rl-burger'), nav = document.getElementById('rl-nav');
  if (burger && nav) {
    burger.addEventListener('click', function () {
      var open = nav.classList.toggle('open');
      burger.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && nav.classList.contains('open')) { nav.classList.remove('open'); burger.setAttribute('aria-expanded', 'false'); burger.focus(); }
    });
  }

  /* Search panel */
  var st = document.getElementById('rl-search-toggle'), sp = document.getElementById('rl-search');
  if (st && sp) {
    st.addEventListener('click', function () {
      var show = sp.hasAttribute('hidden');
      if (show) { sp.removeAttribute('hidden'); var i = sp.querySelector('input[type=search]'); if (i) i.focus(); } else { sp.setAttribute('hidden', ''); }
      st.setAttribute('aria-expanded', show ? 'true' : 'false');
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && !sp.hasAttribute('hidden')) { sp.setAttribute('hidden', ''); st.setAttribute('aria-expanded', 'false'); st.focus(); }
    });
  }

  /* Filters: collapsed by default on small screens */
  var fd = document.querySelector('.rl-filters__d');
  if (fd && window.matchMedia('(max-width: 900px)').matches) { fd.removeAttribute('open'); }

  /* Buy / Borrow / Exchange selector on the product page */
  var box = document.getElementById('rl-box');
  if (!box) { return; }
  var rate = parseFloat(box.dataset.rate) || 0, dep = parseFloat(box.dataset.deposit) || 0;
  var sym = box.dataset.symbol || '', dec = parseInt(box.dataset.decimals, 10) || 0;
  var form = box.closest('form.cart');
  var qty = form ? form.querySelector('.quantity') : null;
  var btn = form ? form.querySelector('.single_add_to_cart_button') : null;
  var btnText = btn ? btn.textContent : '';
  var ex = document.getElementById('rl-exchange'), calc = document.getElementById('rl-calc');
  var s = document.getElementById('reloop_start'), e = document.getElementById('reloop_end');
  var today = new Date(); today.setMinutes(today.getMinutes() - today.getTimezoneOffset());
  var todayStr = today.toISOString().slice(0, 10);
  if (s) { s.min = todayStr; }
  if (e) { e.min = todayStr; }

  function money(v) { return sym + v.toLocaleString('en-US', { minimumFractionDigits: dec, maximumFractionDigits: dec }); }
  function days() {
    if (!s || !e || !s.value || !e.value) { return 0; }
    var d = Math.round((new Date(e.value) - new Date(s.value)) / 86400000) + 1;
    return d > 0 ? d : 0;
  }
  function update() {
    if (!calc) { return; }
    var d = days();
    calc.textContent = d
      ? d + (d > 1 ? ' days' : ' day') + ' × ' + money(rate) + ' = ' + money(d * rate) + ' + refundable deposit ' + money(dep)
      : 'Choose your dates to see the price.';
  }
  function setMode(m) {
    box.querySelectorAll('.rl-mode').forEach(function (l) { l.classList.toggle('on', l.querySelector('input').value === m); });
    box.querySelectorAll('.rl-panel').forEach(function (p) { p.classList.toggle('on', p.getAttribute('data-panel') === m); });
    if (qty) { qty.style.display = m === 'buy' ? '' : 'none'; if (m !== 'buy') { var qi = qty.querySelector('input'); if (qi) { qi.value = 1; } } }
    if (btn) {
      btn.style.display = m === 'exchange' ? 'none' : '';
      btn.textContent = m === 'borrow' ? 'Borrow it' : btnText;
    }
    if (ex) { if (m === 'exchange') { ex.removeAttribute('hidden'); } else { ex.setAttribute('hidden', ''); } }
    if (s) { s.required = m === 'borrow'; }
    if (e) { e.required = m === 'borrow'; }
  }
  box.querySelectorAll('input[name=reloop_mode]').forEach(function (r) { r.addEventListener('change', function () { setMode(r.value); }); });
  if (s) { s.addEventListener('change', function () { if (e) { e.min = s.value || todayStr; if (e.value && e.value < s.value) { e.value = s.value; } } update(); }); }
  if (e) { e.addEventListener('change', update); }
  var checked = box.querySelector('input[name=reloop_mode]:checked');
  setMode(checked ? checked.value : box.dataset.default);
  update();
})();
