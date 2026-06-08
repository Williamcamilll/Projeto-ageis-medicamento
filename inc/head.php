<?php
// head include — espera a variável $page_title definida pela página chamadora
/** @var string|null $page_title */
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title ?? APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= asset_path('style.css') ?>">
    <link rel="icon" href="<?= asset_path('favicon.svg') ?>">
    <meta name="theme-color" content="#0e5ea8">
    <script src="<?= asset_path('app.js') ?>" defer></script>
</head>
<?php
// body tag deve ser aberto pela página (ou pelo include de topbar)
?>
