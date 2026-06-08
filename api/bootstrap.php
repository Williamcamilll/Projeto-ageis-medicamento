<?php
require_once __DIR__ . '/../inc/functions.php';

header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');

const API_VERSION = '1.0.0';

function api_request_id(): string
{
    static $requestId = null;

    if ($requestId === null) {
        $requestId = bin2hex(random_bytes(8));
    }

    return $requestId;
}

function api_meta(): array
{
    return [
        'api' => 'saude+ farmacia',
        'version' => API_VERSION,
        'request_id' => api_request_id(),
        'generated_at' => date(DATE_ATOM),
    ];
}

function api_response(array $payload, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');

    $flags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES;

    if (($_GET['pretty'] ?? '1') !== '0') {
        $flags |= JSON_PRETTY_PRINT;
    }

    if (!isset($payload['meta'])) {
        $payload['meta'] = api_meta();
    }

    echo json_encode($payload, $flags);
    exit;
}

function api_error(string $message, int $status = 400, array $extra = []): void
{
    api_response(['ok' => false, 'error' => ['message' => $message, 'status' => $status]] + $extra, $status);
}

set_exception_handler(static function (Throwable $exception): void {
    if ($exception instanceof PDOException) {
        api_error('Falha ao acessar o banco de dados. Verifique se o MySQL do XAMPP esta ativo.', 503);
    }

    api_error('Erro interno da API.', 500);
});

function api_database_status(): array
{
    try {
        $stmt = db()->query('SELECT DATABASE() AS database_name, VERSION() AS version');
        $row = $stmt->fetch();

        return [
            'name' => (string)($row['database_name'] ?? DB_NAME),
            'connected' => true,
            'version' => (string)($row['version'] ?? ''),
        ];
    } catch (Throwable $exception) {
        return [
            'name' => DB_NAME,
            'connected' => false,
            'message' => 'MySQL indisponivel no momento.',
        ];
    }
}

function api_base_url(): string
{
    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    $scheme = $https ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $script = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/api'));
    $script = implode('/', array_map(
        static fn(string $part): string => $part === '' ? '' : rawurlencode(urldecode($part)),
        explode('/', $script)
    ));

    return rtrim($scheme . '://' . $host . $script, '/');
}

function api_app_url(string $path = ''): string
{
    $apiUrl = api_base_url();
    $appUrl = preg_replace('#/api$#', '', $apiUrl) ?: $apiUrl;

    return rtrim($appUrl, '/') . '/' . ltrim($path, '/');
}

function api_wants_html(): bool
{
    if (($_GET['format'] ?? '') === 'json') {
        return false;
    }

    return stripos($_SERVER['HTTP_ACCEPT'] ?? '', 'text/html') !== false;
}

