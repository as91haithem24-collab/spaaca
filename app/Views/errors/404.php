<?php
$locale = \App\Core\Lang::current();
$dir = \App\Core\Lang::dir();
?>
<!DOCTYPE html>
<html lang="<?= $locale ?>" dir="<?= $dir ?>">
<head>
  <meta charset="UTF-8">
  <title>404</title>
  <link rel="stylesheet" href="<?= asset('assets/css/app.css') ?>">
</head>
<body style="display:flex;align-items:center;justify-content:center;min-height:100vh;text-align:center;">
  <div>
    <h1 style="font-size:5rem;color:var(--color-primary);margin-bottom:0;">404</h1>
    <p><?= \App\Core\Lang::t('common.page_not_found') ?></p>
    <a href="<?= base_url($locale) ?>" class="btn btn--primary"><?= \App\Core\Lang::t('common.back_home') ?></a>
  </div>
</body>
</html>
