<?php
$user = current_user();
$eyebrow = 'Gestao farmaceutica e assistencial';
$canManageUsers = user_can_manage_users($user);
$currentPage = basename((string)parse_url($_SERVER['SCRIPT_NAME'] ?? '', PHP_URL_PATH));
$navItems = [];

if ($canManageUsers) {
    $navItems[] = [
        'href' => 'usuarios.php',
        'label' => 'Usuarios',
        'icon' => 'fa-users',
        'pages' => ['usuarios.php', 'usuario_novo.php', 'usuario_editar.php'],
    ];
}

$navItems = array_merge($navItems, [
    [
        'href' => 'dashboard.php',
        'label' => 'Painel',
        'icon' => 'fa-chart-line',
        'pages' => ['dashboard.php', 'index.php'],
    ],
    [
        'href' => 'medicamentos.php',
        'label' => 'Estoque',
        'icon' => 'fa-boxes-stacked',
        'pages' => ['medicamentos.php', 'medicamento.php', 'medicamento_novo.php', 'medicamento_editar.php'],
    ],
    [
        'href' => 'movimentacoes.php',
        'label' => 'Entrada/Saida',
        'icon' => 'fa-right-left',
        'pages' => ['movimentacoes.php'],
    ],
]);

$isActiveTopbarItem = static fn(array $item): bool => in_array($currentPage, $item['pages'], true);
?>
<body class="app-page">
<a class="skip-link" href="#main-content">Pular para o conteudo</a>
<header class="topbar" role="banner">
    <div class="container">
        <div class="brand">
            <div class="brand-mark"><i class="fa-solid fa-pills" aria-hidden="true"></i></div>
            <div>
                <span class="brand-eyebrow"><?= e($eyebrow) ?></span>
                <strong><?= APP_NAME ?></strong>
            </div>
        </div>

        <button class="topbar-toggle" aria-controls="topbar-nav" aria-expanded="false" aria-label="Abrir menu">
            <i class="fa-solid fa-bars" aria-hidden="true"></i>
        </button>

        <nav id="topbar-nav" class="topbar-nav" role="navigation" aria-label="Menu principal">
            <ul>
                <?php foreach ($navItems as $item): ?>
                    <?php $isActive = $isActiveTopbarItem($item); ?>
                    <li>
                        <a class="btn btn-ghost topbar-link<?= $isActive ? ' is-active' : '' ?>" href="<?= e($item['href']) ?>"<?= $isActive ? ' aria-current="page"' : '' ?>>
                            <i class="fa-solid <?= e($item['icon']) ?>" aria-hidden="true"></i>
                            <span><?= e($item['label']) ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
                <?php if ($user): ?>
                    <li>
                        <a class="btn btn-ghost topbar-link topbar-link-exit" href="logout.php">
                            <i class="fa-solid fa-arrow-right-from-bracket" aria-hidden="true"></i>
                            <span>Sair</span>
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>

        <div class="user-strip">
            <?php if ($user): ?>
                <span class="user-chip" title="<?= e($user['name']) ?> - <?= e($user['role'] ?? 'Usuario') ?>">
                    <i class="fa-solid fa-user-shield" aria-hidden="true"></i>
                    <span class="user-chip__name"><?= e($user['name']) ?></span>
                    <span class="user-chip__role"><?= e($user['role'] ?? 'Usuario') ?></span>
                </span>
            <?php endif; ?>

            <?php foreach ($navItems as $item): ?>
                <?php $isActive = $isActiveTopbarItem($item); ?>
                <a class="btn btn-ghost topbar-link<?= $isActive ? ' is-active' : '' ?>" href="<?= e($item['href']) ?>"<?= $isActive ? ' aria-current="page"' : '' ?>>
                    <i class="fa-solid <?= e($item['icon']) ?>" aria-hidden="true"></i>
                    <span><?= e($item['label']) ?></span>
                </a>
            <?php endforeach; ?>
            <?php if ($user): ?>
                <a class="btn btn-ghost topbar-link topbar-link-exit" href="logout.php">
                    <i class="fa-solid fa-arrow-right-from-bracket" aria-hidden="true"></i>
                    <span>Sair</span>
                </a>
            <?php endif; ?>
        </div>
    </div>
</header>
