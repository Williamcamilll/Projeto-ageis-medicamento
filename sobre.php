<?php
require_once __DIR__ . '/inc/functions.php';

require_login();

$summary = [
    ['label' => 'Area', 'value' => 'Gestao farmaceutica e assistencial'],
    ['label' => 'Tipo', 'value' => 'Sistema web interno'],
    ['label' => 'Banco', 'value' => 'MySQL saude_plus'],
    ['label' => 'API', 'value' => 'JSON autenticado por sessao PHP'],
];

$features = [
    ['icon' => 'fa-gauge-high', 'title' => 'Painel central', 'text' => 'Indicadores de medicamentos, estoque total, valor estimado, itens vencendo, baixo estoque, controlados, consumo recente e ultimas movimentacoes.'],
    ['icon' => 'fa-capsules', 'title' => 'Central de medicamentos', 'text' => 'Busca, filtros por status, categoria e risco, exportacao CSV, cadastro, edicao, ficha detalhada e acompanhamento por lote.'],
    ['icon' => 'fa-boxes-stacked', 'title' => 'Controle de estoque', 'text' => 'Estoque atual, estoque minimo, entrada, saida, reposicao sugerida e status automatico para itens em falta.'],
    ['icon' => 'fa-calendar-check', 'title' => 'Validade e alertas', 'text' => 'Identificacao de vencidos, validade proxima, baixo estoque, medicamentos controlados e alertas operacionais.'],
    ['icon' => 'fa-right-left', 'title' => 'Movimentacoes', 'text' => 'Historico de entradas e saidas com usuario, motivo, observacao, quantidade e atualizacao automatica do estoque.'],
    ['icon' => 'fa-brain', 'title' => 'Inteligencia de reposicao', 'text' => 'Previsao de falta baseada no consumo, sugestao de reposicao, ranking de risco e recomendacoes para a equipe.'],
    ['icon' => 'fa-user-shield', 'title' => 'Usuarios e permissoes', 'text' => 'Perfis de Gestor, Farmaceutico e Atendente, com administracao de usuarios restrita ao gestor.'],
    ['icon' => 'fa-code', 'title' => 'API interna', 'text' => 'Endpoints JSON para painel, medicamentos, movimentacoes, alertas, inteligencia, usuarios, login e consulta auxiliar ANVISA local.'],
];

$workflow = [
    ['step' => '1', 'title' => 'Entrar no sistema', 'text' => 'O usuario acessa pelo login, recebe uma sessao PHP protegida e navega conforme o perfil permitido.'],
    ['step' => '2', 'title' => 'Cadastrar e revisar medicamentos', 'text' => 'A equipe registra dados de categoria, principio ativo, lote, validade, estoque, preco, localizacao e informacoes assistenciais.'],
    ['step' => '3', 'title' => 'Registrar entradas e saidas', 'text' => 'Cada movimentacao atualiza o estoque e alimenta o historico usado pelos indicadores e previsoes.'],
    ['step' => '4', 'title' => 'Acompanhar riscos', 'text' => 'O painel e a API mostram alertas, validade, baixo estoque, consumo e sugestoes de reposicao.'],
];

$modules = [
    ['title' => 'Login e sessao', 'items' => ['Autenticacao web', 'Logout', 'Sessao PHP', 'Protecao de rotas']],
    ['title' => 'Painel', 'items' => ['KPIs do estoque', 'Baixo estoque', 'Validade proxima', 'Consumo dos ultimos 30 dias', 'Mapa de vencimentos']],
    ['title' => 'Medicamentos', 'items' => ['Listagem filtravel', 'Cadastro', 'Edicao', 'Ficha individual', 'Exclusao ou inativacao', 'Exportacao CSV']],
    ['title' => 'Movimentacoes', 'items' => ['Entrada de estoque', 'Saida de estoque', 'Historico', 'Motivo e observacao', 'Atualizacao automatica']],
    ['title' => 'Administracao', 'items' => ['Lista de usuarios', 'Criacao de usuarios', 'Edicao de perfil', 'Desativacao', 'Perfis de acesso']],
    ['title' => 'Consulta ANVISA local', 'items' => ['Busca por registro', 'Uso do banco local primeiro', 'Catalogo de demonstracao como apoio', 'Preenchimento auxiliar']],
];

