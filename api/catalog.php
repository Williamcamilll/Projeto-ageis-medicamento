<?php
require_once __DIR__ . '/bootstrap.php';

api_require_method(['GET']);
$user = api_require_login();
$endpoints = api_endpoint_catalog();

api_response([
    'ok' => true,
    'api' => 'saude+ farmacia',
    'version' => API_VERSION,
    'database' => api_database_status(),
    'auth' => [
        'type' => 'Sessao PHP autenticada',
        'logged_user' => [
            'id' => (int)$user['id'],
            'name' => $user['name'],
            'role' => $user['role'],
        ],
    ],
    'standards' => [
        'content_type' => 'application/json; charset=utf-8',
        'success_shape' => ['ok', 'data', 'meta'],
        'error_shape' => ['ok', 'error', 'meta'],
        'pretty_json' => 'Use pretty=0 para resposta compacta.',
    ],
    'groups' => api_grouped_endpoints($endpoints),
    'endpoints' => $endpoints,
]);
