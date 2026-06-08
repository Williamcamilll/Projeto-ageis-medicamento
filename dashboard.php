<?php
require_once __DIR__ . '/inc/functions.php';

require_login();

$user = current_user();
$canManage = user_can_manage_medicamentos($user);
$canManageUsers = user_can_manage_users($user);
$flash = flash_get();
$medicamentos = load_medicamentos();
sync_alertas($medicamentos);
$stats = dashboard_stats($medicamentos);

$vencendo = array_values(array_filter(
    $medicamentos,
    static fn(array $medicamento): bool => is_expiring_soon($medicamento['validade'])
));
$baixoEstoque = array_values(array_filter(
    $medicamentos,
    static fn(array $medicamento): bool => is_low_stock($medicamento)
));

sort_medicamentos($vencendo);
sort_medicamentos($baixoEstoque);

$vencendo = array_slice($vencendo, 0, 5);
$baixoEstoque = array_slice($baixoEstoque, 0, 5);
$movimentacoesRecentes = load_movimentacoes(null, 6);
$consumoResumo = load_consumption_summary(30, 5);
$totalSaidas30 = array_sum(array_map(static fn(array $row): int => (int)$row['total_saida'], $consumoResumo));
$previsaoReposicao = [];
$reposicaoTotalSugerida = 0;

foreach ($medicamentos as $medicamento) {
    $inteligencia = estoque_inteligencia($medicamento);
    $reposicaoTotalSugerida += (int)$inteligencia['sugestao_reposicao'];

    if ((int)$inteligencia['sugestao_reposicao'] > 0 || $inteligencia['dias_ate_faltar'] !== null) {
        $previsaoReposicao[] = [
            'medicamento' => $medicamento,
            'inteligencia' => $inteligencia,
        ];
    }
}

usort($previsaoReposicao, static function (array $left, array $right): int {
    $leftMed = $left['medicamento'];
    $rightMed = $right['medicamento'];
    $leftIntel = $left['inteligencia'];
    $rightIntel = $right['inteligencia'];
    $leftDays = $leftIntel['dias_ate_faltar'] ?? 9999;
    $rightDays = $rightIntel['dias_ate_faltar'] ?? 9999;
    $leftLow = is_low_stock($leftMed) ? 0 : 1;
    $rightLow = is_low_stock($rightMed) ? 0 : 1;

    return [$leftLow, $leftDays, -(int)$leftIntel['sugestao_reposicao']]
        <=> [$rightLow, $rightDays, -(int)$rightIntel['sugestao_reposicao']];
});

$previsaoReposicao = array_slice($previsaoReposicao, 0, 5);

$categoriaResumo = [];
$validadeResumo = [
    'Vencidos' => 0,
    '0-30 dias' => 0,
    '31-60 dias' => 0,
    '61-90 dias' => 0,
    'Regular' => 0,
];

foreach ($medicamentos as $medicamento) {
    $categoria = $medicamento['categoria'] ?: 'Sem categoria';
    $categoriaResumo[$categoria] = ($categoriaResumo[$categoria] ?? 0) + (int)$medicamento['estoque'];

    $dias = days_until($medicamento['validade']);
    if ($dias === null || $dias > 90) {
        $validadeResumo['Regular']++;
    } elseif ($dias < 0) {
        $validadeResumo['Vencidos']++;
    } elseif ($dias <= 30) {
        $validadeResumo['0-30 dias']++;
    } elseif ($dias <= 60) {
        $validadeResumo['31-60 dias']++;
    } else {
        $validadeResumo['61-90 dias']++;
    }
}

arsort($categoriaResumo);
$categoriaResumo = array_slice($categoriaResumo, 0, 5, true);
$maxCategoria = max(1, ...array_values($categoriaResumo ?: [1]));
$maxValidade = max(1, ...array_values($validadeResumo));
?>
<?php $page_title = 'Painel | ' . APP_NAME; ?>
<?php require __DIR__ . '/inc/head.php'; ?>
<?php $brand_eyebrow = 'Gestao farmaceutica e assistencial'; ?>
<?php require __DIR__ . '/inc/topbar.php'; ?>

