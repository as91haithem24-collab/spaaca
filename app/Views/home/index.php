
<section class="hero">
  <div class="hero__bg"></div>
  <div class="container hero__content reveal">
    <h1 class="hero__title">
      <?= $locale === 'ar' ? 'مذاق أصيل، تجربة استثنائية' : 'Authentic Taste, Exceptional Experience' ?>
    </h1>
    <p class="hero__subtitle">
      <?= $locale === 'ar'
            ? 'باستا، بيتزا، كريب وحلويات محضرة بشغف كل يوم'
            : 'Pasta, pizza, crepes and desserts crafted with passion every day' ?>
    </p>
    <div class="hero__actions">
      <a href="<?= base_url($locale . '/menu') ?>" class="btn btn--primary"><?= \App\Core\Lang::t('common.menu') ?></a>
      <a href="#reservation" class="btn btn--glass"><?= $locale === 'ar' ? 'احجز طاولة' : 'Reserve a Table' ?></a>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <h2 class="section__title reveal"><?= $locale === 'ar' ? 'تصفح الأقسام' : 'Browse Categories' ?></h2>
    <div class="grid grid--categories">
      <?php if (empty($categories)): ?>
        <p class="empty-state"><?= $locale === 'ar' ? 'لا توجد أقسام بعد — أضفها من لوحة التحكم' : 'No categories yet — add them from the admin dashboard' ?></p>
      <?php endif; ?>
      <?php foreach ($categories as $cat): ?>
        <a href="<?= base_url($locale . '/menu') ?>?category=<?= (int) $cat['id'] ?>" class="card card--glass reveal">
          <img src="<?= e($cat['image'] ?? asset('assets/img/placeholder-category.jpg')) ?>" alt="<?= e($cat['name']) ?>" loading="lazy">
          <h3><?= e($cat['name']) ?></h3>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section--alt">
  <div class="container">
    <h2 class="section__title reveal"><?= $locale === 'ar' ? 'الأطباق المميزة' : 'Featured Dishes' ?></h2>
    <div class="grid grid--products">
      <?php if (empty($featured)): ?>
        <p class="empty-state"><?= $locale === 'ar' ? 'لا توجد أطباق مميزة بعد' : 'No featured dishes yet' ?></p>
      <?php endif; ?>
      <?php foreach ($featured as $p): ?>
        <div class="product-card card--glass reveal" data-product-id="<?= (int) $p['id'] ?>">
          <div class="product-card__image">
            <img src="<?= e($p['main_image'] ?? asset('assets/img/placeholder-product.jpg')) ?>" alt="<?= e($p['name']) ?>" loading="lazy">
            <?php if (!empty($p['is_new'])): ?><span class="badge badge--new"><?= $locale === 'ar' ? 'جديد' : 'New' ?></span><?php endif; ?>
          </div>
          <div class="product-card__body">
            <h3><?= e($p['name']) ?></h3>
            <div class="product-card__price">
              <?php if (!empty($p['old_price'])): ?><span class="price--old"><?= number_format((float) $p['old_price'], 2) ?></span><?php endif; ?>
              <span class="price--current"><?= number_format((float) $p['price'], 2) ?> <?= \App\Core\Lang::t('common.currency') ?></span>
            </div>
            <button class="btn btn--add-cart" data-add-to-cart="<?= (int) $p['id'] ?>">
              <?= \App\Core\Lang::t('common.add_to_cart') ?>
            </button>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
