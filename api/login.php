<?php
require_once __DIR__ . '/bootstrap.php';

api_require_method(['POST']);

$input = api_input();
$username = trim((string)($input['username'] ?? $input['usuario'] ?? ''));
$password = (string)($input['password'] ?? $input['senha'] ?? '');

if ($username === '' || $password === '') {
    api_error('Informe username e password.', 422);
}

$found = null;

foreach (load_users() as $user) {
    if (($user['username'] ?? '') === $username && password_verify($password, $user['password'] ?? '')) {
        $found = $user;
        break;
    }
}

if (!$found) {
    api_error('Usuario ou senha invalidos.', 401);
}

session_regenerate_id(true);
unset($_SESSION['_csrf_token']);

$_SESSION['user'] = [
    'id' => (int)$found['id'],
    'username' => $found['username'],
    'name' => $found['name'],
    'role' => $found['role'] ?? 'Usuario',
];

api_response([
    'ok' => true,
    'message' => 'Login realizado com sucesso.',
    'auth' => [
        'type' => 'Sessao PHP',
        'cookie' => session_name(),
    ],
    'user' => [
        'id' => (int)$found['id'],
        'username' => $found['username'],
        'name' => $found['name'],
        'role' => $found['role'],
    ],
    'endpoints' => api_endpoint_catalog(),
]);
