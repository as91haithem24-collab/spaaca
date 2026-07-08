<header class="navbar" id="navbar">
  <div class="container navbar__inner">
    <a href="<?= base_url($locale) ?>" class="navbar__logo"><?= \App\Core\Lang::t('common.site_name') ?></a>

    <nav class="navbar__links">
      <a href="<?= base_url($locale) ?>"><?= \App\Core\Lang::t('common.home') ?></a>
      <a href="<?= base_url($locale . '/menu') ?>"><?= \App\Core\Lang::t('common.menu') ?></a>
      <a href="<?= base_url($locale . '/about') ?>"><?= \App\Core\Lang::t('common.about') ?></a>
      <a href="<?= base_url($locale . '/offers') ?>"><?= \App\Core\Lang::t('common.offers') ?></a>
      <a href="<?= base_url($locale . '/gallery') ?>"><?= \App\Core\Lang::t('common.gallery') ?></a>
      <a href="<?= base_url($locale . '/contact') ?>"><?= \App\Core\Lang::t('common.contact') ?></a>
    </nav>

    <div class="navbar__actions">
      <a class="lang-switch" href="<?= base_url($locale === 'ar' ? 'en' : 'ar') ?>"><?= $locale === 'ar' ? 'EN' : 'AR' ?></a>
      <button class="theme-toggle" id="themeToggle" aria-label="Toggle dark mode">🌙</button>
      <a href="<?= base_url($locale . '/cart') ?>" class="cart-btn" id="cartBtn">
        🛒 <span class="cart-count" id="cartCount">0</span>
      </a>
      <button class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Menu">☰</button>
    </div>
  </div>
</header>
