document.addEventListener('DOMContentLoaded', function () {

  var toggle = document.querySelector('.nav-toggle');
  var links = document.querySelector('.nav-links');
  if (toggle && links) {
    toggle.addEventListener('click', function () {
      links.classList.toggle('open');
    });
    document.querySelectorAll('.nav-dropdown > a').forEach(function (a) {
      a.addEventListener('click', function (e) {
        if (window.innerWidth <= 880) {
          e.preventDefault();
          a.parentElement.classList.toggle('open');
        }
      });
    });
  }

  /* ---- Page transition on internal link clicks ---- */
  var overlay = document.getElementById('page-transition');
  if (overlay) {
    document.querySelectorAll('a').forEach(function (a) {
      var href = a.getAttribute('href');
      if (!href || href.startsWith('#') || href.startsWith('http') || a.target === '_blank') return;
      a.addEventListener('click', function (e) {
        e.preventDefault();
        overlay.classList.add('active');
        setTimeout(function () { window.location.href = href; }, 420);
      });
    });
  }

  /* fade content in on load */
  var main = document.querySelector('main');
  if (main) main.classList.add('fade-in-page');
});

/* ---- Toast helper, reusable across pages ---- */
function showToast(message) {
  var existing = document.querySelector('.toast');
  if (existing) existing.remove();
  var toast = document.createElement('div');
  toast.className = 'toast';
  toast.innerHTML = message;
  document.body.appendChild(toast);
  requestAnimationFrame(function () { toast.classList.add('show'); });
  setTimeout(function () {
    toast.classList.remove('show');
    setTimeout(function () { toast.remove(); }, 300);
  }, 2400);
}
/* EverBloom — slideshow.js */
document.addEventListener('DOMContentLoaded', function () {
  var slides = document.querySelectorAll('.hero-slideshow .slide');
  var dots = document.querySelectorAll('.slide-dots button');
  if (!slides.length) return;
  var current = 0;
  var interval = setInterval(nextSlide, 4500);

  function showSlide(idx) {
    slides.forEach(function (s, i) { s.classList.toggle('active', i === idx); });
    dots.forEach(function (d, i) { d.classList.toggle('active', i === idx); });
    current = idx;
  }
  function nextSlide() { showSlide((current + 1) % slides.length); }

  dots.forEach(function (dot, i) {
    dot.addEventListener('click', function () {
      clearInterval(interval);
      showSlide(i);
      interval = setInterval(nextSlide, 4500);
    });
  });
});
/* EverBloom — popup.js : promo pop up tampil setiap halaman utama dibuka */
document.addEventListener('DOMContentLoaded', function () {
  var overlay = document.getElementById('promo-overlay');
  if (!overlay) return;

  setTimeout(function () { overlay.classList.add('show'); }, 900);

  function closePromo() { overlay.classList.remove('show'); }

  overlay.querySelectorAll('.js-promo-dismiss').forEach(function (btn) {
    btn.addEventListener('click', closePromo);
  });

  overlay.addEventListener('click', function (e) {
    if (e.target === overlay) closePromo();
  });

  var copyBtn = overlay.querySelector('.promo-copy');
  if (copyBtn) {
    copyBtn.addEventListener('click', function () {
      var code = overlay.querySelector('.promo-code span').textContent.trim();
      navigator.clipboard && navigator.clipboard.writeText(code);
      copyBtn.textContent = 'Tersalin!';
      setTimeout(function () { copyBtn.textContent = 'Salin Kode'; }, 1800);
    });
  }

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closePromo();
  });
});
/* EverBloom — product.js : kontrol jumlah di halaman detail produk */
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.qty-control').forEach(function (control) {
    var input = control.querySelector('input');
    var min = parseInt(input.min || '1', 10);
    var max = parseInt(input.max || '99', 10);
    control.querySelector('.qty-minus').addEventListener('click', function () {
      var val = Math.max(min, (parseInt(input.value, 10) || min) - 1);
      input.value = val;
    });
    control.querySelector('.qty-plus').addEventListener('click', function () {
      var val = Math.min(max, (parseInt(input.value, 10) || min) + 1);
      input.value = val;
    });
  });
});