function api_endpoint_catalog(): array
{
    $baseUrl = api_base_url();

    return [
        [
            'method' => 'GET',
            'path' => '/api/index.php',
            'url' => $baseUrl . '/index.php',
            'group' => 'Documentacao',
            'title' => 'Central da API',
            'description' => 'Pagina visual e indice JSON da API.',
            'params' => ['format=json', 'pretty=0'],
        ],
        [
            'method' => 'GET',
            'path' => '/api/catalog.php',
            'url' => $baseUrl . '/catalog.php',
            'group' => 'Documentacao',
            'title' => 'Catalogo tecnico',
            'description' => 'Lista estruturada de endpoints, filtros e exemplos.',
            'params' => ['pretty=0'],
        ],
        [
            'method' => 'GET',
            'path' => '/api/health.php',
            'url' => $baseUrl . '/health.php',
            'group' => 'Operacao',
            'title' => 'Saude da API',
            'description' => 'Verifica sessao, banco conectado e contagem das tabelas.',
            'params' => [],
        ],
        [
            'method' => 'GET',
            'path' => '/api/dashboard.php',
            'url' => $baseUrl . '/dashboard.php',
            'group' => 'Painel',
            'title' => 'Dashboard',
            'description' => 'Indicadores consolidados, alertas, consumo e ultimas movimentacoes.',
            'params' => ['pretty=0'],
        ],
        [
            'method' => 'GET',
            'path' => '/api/inteligencia.php',
            'url' => $baseUrl . '/inteligencia.php',
            'group' => 'Inteligencia',
            'title' => 'Ranking inteligente',
            'description' => 'Score de risco, prioridade, previsao de falta e recomendacoes.',
            'params' => ['limit=10', 'min_score=30'],
        ],
        [
            'method' => 'GET',
            'path' => '/api/alertas.php',
            'url' => $baseUrl . '/alertas.php',
            'group' => 'Inteligencia',
            'title' => 'Alertas',
            'description' => 'Alertas ativos de estoque, validade, vencidos e controlados.',
            'params' => ['tipo=ESTOQUE', 'limit=20'],
        ],
        [
            'method' => 'GET',
            'path' => '/api/sugestoes.php',
            'url' => $baseUrl . '/sugestoes.php',
            'group' => 'Inteligencia',
            'title' => 'Sugestoes de acao',
            'description' => 'Lista pronta de acoes: repor, revisar validade, controlar lote e acompanhar consumo.',
            'params' => ['limit=20', 'prioridade=Alta'],
        ],
        [
            'method' => 'GET',
            'path' => '/api/medicamentos.php',
            'url' => $baseUrl . '/medicamentos.php',
            'group' => 'Medicamentos',
            'title' => 'Medicamentos',
            'description' => 'Lista filtravel e paginada de medicamentos.',
            'params' => ['q=amoxicilina', 'risco=baixo_estoque', 'limit=10', 'offset=0'],
        ],
        [
            'method' => 'POST',
            'path' => '/api/medicamentos.php',
            'url' => $baseUrl . '/medicamentos.php',
            'group' => 'Medicamentos',
            'title' => 'Cadastrar medicamento',
            'description' => 'Cria um medicamento no banco usando JSON.',
            'params' => ['nome', 'principio_ativo', 'estoque', 'estoque_minimo'],
            'body_example' => [
                'nome' => 'Ibuprofeno',
                'categoria' => 'Anti-inflamatorio',
                'principio_ativo' => 'Ibuprofeno',
                'dosagem' => '600 mg',
                'apresentacao' => 'Comprimido',
                'estoque' => 40,
                'estoque_minimo' => 15,
            ],
        ],
        [
            'method' => 'GET',
            'path' => '/api/medicamento.php?id=1',
            'url' => $baseUrl . '/medicamento.php?id=1',
            'group' => 'Medicamentos',
            'title' => 'Detalhe do medicamento',
            'description' => 'Ficha completa, inteligencia e movimentacoes recentes.',
            'params' => ['id=1'],
        ],
        [
            'method' => 'PUT',
            'path' => '/api/medicamento.php?id=1',
            'url' => $baseUrl . '/medicamento.php?id=1',
            'group' => 'Medicamentos',
            'title' => 'Editar medicamento',
            'description' => 'Atualiza dados do medicamento via JSON.',
            'params' => ['id=1'],
            'body_example' => [
                'estoque_minimo' => 25,
                'localizacao' => 'Prateleira A2',
            ],
        ],
        [
            'method' => 'DELETE',
            'path' => '/api/medicamento.php?id=1',
            'url' => $baseUrl . '/medicamento.php?id=1',
            'group' => 'Medicamentos',
            'title' => 'Inativar medicamento',
            'description' => 'Inativa o medicamento por padrao; use hard=1 para excluir definitivamente.',
            'params' => ['id=1', 'hard=1'],
        ],
        [
            'method' => 'GET',
            'path' => '/api/anvisa.php?registro=123456789001',
            'url' => $baseUrl . '/anvisa.php?registro=123456789001',
            'group' => 'Medicamentos',
            'title' => 'Consulta ANVISA local',
            'description' => 'Preenchimento auxiliar por registro ANVISA usando banco e catalogo local.',
            'params' => ['registro=123456789001'],
        ],
        [
            'method' => 'GET',
            'path' => '/api/usuarios.php',
            'url' => $baseUrl . '/usuarios.php',
            'group' => 'Administracao',
            'title' => 'Usuarios',
            'description' => 'Lista usuarios do sistema sem expor senhas. Somente gestor.',
            'params' => ['ativo=1', 'perfil=Gestor'],
        ],
        [
            'method' => 'POST',
            'path' => '/api/login.php',
            'url' => $baseUrl . '/login.php',
            'group' => 'Autenticacao',
            'title' => 'Login por API',
            'description' => 'Autentica usuario e cria sessao para consumo dos endpoints.',
            'params' => ['username', 'password'],
            'body_example' => [
                'username' => 'admin',
                'password' => 'Admin@Saude2026!',
            ],
        ],
        [
            'method' => 'GET',
            'path' => '/api/movimentacoes.php',
            'url' => $baseUrl . '/movimentacoes.php',
            'group' => 'Estoque',
            'title' => 'Historico de movimentacoes',
            'description' => 'Entradas e saidas do estoque com filtros.',
            'params' => ['medicamento_id=1', 'tipo=SAIDA', 'limit=20'],
        ],
        [
            'method' => 'POST',
            'path' => '/api/movimentacoes.php',
            'url' => $baseUrl . '/movimentacoes.php',
            'group' => 'Estoque',
            'title' => 'Registrar movimentacao',
            'description' => 'Registra entrada ou saida e atualiza o estoque automaticamente.',
            'params' => ['medicamento_id', 'tipo', 'quantidade', 'motivo', 'observacao'],
            'body_example' => [
                'medicamento_id' => 1,
                'tipo' => 'SAIDA',
                'quantidade' => 2,
                'motivo' => 'Dispensacao',
                'observacao' => 'Baixa registrada pela API',
            ],
        ],
    ];
}

