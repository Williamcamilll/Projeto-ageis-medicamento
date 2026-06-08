<?php
require_once __DIR__ . '/bootstrap.php';

$user = api_require_login();
api_require_method(['GET', 'POST']);

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') {
    $medicamentoId = isset($_GET['medicamento_id']) && (int)$_GET['medicamento_id'] > 0
        ? (int)$_GET['medicamento_id']
        : null;
    $limit = (int)($_GET['limit'] ?? 100);
    $tipo = strtoupper(trim((string)($_GET['tipo'] ?? '')));
    $movimentacoes = load_movimentacoes($medicamentoId, $limit);

    if ($tipo !== '') {
        $movimentacoes = array_values(array_filter(
            $movimentacoes,
            static fn(array $movimentacao): bool => $movimentacao['tipo'] === $tipo
        ));
    }

    api_response([
        'ok' => true,
        'count' => count($movimentacoes),
        'filters' => [
            'medicamento_id' => $medicamentoId,
            'tipo' => $tipo,
            'limit' => $limit,
        ],
        'data' => $movimentacoes,
    ]);
}

if (!user_can_manage_medicamentos($user)) {
    api_error('Seu perfil nao tem permissao para registrar movimentacoes.', 403);
}

$input = api_input();

try {
    register_movimentacao($input, (int)$user['id']);

    $medicamentoId = (int)($input['medicamento_id'] ?? 0);
    $medicamento = $medicamentoId > 0
        ? find_medicamento_by_id(load_medicamentos(), $medicamentoId)
        : null;

    api_response([
        'ok' => true,
        'message' => 'Movimentacao registrada e estoque atualizado.',
        'medicamento' => $medicamento ? api_public_medicamento($medicamento) : null,
    ], 201);
} catch (Throwable $exception) {
    api_error($exception->getMessage(), 422);
}
