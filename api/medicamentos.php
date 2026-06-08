<?php
require_once __DIR__ . '/bootstrap.php';

api_require_method(['GET', 'POST']);
$user = api_require_login();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    api_require_medicamento_manager($user);

    $medicamentos = load_medicamentos();
    $input = api_input();
    $medicamento = sanitize_medicamento_input($input, next_medicamento_id($medicamentos));
    api_validate_medicamento($medicamento);
    save_medicamento($medicamento);

    $created = find_medicamento_by_id(load_medicamentos(), (int)$medicamento['id']);

    api_response([
        'ok' => true,
        'message' => 'Medicamento cadastrado com sucesso.',
        'data' => $created ? api_public_medicamento($created) : api_public_medicamento($medicamento),
    ], 201);
}

$filters = [
    'q' => trim((string)($_GET['q'] ?? '')),
    'status' => trim((string)($_GET['status'] ?? '')),
    'categoria' => trim((string)($_GET['categoria'] ?? '')),
    'risco' => trim((string)($_GET['risco'] ?? '')),
];

$medicamentos = filter_medicamentos(load_medicamentos(), $filters);
$total = count($medicamentos);
$limit = api_int_param('limit', $total > 0 ? $total : 100);
$offset = max(0, (int)($_GET['offset'] ?? 0));
$page = array_slice($medicamentos, $offset, $limit);

api_response([
    'ok' => true,
    'count' => count($page),
    'total' => $total,
    'filters' => $filters,
    'pagination' => [
        'limit' => $limit,
        'offset' => $offset,
        'has_more' => ($offset + $limit) < $total,
    ],
    'data' => array_map('api_public_medicamento', $page),
]);