function api_grouped_endpoints(array $endpoints): array
{
    $grouped = [];

    foreach ($endpoints as $endpoint) {
        $grouped[$endpoint['group']][] = $endpoint;
    }

    return $grouped;
}

function api_require_login(): array
{
    $user = current_user();

    if (!$user) {
        api_error('Acesso nao autenticado.', 401);
    }

    return $user;
}

function api_require_medicamento_manager(?array $user = null): array
{
    $user ??= api_require_login();

    if (!user_can_manage_medicamentos($user)) {
        api_error('Seu perfil nao tem permissao para alterar medicamentos.', 403);
    }

    return $user;
}

function api_require_user_manager(?array $user = null): array
{
    $user ??= api_require_login();

    if (!user_can_manage_users($user)) {
        api_error('Seu perfil nao tem permissao para administrar usuarios.', 403);
    }

    return $user;
}

function api_require_method(array $methods): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'OPTIONS') {
        header('Allow: ' . implode(', ', $methods));
        api_response(['ok' => true, 'allowed_methods' => $methods]);
    }

    if (in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', $methods, true)) {
        return;
    }

    header('Allow: ' . implode(', ', $methods));
    api_error('Metodo nao permitido.', 405);
}

function api_input(): array
{
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

    if (stripos($contentType, 'application/json') !== false) {
        $raw = file_get_contents('php://input');
        $payload = json_decode($raw ?: '{}', true);

        if (!is_array($payload)) {
            api_error('JSON invalido.', 400);
        }

        return $payload;
    }

    if ($method !== 'POST') {
        $raw = file_get_contents('php://input');
        $payload = [];
        parse_str($raw ?: '', $payload);

        return is_array($payload) ? $payload : [];
    }

    return $_POST;
}

function api_public_user(array $user): array
{
    return [
        'id' => (int)$user['id'],
        'username' => $user['username'],
        'name' => $user['name'],
        'role' => $user['role'],
        'active' => (bool)($user['ativo'] ?? 1),
        'created_at' => $user['created_at'] ?? null,
        'updated_at' => $user['updated_at'] ?? null,
    ];
}

function api_validate_medicamento(array $medicamento): void
{
    if (trim((string)$medicamento['nome']) === '') {
        api_error('O campo nome e obrigatorio.', 422);
    }

    if (trim((string)$medicamento['principio_ativo']) === '') {
        api_error('O campo principio_ativo e obrigatorio.', 422);
    }
}

function api_int_param(string $key, int $default, int $min = 1, int $max = 300): int
{
    $value = (int)($_GET[$key] ?? $default);

    return max($min, min($max, $value));
}

function api_bool_param(string $key, bool $default = false): bool
{
    if (!isset($_GET[$key])) {
        return $default;
    }

    return filter_var($_GET[$key], FILTER_VALIDATE_BOOLEAN);
}