$apiGroups = [
    [
        'title' => 'Base e saude',
        'endpoints' => [
            'GET /api/index.php',
            'GET /api/catalog.php',
            'GET /api/health.php',
            'POST /api/login.php',
        ],
    ],
    [
        'title' => 'Painel e inteligencia',
        'endpoints' => [
            'GET /api/dashboard.php',
            'GET /api/inteligencia.php',
            'GET /api/alertas.php',
            'GET /api/sugestoes.php',
        ],
    ],
    [
        'title' => 'Medicamentos',
        'endpoints' => [
            'GET /api/medicamentos.php',
            'POST /api/medicamentos.php',
            'GET /api/medicamento.php?id=1',
            'PUT /api/medicamento.php?id=1',
            'DELETE /api/medicamento.php?id=1',
            'GET /api/anvisa.php?registro=123456789001',
        ],
    ],
    [
        'title' => 'Operacao',
        'endpoints' => [
            'GET /api/movimentacoes.php',
            'POST /api/movimentacoes.php',
            'GET /api/usuarios.php',
        ],
    ],
];

$databaseTables = [
    'usuarios' => 'contas, perfis, senhas criptografadas e status de acesso',
    'categorias' => 'agrupamento dos medicamentos',
    'fornecedores' => 'origem e fornecedores vinculados aos itens',
    'medicamentos' => 'cadastro principal, lote, validade, estoque, preco e situacao',
    'movimentacoes_estoque' => 'registro de entradas e saidas',
    'alertas' => 'alertas operacionais de estoque, validade e controle',
];

$profiles = [
    ['name' => 'Gestor', 'text' => 'Acesso administrativo para usuarios, medicamentos, movimentacoes e consultas.'],
    ['name' => 'Farmaceutico', 'text' => 'Perfil operacional para rotina farmaceutica, acompanhamento e gestao de medicamentos.'],
    ['name' => 'Atendente', 'text' => 'Consulta e apoio a rotina, com restricoes para alteracoes administrativas.'],
];

$techStack = [
    ['label' => 'Backend', 'value' => 'PHP procedural com PDO'],
    ['label' => 'Banco de dados', 'value' => 'MySQL/MariaDB no XAMPP'],
    ['label' => 'Interface', 'value' => 'HTML, CSS e JavaScript'],
    ['label' => 'Icones', 'value' => 'Font Awesome'],
    ['label' => 'API', 'value' => 'JSON com sessao PHP'],
    ['label' => 'Documentacao', 'value' => 'README, docs/API.md, docs/ESTRUTURA.md e mapa de arquivos'],
];

$fileMap = [
    'assets/' => 'CSS, JavaScript e favicon',
    'api/' => 'endpoints JSON e portal visual da API',
    'database/' => 'dump SQL final do banco saude_plus',
    'docs/' => 'documentacao tecnica e mapa de arquivos',
    'inc/' => 'configuracoes, conexao, helpers, layout e regras de negocio',
    '*.php' => 'telas principais do sistema web',
];

$securityItems = [
    'Rotas internas exigem login ativo.',
    'Senhas sao armazenadas com hash.',
    'Formularios usam protecao CSRF.',
    'A API reutiliza a sessao PHP do sistema web.',
    'Usuarios retornados pela API nunca expoem senhas.',
    'Erros de banco retornam mensagem controlada na API.',
];

$currentLimits = [
    'A consulta ANVISA usa banco e catalogo local de demonstracao, nao uma integracao externa em tempo real.',
    'O sistema foi pensado para uso interno em ambiente XAMPP/local.',
    'Relatorios avancados, backup pela interface e notificacoes automaticas ainda sao evolucoes futuras.',
];

$timeline = [
    ['label' => 'Base funcional', 'text' => 'Login, sessoes, banco MySQL, usuarios, medicamentos e layout comum.'],
    ['label' => 'Estoque operacional', 'text' => 'Cadastro completo, filtros, ficha de medicamento, movimentacoes, baixo estoque e validade.'],
    ['label' => 'Inteligencia e API', 'text' => 'Indicadores, alertas, ranking de risco, previsao de falta, sugestoes e endpoints JSON.'],
    ['label' => 'Polimento visual', 'text' => 'Dashboard, topo, tabelas responsivas, pagina Sobre e experiencia mobile.'],
];
?>
<?php $page_title = 'Sobre o sistema | ' . APP_NAME; ?>
<?php require __DIR__ . '/inc/head.php'; ?>
<?php $brand_eyebrow = 'Sobre o projeto'; ?>
<?php require __DIR__ . '/inc/topbar.php'; ?>

