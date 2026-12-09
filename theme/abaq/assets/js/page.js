/* عَبَق (WordPress): the products come from the dashboard as window.ABAQ; this script adds filter, quick view, quiz and bag. Nothing is sent or stored on a server. */
(function () {
  'use strict';
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var D = window.ABAQ || { products: [], freeFrom: 300, shipFee: 25 };
  var SIZES = [30, 50, 100];
  var P = D.products;
  var byId = function (id) { return P.filter(function (p) { return p.id === id; })[0]; };
  var money = function (v) { return v + ' ر.س'; };

  function bottle(p, uid) {
    var c1 = p.c[0], c2 = p.c[1];
    return '<svg viewBox="0 0 120 170" aria-hidden="true" focusable="false"><defs>' +
      '<linearGradient id="l' + uid + '" x1="0" y1="1" x2="0" y2="0"><stop offset="0" stop-color="' + c1 + '"/><stop offset="1" stop-color="' + c2 + '"/></linearGradient>' +
      '<linearGradient id="g' + uid + '" x1="0" x2="1"><stop offset="0" stop-color="#fff" stop-opacity=".55"/><stop offset=".25" stop-color="#fff" stop-opacity="0"/><stop offset=".8" stop-color="#000" stop-opacity="0"/><stop offset="1" stop-color="#000" stop-opacity=".2"/></linearGradient>' +
      '<linearGradient id="b' + uid + '" x1="0" x2="1"><stop offset="0" stop-color="#8A6226"/><stop offset=".4" stop-color="#E4C58A"/><stop offset="1" stop-color="#8A6226"/></linearGradient></defs>' +
      '<ellipse cx="60" cy="162" rx="40" ry="4.5" fill="#000" opacity=".16"/>' +
      '<rect x="42" y="12" width="36" height="30" rx="5" fill="url(#b' + uid + ')"/>' +
      '<rect x="52" y="40" width="16" height="14" fill="url(#l' + uid + ')" opacity=".92"/>' +
      '<rect x="18" y="52" width="84" height="106" rx="14" fill="url(#l' + uid + ')"/>' +
      '<rect x="18" y="52" width="84" height="106" rx="14" fill="url(#g' + uid + ')"/>' +
      '<rect x="34" y="82" width="52" height="52" rx="3" fill="#FFF7EA" opacity=".93"/>' +
      '<text x="60" y="104" text-anchor="middle" font-family="Jost, sans-serif" font-size="8.5" letter-spacing="2.4" fill="#13302F">ABAQ</text>' +
      '<line x1="46" y1="112" x2="74" y2="112" stroke="#B8863B" stroke-width=".8"/>' +
      '<text x="60" y="124" text-anchor="middle" font-family="El Messiri, serif" font-size="9" fill="#13302F">' + p.name + '</text>' +
      '<path d="M26 66q0-8 9-8" stroke="#fff" stroke-opacity=".7" fill="none" stroke-width="3" stroke-linecap="round"/></svg>';
  }

  /* ---- grid (rendered by the theme) ---- */
  var grid = $('#grid'), shown = $('#shown'), fam = 'all';
  function filter() {
    if (!grid || !shown) return;
    var n = 0;
    grid.querySelectorAll('.card').forEach(function (c) { var ok = fam === 'all' || c.dataset.fam === fam; c.classList.toggle('hide', !ok); if (ok) n++; });
    shown.textContent = n + (n === 1 ? ' عطر' : n === 2 ? ' عطران' : n < 11 ? ' عطور' : ' عطرًا');
  }
  document.querySelectorAll('.chip').forEach(function (b) {
    b.addEventListener('click', function () {
      fam = b.dataset.fam;
      document.querySelectorAll('.chip').forEach(function (x) { x.setAttribute('aria-pressed', String(x === b)); });
      filter();
    });
  });
  filter();

  /* ---- bag ---- */
  var bag = [];
  try { bag = JSON.parse(localStorage.getItem('abaq:bag') || '[]').filter(function (l) { return byId(l.id) && SIZES.indexOf(l.size) > -1 && l.qty > 0; }); } catch (e) { bag = []; }
  var save = function () { try { localStorage.setItem('abaq:bag', JSON.stringify(bag)); } catch (e) { /* storage blocked */ } };
  var linePrice = function (l) { return byId(l.id).prices[SIZES.indexOf(l.size)] * l.qty; };
  function renderBag() {
    var n = bag.reduce(function (s, l) { return s + l.qty; }, 0), sum = bag.reduce(function (s, l) { return s + linePrice(l); }, 0);
    var cnt = $('#bag-count'); cnt.textContent = n; cnt.dataset.n = n;
    $('#lines').innerHTML = bag.length ? bag.map(function (l, i) {
      var p = byId(l.id);
      return '<li class="line">' + bottle(p, 'b' + i) + '<div><strong>' + p.name + '</strong><small>' + l.size + ' مل</small><div class="qty"><button type="button" data-q="' + i + '" data-d="-1" aria-label="أنقصي ' + p.name + '">−</button><span>' + l.qty + '</span><button type="button" data-q="' + i + '" data-d="1" aria-label="زيدي ' + p.name + '">+</button></div></div><span class="price">' + money(linePrice(l)) + '</span></li>';
    }).join('') : '<li class="empty">حقيبتكِ فارغة. اختاري عطرًا من المجموعة.</li>';
    var left = D.freeFrom - sum;
    $('#ship').innerHTML = !bag.length ? '' : left > 0 ? 'أضيفي ' + money(left) + ' ليصبح الشحن مجانًا<div class="bar"><i style="width:' + Math.min(100, Math.round(sum * 100 / D.freeFrom)) + '%"></i></div>' : 'الشحن مجاني لطلبكِ<div class="bar"><i style="width:100%"></i></div>';
    $('#total').textContent = money(sum + (bag.length && left > 0 ? D.shipFee : 0));
    $('#checkout').disabled = !bag.length;
  }
  function add(id, size) {
    var l = bag.filter(function (x) { return x.id === id && x.size === size; })[0];
    if (l) l.qty++; else bag.push({ id: id, size: size, qty: 1 });
    save(); renderBag(); Kit.toast('أُضيف ' + byId(id).name + ' إلى حقيبتكِ');
  }
  var bagDlg = $('#bag');
  var openBag = function () { if (bagDlg.showModal) bagDlg.showModal(); };
  $('#open-bag').addEventListener('click', openBag);
  $('#close-bag').addEventListener('click', function () { bagDlg.close(); });
  bagDlg.addEventListener('click', function (e) { if (e.target === bagDlg) bagDlg.close(); });
  $('#lines').addEventListener('click', function (e) {
    var b = e.target.closest('[data-q]'); if (!b) return;
    var l = bag[+b.dataset.q]; l.qty += +b.dataset.d;
    if (l.qty < 1) bag.splice(+b.dataset.q, 1);
    save(); renderBag();
  });
  $('#checkout').addEventListener('click', function () {
    var lines = bag.map(function (l) { return '• ' + byId(l.id).name + ' ' + l.size + ' مل × ' + l.qty + ' = ' + money(linePrice(l)); }).join('\n');
    bagDlg.close();
    Kit.show('هكذا يصل الطلب إلى متجركِ', lines + '\n\nالمجموع: ' + $('#total').textContent, 'هذا نموذج تصوري: لا دفع هنا ولا يُحفظ أي بيان. في متجركِ الحقيقي تُربط الحقيبة ببوابة الدفع التي تختارينها.');
  });

  /* ---- quick view ---- */
  var quick = $('#quick');
  function openQuick(id) {
    var p = byId(id), i = P.indexOf(p);
    quick.innerHTML = '<div class="qv"><div class="qv-art" style="--tint:' + p.tint + '">' + (p.photo ? '<img src="' + p.photo + '" alt="' + p.name + '، زجاجة عطر (صورة مولّدة بالذكاء الاصطناعي)">' : bottle(p, 'q' + i)) + '</div><div class="qv-body">' +
      '<span class="fam">عائلة ' + p.fam + '</span><h2 id="q-name">' + p.name + '</h2>' +
      '<ul class="pyr"><li><b>في البداية</b>' + p.notes[0] + '</li><li><b>في القلب</b>' + p.notes[1] + '</li><li><b>في الأثر</b>' + p.notes[2] + '</li></ul>' +
      '<fieldset class="sizes"><legend class="sr" style="position:absolute;opacity:0">الحجم</legend>' + SIZES.map(function (s, k) { return '<label><input type="radio" name="size" value="' + s + '"' + (k === 1 ? ' checked' : '') + '><span>' + s + ' مل<b>' + money(p.prices[k]) + '</b></span></label>'; }).join('') + '</fieldset>' +
      '<button class="btn" type="button" id="q-add">أضيفي إلى الحقيبة</button><a class="more" href="' + p.url + '">صفحة العطر</a></div><button class="close" type="button" aria-label="إغلاق">×</button></div>';
    quick.querySelector('.close').addEventListener('click', function () { quick.close(); });
    $('#q-add').addEventListener('click', function () { add(id, +quick.querySelector('input:checked').value); quick.close(); });
    if (quick.showModal) quick.showModal();
  }
  quick.addEventListener('click', function (e) { if (e.target === quick) quick.close(); });
  if (grid) grid.addEventListener('click', function (e) {
    var o = e.target.closest('[data-open]'), a = e.target.closest('[data-add]');
    if (o) openQuick(o.dataset.open); else if (a) add(a.dataset.add, 50);
  });
  var single = $('#single-add');
  if (single) single.addEventListener('click', function () { add(single.dataset.id, +document.querySelector('#sizes input:checked').value); });

  /* ---- quiz: counts how many of the three answers each perfume matches ---- */
  if ($('#quiz')) $('#quiz').addEventListener('submit', function (e) {
    e.preventDefault();
    var f = new FormData(e.target), want = [f.get('occ'), f.get('mood'), f.get('pow')];
    var ranked = P.map(function (p) { return { p: p, s: want.filter(function (w) { return p.t.indexOf(w) > -1; }).length }; })
      .sort(function (a, b) { return b.s - a.s; }).slice(0, 2);
    $('#result').innerHTML = ranked.map(function (r, i) {
      return '<div class="pick">' + bottle(r.p, 'r' + i) + '<div><strong>' + r.p.name + '</strong><small>' + r.p.fam + ' · ' + r.s + ' من 3 تناسب إجاباتكِ</small></div><button class="btn small" type="button" data-open="' + r.p.id + '">عرض</button></div>';
    }).join('');
  });
  if ($('#result')) $('#result').addEventListener('click', function (e) { var o = e.target.closest('[data-open]'); if (o) openQuick(o.dataset.open); });

  renderBag();
})();
