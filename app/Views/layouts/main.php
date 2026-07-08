<!DOCTYPE html>
<html lang="<?= $locale ?>" dir="<?= $dir ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?= \App\Core\Lang::t('common.site_name') ?></title>

<link rel="stylesheet" href="<?= asset('assets/css/app.css') ?>">
</head>

<body>

<?php require __DIR__ . '/../partials/navbar.php'; ?>

<main>
    <?= $content ?>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>

<script src="<?= asset('assets/js/app.js') ?>"></script>

</body>
</html>
