<section class="section" style="min-height:60vh;display:flex;align-items:center;">
  <div class="container" style="text-align:center;">
    <div class="card--glass reveal is-visible" style="max-width:520px;margin-inline:auto;padding:48px 32px;">
      <h1 style="font-size:2rem;margin-bottom:8px;"><?= \App\Core\Lang::t('common.coming_soon') ?></h1>
      <p style="color:var(--color-text-muted);margin-bottom:28px;"><?= \App\Core\Lang::t('common.coming_soon_body') ?></p>
      <a href="<?= base_url($locale) ?>" class="btn btn--primary"><?= \App\Core\Lang::t('common.back_home') ?></a>
    </div>
  </div>
</section>