<main id="main-content" role="main" class="page-wrap about-page">
    <div class="container">
        <section class="about-hero">
            <div class="about-hero__content">
                <span class="hero-pill">Documentacao do projeto</span>
                <h1>Saude+ Farmacia</h1>
                <p>
                    Sistema web para controle de medicamentos, estoque, validade, movimentacoes,
                    indicadores e API interna de uma unidade de saude. A proposta e organizar a
                    rotina farmaceutica e assistencial em uma base simples, clara e pronta para evoluir.
                </p>
                <div class="about-hero__actions">
                    <a class="btn btn-light" href="dashboard.php"><i class="fa-solid fa-gauge-high" aria-hidden="true"></i> Abrir painel</a>
                    <a class="btn btn-outline-light" href="medicamentos.php"><i class="fa-solid fa-capsules" aria-hidden="true"></i> Ver estoque</a>
                    <a class="btn btn-outline-light" href="api/index.php"><i class="fa-solid fa-code" aria-hidden="true"></i> Portal da API</a>
                </div>
            </div>

            <div class="about-hero__panel" aria-label="Resumo do sistema">
                <?php foreach ($summary as $item): ?>
                    <div>
                        <span><?= e($item['label']) ?></span>
                        <strong><?= e($item['value']) ?></strong>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="about-section about-section-intro">
            <div class="about-section__header">
                <span class="section-eyebrow">Visao geral</span>
                <h2>Uma base completa para acompanhar a farmacia da unidade.</h2>
                <p>
                    O sistema centraliza cadastro de medicamentos, controle de estoque, alertas,
                    validade, previsao de reposicao, administracao de usuarios e uma API interna
                    conectada ao mesmo banco MySQL.
                </p>
            </div>

            <div class="about-feature-grid">
                <?php foreach ($features as $card): ?>
                    <article class="about-feature-card">
                        <i class="fa-solid <?= e($card['icon']) ?>" aria-hidden="true"></i>
                        <h3><?= e($card['title']) ?></h3>
                        <p><?= e($card['text']) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="about-section">
            <div class="about-section__header">
                <span class="section-eyebrow">Fluxo de uso</span>
                <h2>Da entrada no sistema ao acompanhamento dos riscos.</h2>
            </div>

            <div class="about-workflow">
                <?php foreach ($workflow as $item): ?>
                    <article class="about-workflow__item">
                        <span><?= e($item['step']) ?></span>
                        <div>
                            <h3><?= e($item['title']) ?></h3>
                            <p><?= e($item['text']) ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="about-section">
            <div class="about-section__header">
                <span class="section-eyebrow">Modulos</span>
                <h2>Principais partes do sistema.</h2>
            </div>

            <div class="about-module-grid">
                <?php foreach ($modules as $module): ?>
                    <article class="about-module-card">
                        <h3><?= e($module['title']) ?></h3>
                        <ul>
                            <?php foreach ($module['items'] as $item): ?>
                                <li><?= e($item) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="about-split">
            <article class="card about-card about-card-accent">
                <span class="section-eyebrow">Banco de dados</span>
                <h2>Base MySQL estruturada para a rotina.</h2>
                <p>
                    O banco principal se chama <code>saude_plus</code>. Ele guarda usuarios,
                    categorias, fornecedores, medicamentos, movimentacoes de estoque e alertas.
                </p>
                <div class="about-data-list">
                    <?php foreach ($databaseTables as $table => $description): ?>
                        <div>
                            <strong><?= e($table) ?></strong>
                            <span><?= e($description) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </article>

            <article class="card about-card">
                <span class="section-eyebrow">Acesso</span>
                <h2>Perfis e seguranca operacional.</h2>
                <p>
                    O sistema protege as telas por login, separa permissoes por perfil e evita
                    expor dados sensiveis nas respostas da API.
                </p>
                <div class="about-profile-list">
                    <?php foreach ($profiles as $profile): ?>
                        <div>
                            <strong><?= e($profile['name']) ?></strong>
                            <span><?= e($profile['text']) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </article>
        </section>

        <section class="about-section about-api-section">
            <div class="about-section__header">
                <span class="section-eyebrow">API interna</span>
                <h2>Endpoints JSON usando o mesmo banco e a mesma sessao.</h2>
                <p>
                    A API fica na pasta <code>api/</code>, retorna JSON com metadados de versao,
                    horario e request_id, e exige login para os endpoints protegidos.
                </p>
            </div>

            <div class="about-api-grid">
                <?php foreach ($apiGroups as $group): ?>
                    <article class="about-api-card">
                        <h3><?= e($group['title']) ?></h3>
                        <ul>
                            <?php foreach ($group['endpoints'] as $endpoint): ?>
                                <li><code><?= e($endpoint) ?></code></li>
                            <?php endforeach; ?>
                        </ul>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="about-split">
            <article class="card about-card">
                <span class="section-eyebrow">Tecnologias</span>
                <h2>Stack simples e direto.</h2>
                <div class="about-tech-grid">
                    <?php foreach ($techStack as $tech): ?>
                        <div>
                            <span><?= e($tech['label']) ?></span>
                            <strong><?= e($tech['value']) ?></strong>
                        </div>
                    <?php endforeach; ?>
                </div>
            </article>

            <article class="card about-card">
                <span class="section-eyebrow">Arquivos</span>
                <h2>Organizacao do projeto.</h2>
                <div class="about-data-list">
                    <?php foreach ($fileMap as $path => $description): ?>
                        <div>
                            <strong><?= e($path) ?></strong>
                            <span><?= e($description) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </article>
        </section>

        <section class="about-split about-balanced-split">
            <article class="card about-card">
                <span class="section-eyebrow">Seguranca</span>
                <h2>Cuidados ja implementados.</h2>
                <ul class="about-check-list">
                    <?php foreach ($securityItems as $item): ?>
                        <li><?= e($item) ?></li>
                    <?php endforeach; ?>
                </ul>
            </article>

            <article class="card about-card">
                <span class="section-eyebrow">Estado atual</span>
                <h2>Limites conhecidos e evolucao.</h2>
                <ul class="about-check-list about-check-list-warning">
                    <?php foreach ($currentLimits as $item): ?>
                        <li><?= e($item) ?></li>
                    <?php endforeach; ?>
                </ul>
            </article>
        </section>

        <section class="about-split">
            <article class="card about-card">
                <span class="section-eyebrow">Identidade visual</span>
                <h2>Interface para ambiente de saude.</h2>
                <p>
                    A paleta usa azul escuro, azul medio, verde turquesa, branco e cinza claro
                    para transmitir organizacao, confianca e cuidado.
                </p>
                <div class="palette-row" aria-label="Paleta de cores">
                    <span style="--swatch:#0F2A44"></span>
                    <span style="--swatch:#1F5F8B"></span>
                    <span style="--swatch:#2FAE8F"></span>
                    <span style="--swatch:#F2F4F7"></span>
                    <span style="--swatch:#6B7280"></span>
                </div>
            </article>

            <article class="card about-card about-card-links">
                <span class="section-eyebrow">Documentacao</span>
                <h2>Materiais tecnicos do projeto.</h2>
                <p>
                    A documentacao local descreve estrutura, endpoints, arquivos, banco e
                    organizacao geral do sistema.
                </p>
                <div class="about-doc-actions">
                    <a class="btn btn-secondary" href="docs/ESTRUTURA.md"><i class="fa-solid fa-diagram-project" aria-hidden="true"></i> Estrutura</a>
                    <a class="btn btn-secondary" href="docs/API.md"><i class="fa-solid fa-code" aria-hidden="true"></i> API</a>
                    <a class="btn btn-secondary" href="docs/MAPA_ARQUIVOS.md"><i class="fa-solid fa-folder-tree" aria-hidden="true"></i> Mapa</a>
                </div>
            </article>
        </section>

        <section class="card about-timeline-card">
            <div class="card-header">
                <div>
                    <span class="section-eyebrow">Entrega</span>
                    <h2>Resumo da evolucao do sistema</h2>
                </div>
            </div>

            <div class="about-timeline">
                <?php foreach ($timeline as $item): ?>
                    <div class="about-timeline__item">
                        <span></span>
                        <div>
                            <strong><?= e($item['label']) ?></strong>
                            <p><?= e($item['text']) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
</main>
<?php require __DIR__ . '/inc/footer.php'; ?>
