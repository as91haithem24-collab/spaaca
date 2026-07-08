(function () {
  'use strict';

  /* ---- Theme (light/dark/system), persisted in localStorage ---- */
  const THEME_KEY = 'spacca_theme';
  const root = document.documentElement;
  const themeToggle = document.getElementById('themeToggle');

  function applyTheme(theme) {
    if (theme === 'dark') root.setAttribute('data-theme', 'dark');
    else root.removeAttribute('data-theme');
  }

  const savedTheme = localStorage.getItem(THEME_KEY);
  const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
  applyTheme(savedTheme || (systemPrefersDark ? 'dark' : 'light'));

  themeToggle?.addEventListener('click', function () {
    const isDark = root.getAttribute('data-theme') === 'dark';
    const next = isDark ? 'light' : 'dark';
    applyTheme(next);
    localStorage.setItem(THEME_KEY, next);
  });

  /* ---- Scroll reveal ---- */
  const revealEls = document.querySelectorAll('.reveal');
  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-visible');
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.15 });
  revealEls.forEach((el) => observer.observe(el));

  /* ---- Back to top ---- */
  const backToTop = document.getElementById('backToTop');
  window.addEventListener('scroll', function () {
    backToTop?.classList.toggle('visible', window.scrollY > 400);
  });
  backToTop?.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

  /* ---- Mobile menu toggle ---- */
  const mobileMenuBtn = document.getElementById('mobileMenuBtn');
  const navLinks = document.querySelector('.navbar__links');
  mobileMenuBtn?.addEventListener('click', function () {
    navLinks?.classList.toggle('is-open');
  });

  /* ---- Cart badge (reads from localStorage cart set by Phase 2 cart logic) ---- */
  function refreshCartCount() {
    const cart = JSON.parse(localStorage.getItem('spacca_cart') || '[]');
    const count = cart.reduce((sum, item) => sum + (item.quantity || 1), 0);
    const el = document.getElementById('cartCount');
    if (el) el.textContent = count;
  }
  refreshCartCount();

  /* ---- Add to cart: fly animation (real persistence + backend sync is Phase 2, CartService/API) ---- */
  document.querySelectorAll('[data-add-to-cart]').forEach((btn) => {
    btn.addEventListener('click', function () {
      const productId = this.dataset.addToCart;
      const card = this.closest('.product-card');
      const img = card?.querySelector('img');
      const cartBtn = document.getElementById('cartBtn');

      if (img && cartBtn) {
        const flyImg = img.cloneNode(true);
        const imgRect = img.getBoundingClientRect();
        const cartRect = cartBtn.getBoundingClientRect();
        Object.assign(flyImg.style, {
          position: 'fixed', top: imgRect.top + 'px', left: imgRect.left + 'px',
          width: imgRect.width + 'px', height: imgRect.height + 'px',
          borderRadius: '50%', zIndex: 999, transition: 'all 700ms cubic-bezier(.4,0,.2,1)',
          pointerEvents: 'none',
        });
        document.body.appendChild(flyImg);
        requestAnimationFrame(() => {
          Object.assign(flyImg.style, {
            top: cartRect.top + 'px', left: cartRect.left + 'px',
            width: '20px', height: '20px', opacity: '0.3',
          });
        });
        setTimeout(() => flyImg.remove(), 700);
      }

      console.log('Add to cart requested for product', productId);
    });
  });
})();
