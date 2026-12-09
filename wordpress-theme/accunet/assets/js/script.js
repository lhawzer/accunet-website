// Reveal on scroll
(function () {
  var els = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (es) { es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } }); }, { threshold: .12 });
    els.forEach(function (el) { io.observe(el); });
  } else { els.forEach(function (el) { el.classList.add('in'); }); }
  var yr = document.getElementById('yr'); if (yr) yr.textContent = new Date().getFullYear();
})();

// Our Works: filters and photo viewer. Works with image blocks inside a group with the class "gallery".
// Give each image block the class cat-pole, cat-site or cat-civil (Advanced > Additional CSS class) to file it under a filter.
(function () {
  var gallery = document.querySelector('.gallery');
  if (!gallery) return;
  var items = [].slice.call(gallery.querySelectorAll('.wp-block-image'));
  var fbtns = document.querySelectorAll('.filters button');
  fbtns.forEach(function (b) {
    b.addEventListener('click', function () {
      fbtns.forEach(function (x) { x.setAttribute('aria-pressed', x === b); });
      var f = b.dataset.filter;
      items.forEach(function (it) { it.hidden = !(f === 'all' || it.classList.contains('cat-' + f)); });
    });
  });

  var lb = document.createElement('dialog');
  lb.className = 'lb'; lb.setAttribute('aria-label', 'Project photo viewer');
  lb.innerHTML = '<div class="lb-top"><span class="lb-count"></span><button type="button" class="lb-btn lb-close" aria-label="Close">&times;</button></div>' +
    '<div class="lb-stage"><button type="button" class="lb-btn lb-prev" aria-label="Previous photo">&#8249;</button><img alt=""><button type="button" class="lb-btn lb-next" aria-label="Next photo">&#8250;</button></div>' +
    '<div class="lb-cap"><strong></strong><span></span></div>';
  document.body.appendChild(lb);
  if (typeof lb.showModal !== 'function') return; // very old browsers: links open the photo
  var img = lb.querySelector('img'), stage = lb.querySelector('.lb-stage'), cur = 0, list = [];
  function info(it) {
    var cap = it.querySelector('figcaption'), strong = cap && cap.querySelector('strong');
    var title = strong ? strong.textContent : (cap ? cap.textContent : '');
    var loc = cap ? cap.textContent.replace(title, '').trim() : '';
    var a = it.querySelector('a'), im = it.querySelector('img');
    return { full: a ? a.href : im.src, alt: im.alt, title: title, loc: loc };
  }
  function show(i) {
    list = items.filter(function (x) { return !x.hidden; });
    cur = (i + list.length) % list.length;
    var d = info(list[cur]);
    img.src = d.full; img.alt = d.alt;
    lb.querySelector('.lb-cap strong').textContent = d.title;
    lb.querySelector('.lb-cap span').textContent = d.loc;
    lb.querySelector('.lb-count').textContent = (cur + 1) + ' / ' + list.length;
  }
  items.forEach(function (it) {
    var a = it.querySelector('a') || it.querySelector('img');
    a.addEventListener('click', function (e) {
      e.preventDefault();
      list = items.filter(function (x) { return !x.hidden; });
      show(list.indexOf(it)); lb.showModal(); document.body.classList.add('lb-lock');
    });
  });
  lb.querySelector('.lb-prev').onclick = function () { show(cur - 1); };
  lb.querySelector('.lb-next').onclick = function () { show(cur + 1); };
  lb.querySelector('.lb-close').onclick = function () { lb.close(); };
  lb.addEventListener('close', function () { document.body.classList.remove('lb-lock'); });
  lb.addEventListener('keydown', function (e) { if (e.key === 'ArrowLeft') show(cur - 1); if (e.key === 'ArrowRight') show(cur + 1); });
  stage.addEventListener('click', function (e) { if (e.target === stage) lb.close(); });
  var sx = null;
  stage.addEventListener('touchstart', function (e) { sx = e.touches[0].clientX; }, { passive: true });
  stage.addEventListener('touchend', function (e) { if (sx === null) return; var dx = e.changedTouches[0].clientX - sx; if (Math.abs(dx) > 45) show(cur + (dx < 0 ? 1 : -1)); sx = null; });
})();
