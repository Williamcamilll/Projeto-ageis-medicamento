?php
require_once __DIR__ . '/bootstrap.php';

api_require_method(['GET']);
api_require_login();

$medicamentos = load_medicamentos();
sync_alertas($medicamentos);

$limit = api_int_param('limit', 100);
$tipo = strtoupper(trim((string)($_GET['tipo'] ?? '')));
$resolvido = api_bool_param('resolvido', false) ? 1 : 0;
$params = [$resolvido];
$where = 'WHERE a.resolvido = ?';

if ($tipo !== '') {
    $where .= ' AND a.tipo = ?';
    $params[] = $tipo;
}

$stmt = db()->prepare(
    "SELECT
        a.id,
        a.medicamento_id,
        m.nome AS medicamento,
        a.tipo,
        a.mensagem,
        a.resolvido,
        a.created_at,
        a.updated_at
    FROM alertas a
    INNER JOIN medicamentos m ON m.id = a.medicamento_id
    $where
    ORDER BY
        FIELD(a.tipo, 'VENCIDO', 'ESTOQUE', 'VALIDADE', 'CONTROLADO'),
        a.created_at DESC,
        a.id DESC
    LIMIT $limit"
);
$stmt->execute($params);
$alertas = $stmt->fetchAll();

api_response([
    'ok' => true,
    'count' => count($alertas),
    'filters' => [
        'tipo' => $tipo,
        'resolvido' => (bool)$resolvido,
        'limit' => $limit,
    ],
    'data' => $alertas,
]);