function api_risk_score(array $medicamento): int
{
    $score = 0;
    $inteligencia = estoque_inteligencia($medicamento);
    $days = days_until($medicamento['validade']);

    if (is_expired($medicamento['validade'])) {
        $score += 60;
    } elseif ($days !== null && $days <= 30) {
        $score += 35;
    } elseif (is_expiring_soon($medicamento['validade'])) {
        $score += 20;
    }

    if (is_low_stock($medicamento)) {
        $score += 35;
    }

    if (($inteligencia['dias_ate_faltar'] ?? null) !== null && (int)$inteligencia['dias_ate_faltar'] <= 30) {
        $score += 25;
    }

    if ((int)$inteligencia['sugestao_reposicao'] > 0) {
        $score += 20;
    }

    if ($medicamento['controlado']) {
        $score += 10;
    }

    return min(100, $score);
}

function api_priority_label(int $score): string
{
    if ($score >= 80) {
        return 'Critica';
    }

    if ($score >= 55) {
        return 'Alta';
    }

    if ($score >= 30) {
        return 'Media';
    }

    return 'Baixa';
}

function api_recommendations(array $medicamento): array
{
    $recommendations = [];
    $inteligencia = estoque_inteligencia($medicamento);
    $days = days_until($medicamento['validade']);

    if (is_expired($medicamento['validade'])) {
        $recommendations[] = 'Separar o lote vencido e bloquear dispensacao.';
    } elseif ($days !== null && $days <= 30) {
        $recommendations[] = 'Priorizar uso ou substituicao antes do vencimento.';
    } elseif (is_expiring_soon($medicamento['validade'])) {
        $recommendations[] = 'Acompanhar validade nas proximas conferencias.';
    }

    if (is_low_stock($medicamento)) {
        $recommendations[] = 'Abrir reposicao por estoque abaixo do minimo.';
    }

    if ((int)$inteligencia['sugestao_reposicao'] > 0) {
        $recommendations[] = 'Sugestao de compra: ' . (int)$inteligencia['sugestao_reposicao'] . ' unidades.';
    }

    if ($medicamento['controlado']) {
        $recommendations[] = 'Manter conferencia especial por ser medicamento controlado.';
    }

    if (empty($recommendations)) {
        $recommendations[] = 'Manter acompanhamento de rotina.';
    }

    return $recommendations;
}

function api_public_medicamento(array $medicamento): array
{
    $medicamento = normalize_medicamento($medicamento);
    $inteligencia = estoque_inteligencia($medicamento);
    $riskScore = api_risk_score($medicamento);

    return [
        'id' => (int)$medicamento['id'],
        'nome' => $medicamento['nome'],
        'categoria' => $medicamento['categoria'],
        'principio_ativo' => $medicamento['principio_ativo'],
        'dosagem' => $medicamento['dosagem'],
        'apresentacao' => $medicamento['apresentacao'],
        'fabricante' => $medicamento['fabricante'],
        'fornecedor' => $medicamento['fornecedor'],
        'lote' => $medicamento['lote'],
        'registro_anvisa' => $medicamento['registro_anvisa'],
        'validade' => $medicamento['validade'],
        'estoque' => (int)$medicamento['estoque'],
        'estoque_minimo' => (int)$medicamento['estoque_minimo'],
        'preco' => (float)$medicamento['preco'],
        'status' => $medicamento['status'],
        'controlado' => (bool)$medicamento['controlado'],
        'uso_regular' => (bool)$medicamento['uso_regular'],
        'localizacao' => $medicamento['localizacao'],
        'descricao' => $medicamento['descricao'],
        'dias_para_vencer' => days_until($medicamento['validade']),
        'baixo_estoque' => is_low_stock($medicamento),
        'validade_proxima' => is_expiring_soon($medicamento['validade']),
        'risco' => [
            'score' => $riskScore,
            'prioridade' => api_priority_label($riskScore),
            'recomendacoes' => api_recommendations($medicamento),
        ],
        'inteligencia' => [
            'media_diaria' => (float)$inteligencia['media_diaria'],
            'dias_ate_faltar' => $inteligencia['dias_ate_faltar'],
            'sugestao_reposicao' => (int)$inteligencia['sugestao_reposicao'],
            'status' => $inteligencia['status'],
        ],
        'created_at' => $medicamento['created_at'],
        'updated_at' => $medicamento['updated_at'],
    ];
}
