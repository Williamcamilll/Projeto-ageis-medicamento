<?php
require_once __DIR__ . '/bootstrap.php';

api_require_method(['GET']);
$user = api_require_login();

$database = api_database_status();
$checks = [
    'session' => [
        'ok' => true,
        'user_id' => (int)$user['id'],
        'role' => $user['role'],
    ],
    'database' => [
        'ok' => (bool)$database['connected'],
        'name' => $database['name'],
        'version' => $database['version'] ?? null,
    ],
];

$counts = [];

if ($database['connected']) {
    $tables = ['usuarios', 'categorias', 'fornecedores', 'medicamentos', 'movimentacoes_estoque', 'alertas'];

    foreach ($tables as $table) {
        $stmt = db()->query("SELECT COUNT(*) AS total FROM `$table`");
        $counts[$table] = (int)$stmt->fetch()['total'];
    }
}

api_response([
    'ok' => $database['connected'],
    'status' => $database['connected'] ? 'operational' : 'degraded',
    'checks' => $checks,
    'counts' => $counts,
]);