<main id="main-content" role="main" class="page-wrap dashboard-page">
    <div class="container">
        <?php if ($flash): ?>
            <div class="alert alert-<?= e($flash['type']) ?>" data-autohide><?= e($flash['message']) ?></div>
        <?php endif; ?>

        <section class="hero-card dashboard-hero">
            <div>
                <span class="hero-pill">Painel principal</span>
                <h1>Visao central da farmacia da unidade</h1>
                <p class="hero-lead">
                    O sistema foi desenvolvido para auxiliar no controle da farmacia da unidade,
                    permitindo acompanhar estoque, validade, reposicao e indicadores importantes
                    em uma unica tela.
                </p>
                <div class="quick-actions">
                    <?php if ($canManage): ?>
                        <a class="btn btn-light" href="medicamento_novo.php"><i class="fa-solid fa-plus" aria-hidden="true"></i> Cadastrar medicamento</a>
                    <?php endif; ?>
                    <a class="btn btn-outline-light" href="medicamentos.php"><i class="fa-solid fa-list" aria-hidden="true"></i> Abrir central</a>
                    <a class="btn btn-outline-light" href="movimentacoes.php"><i class="fa-solid fa-right-left" aria-hidden="true"></i> Entrada/Saida</a>
                    <?php if ($canManageUsers): ?>
                        <a class="btn btn-outline-light" href="usuarios.php"><i class="fa-solid fa-user-gear" aria-hidden="true"></i> Administrar usuarios</a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="dashboard-hero-side">
                <div class="dashboard-command-panel">
                    <span class="section-eyebrow">Situacao atual</span>
                    <strong>Controle operacional ativo</strong>
                    <p>Dados atualizados pelo banco da unidade, com acompanhamento de estoque, validade e reposicao.</p>
                    <div class="dashboard-status-row">
                        <span><i class="fa-solid fa-database" aria-hidden="true"></i> Banco conectado</span>
                        <span><i class="fa-solid fa-shield-halved" aria-hidden="true"></i> Acesso protegido</span>
                    </div>
                </div>

                <div class="hero-summary">
                    <div class="summary-item">
                        <span><i class="fa-solid fa-boxes-stacked" aria-hidden="true"></i> Unidades em estoque</span>
                        <strong><?= e($stats['estoque_total']) ?></strong>
                    </div>
                    <div class="summary-item">
                        <span><i class="fa-solid fa-sack-dollar" aria-hidden="true"></i> Valor estimado</span>
                        <strong><?= e(format_currency_br((float)$stats['valor_estoque'])) ?></strong>
                    </div>
                    <div class="summary-item">
                        <span><i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i> Itens em alerta</span>
                        <strong><?= e($stats['baixo_estoque'] + $stats['vencendo']) ?></strong>
                    </div>
                </div>
            </div>
        </section>

        <section class="dashboard-insight-strip" aria-label="Resumo operacional">
            <article class="insight-card">
                <i class="fa-solid fa-arrow-right-arrow-left" aria-hidden="true"></i>
                <div>
                    <span>Saidas nos ultimos 30 dias</span>
                    <strong><?= e($totalSaidas30) ?> unidades</strong>
                </div>
            </article>
            <article class="insight-card">
                <i class="fa-solid fa-truck-medical" aria-hidden="true"></i>
                <div>
                    <span>Reposicao sugerida</span>
                    <strong><?= e($reposicaoTotalSugerida) ?> unidades</strong>
                </div>
            </article>
            <article class="insight-card">
                <i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i>
                <div>
                    <span>Ultima movimentacao</span>
                    <strong><?= empty($movimentacoesRecentes) ? 'Sem historico' : e(format_datetime_br($movimentacoesRecentes[0]['created_at'])) ?></strong>
                </div>
            </article>
        </section>

        <section class="kpi-grid dashboard-kpis">
            <article class="stat-card kpi-card kpi-card-primary">
                <div class="kpi-icon"><i class="fa-solid fa-capsules" aria-hidden="true"></i></div>
                <span>Medicamentos cadastrados</span>
                <strong><?= e($stats['total']) ?></strong>
                <small>itens registrados na central</small>
            </article>
            <article class="stat-card kpi-card kpi-card-success">
                <div class="kpi-icon"><i class="fa-solid fa-circle-check" aria-hidden="true"></i></div>
                <span>Disponiveis</span>
                <strong><?= e($stats['ativos']) ?></strong>
                <small>cadastros com status ativo</small>
            </article>
            <article class="stat-card kpi-card kpi-card-warning">
                <div class="kpi-icon"><i class="fa-solid fa-arrow-trend-down" aria-hidden="true"></i></div>
                <span>Abaixo do minimo</span>
                <strong><?= e($stats['baixo_estoque']) ?></strong>
                <small>precisam de reposicao</small>
            </article>
            <article class="stat-card kpi-card kpi-card-warning">
                <div class="kpi-icon"><i class="fa-solid fa-calendar-days" aria-hidden="true"></i></div>
                <span>Validade proxima</span>
                <strong><?= e($stats['vencendo']) ?></strong>
                <small>vencem em ate 90 dias</small>
            </article>
            <article class="stat-card kpi-card kpi-card-info">
                <div class="kpi-icon"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i></div>
                <span>Controlados</span>
                <strong><?= e($stats['controlados']) ?></strong>
                <small>com acompanhamento especial</small>
            </article>
        </section>

        <section class="section-grid dashboard-panels">
            <article class="card dashboard-panel panel-warning">
                <div class="card-header">
                    <div>
                        <span class="section-eyebrow">Reposicao</span>
                        <h2>Itens abaixo do estoque minimo</h2>
                    </div>
                    <a class="btn btn-secondary" href="medicamentos.php?risco=baixo_estoque">Ver no estoque</a>
                </div>

                <?php if (empty($baixoEstoque)): ?>
                    <div class="empty-state">
                        <strong>Nenhum medicamento esta abaixo do estoque minimo.</strong>
                        <p>A central segue sem pendencias de reposicao no momento.</p>
                    </div>
                <?php else: ?>
                    <div class="list-stack">
                        <?php foreach ($baixoEstoque as $medicamento): ?>
                            <a class="list-row" href="medicamento.php?id=<?= e($medicamento['id']) ?>">
                                <div>
                                    <strong><?= e($medicamento['nome']) ?></strong>
                                    <span><?= e($medicamento['categoria']) ?> | <?= e($medicamento['dosagem']) ?></span>
                                </div>
                                <div class="list-row-meta">
                                    <span><?= e($medicamento['estoque']) ?> unidades | minimo <?= e($medicamento['estoque_minimo']) ?></span>
                                    <span class="badge badge-warning">Reposicao</span>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </article>

            <article class="card dashboard-panel panel-info">
                <div class="card-header">
                    <div>
                        <span class="section-eyebrow">Validade</span>
                        <h2>Medicamentos com validade proxima</h2>
                    </div>
                    <a class="btn btn-secondary" href="medicamentos.php?risco=vencendo">Abrir lista</a>
                </div>

                <?php if (empty($vencendo)): ?>
                    <div class="empty-state">
                        <strong>Nenhum medicamento vence nos proximos 90 dias.</strong>
                        <p>O controle de validade da unidade esta regular no momento.</p>
                    </div>
                <?php else: ?>
                    <div class="list-stack">
                        <?php foreach ($vencendo as $medicamento): ?>
                            <?php $days = days_until($medicamento['validade']); ?>
                            <a class="list-row" href="medicamento.php?id=<?= e($medicamento['id']) ?>">
                                <div>
                                    <strong><?= e($medicamento['nome']) ?></strong>
                                    <span>Validade: <?= e(format_date_br($medicamento['validade'])) ?></span>
                                </div>
                                <div class="list-row-meta">
                                    <span><?= $days !== null ? e($days . ' dias') : '--' ?></span>
                                    <span class="badge badge-warning">Validade</span>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </article>
        </section>

        <section class="dashboard-ops-grid">
            <article class="card dashboard-panel panel-forecast">
                <div class="card-header">
                    <div>
                        <span class="section-eyebrow">Inteligencia de estoque</span>
                        <h2>Previsao de falta e reposicao</h2>
                    </div>
                    <a class="btn btn-secondary" href="medicamentos.php">Abrir estoque</a>
                </div>

                <?php if (empty($previsaoReposicao)): ?>
                    <div class="empty-state">
                        <strong>Nenhuma sugestao de reposicao no momento.</strong>
                        <p>As previsoes serao atualizadas conforme novas saidas forem registradas.</p>
                    </div>
                <?php else: ?>
                    <div class="forecast-list">
                        <?php foreach ($previsaoReposicao as $row): ?>
                            <?php
                                $medicamento = $row['medicamento'];
                                $inteligencia = $row['inteligencia'];
                                $dias = $inteligencia['dias_ate_faltar'];
                            ?>
                            <a class="forecast-row" href="medicamento.php?id=<?= e($medicamento['id']) ?>">
                                <div>
                                    <strong><?= e($medicamento['nome']) ?></strong>
                                    <span>
                                        <?= $dias === null ? 'Sem consumo suficiente' : e('Falta prevista em ' . $dias . ' dias') ?>
                                    </span>
                                </div>
                                <div class="forecast-row__meta">
                                    <span><?= e($inteligencia['sugestao_reposicao']) ?> un.</span>
                                    <small>repor</small>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </article>

            <article class="card dashboard-panel panel-movement">
                <div class="card-header">
                    <div>
                        <span class="section-eyebrow">Movimentacao</span>
                        <h2>Ultimas entradas e saidas</h2>
                    </div>
                    <a class="btn btn-secondary" href="movimentacoes.php">Ver historico</a>
                </div>

                <?php if (empty($movimentacoesRecentes)): ?>
                    <div class="empty-state">
                        <strong>Nenhuma movimentacao registrada.</strong>
                        <p>Registre entradas e saidas para alimentar o historico do painel.</p>
                    </div>
                <?php else: ?>
                    <div class="movement-list">
                        <?php foreach ($movimentacoesRecentes as $movimentacao): ?>
                            <a class="movement-row" href="medicamento.php?id=<?= e($movimentacao['medicamento_id']) ?>">
                                <span class="movement-row__type <?= $movimentacao['tipo'] === 'SAIDA' ? 'is-out' : 'is-in' ?>">
                                    <i class="fa-solid <?= $movimentacao['tipo'] === 'SAIDA' ? 'fa-arrow-up-right-from-square' : 'fa-arrow-down' ?>" aria-hidden="true"></i>
                                </span>
                                <div>
                                    <strong><?= e($movimentacao['medicamento']) ?></strong>
                                    <span><?= e(format_datetime_br($movimentacao['created_at'])) ?> | <?= e($movimentacao['usuario']) ?></span>
                                </div>
                                <small><?= e($movimentacao['tipo']) ?> <?= e(abs((int)$movimentacao['quantidade'])) ?></small>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </article>
        </section>

        <section class="dashboard-chart-grid">
            <article class="card dashboard-chart-card">
                <div class="card-header">
                    <div>
                        <span class="section-eyebrow">Distribuicao</span>
                        <h2>Estoque por categoria</h2>
                    </div>
                    <a class="btn btn-secondary btn-small" href="medicamentos.php">Ver itens</a>
                </div>

                <div class="bar-list">
                    <?php foreach ($categoriaResumo as $categoria => $total): ?>
                        <?php $percent = max(6, min(100, ((int)$total / $maxCategoria) * 100)); ?>
                        <div class="bar-row">
                            <div class="bar-row__label">
                                <strong><?= e($categoria) ?></strong>
                                <span><?= e($total) ?> un.</span>
                            </div>
                            <div class="bar-track"><span style="width: <?= e(number_format($percent, 2, '.', '')) ?>%"></span></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </article>

            <article class="card dashboard-chart-card">
                <div class="card-header">
                    <div>
                        <span class="section-eyebrow">Consumo</span>
                        <h2>Saidas por medicamento</h2>
                    </div>
                    <a class="btn btn-secondary btn-small" href="movimentacoes.php">Detalhar</a>
                </div>

                <?php if (empty($consumoResumo)): ?>
                    <div class="empty-state">
                        <strong>Sem saidas nos ultimos 30 dias.</strong>
                        <p>As barras aparecerao quando houver consumo registrado.</p>
                    </div>
                <?php else: ?>
                    <?php $maxConsumo = max(1, ...array_map(static fn(array $row): int => (int)$row['total_saida'], $consumoResumo)); ?>
                    <div class="bar-list">
                        <?php foreach ($consumoResumo as $row): ?>
                            <?php $percent = max(6, min(100, ((int)$row['total_saida'] / $maxConsumo) * 100)); ?>
                            <div class="bar-row bar-row-consumption">
                                <div class="bar-row__label">
                                    <strong><?= e($row['nome']) ?></strong>
                                    <span><?= e($row['total_saida']) ?> un.</span>
                                </div>
                                <div class="bar-track"><span style="width: <?= e(number_format($percent, 2, '.', '')) ?>%"></span></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </article>

            <article class="card dashboard-chart-card dashboard-chart-wide">
                <div class="card-header">
                    <div>
                        <span class="section-eyebrow">Validade</span>
                        <h2>Mapa de vencimentos</h2>
                    </div>
                    <a class="btn btn-secondary btn-small" href="medicamentos.php?risco=vencendo">Acompanhar</a>
                </div>

                <div class="expiry-bars">
                    <?php foreach ($validadeResumo as $label => $total): ?>
                        <?php $height = max(10, min(100, ((int)$total / $maxValidade) * 100)); ?>
                        <div class="expiry-bar">
                            <div class="expiry-bar__column"><span style="height: <?= e(number_format($height, 2, '.', '')) ?>%"></span></div>
                            <strong><?= e($total) ?></strong>
                            <small><?= e($label) ?></small>
                        </div>
                    <?php endforeach; ?>
                </div>
            </article>
        </section>
    </div>
</main>
<?php require __DIR__ . '/inc/footer.php'; ?>
