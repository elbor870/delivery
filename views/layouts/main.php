<!doctype html>
<html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? APP_NAME) ?></title><link rel="stylesheet" href="/assets/css/style.css"></head>
<body><?php View::partial('header'); ?><main class="container">
<?php if (!empty($_SESSION['flash'])): ?><div class="alert"><?= e($_SESSION['flash']); unset($_SESSION['flash']); ?></div><?php endif; ?>
<?= $content ?></main><?php View::partial('footer'); ?></body></html>
