<?php
require_once __DIR__ . '/inc/functions.php';

require_login();

header('Content-Type: application/json; charset=utf-8');

$registro = preg_replace('/\D+/', '', (string)($_GET['registro'] ?? ''));

if ($registro === '') {
    http_response_code(400);
    echo json_encode(['ok' => false, 'message' => 'Informe o registro ANVISA.']);
    exit;
}

$catalog = [
    '123456789001' => [
        'nome' => 'Dipirona',
        'categoria' => 'Analgesico',
        'principio_ativo' => 'Metamizol sodico',
        'dosagem' => '500 mg',
        'apresentacao' => 'Comprimido',
        'fabricante' => 'Neo Quimica',
        'descricao' => 'Dados preenchidos por referencia local do registro ANVISA.',
    ],
    '223456789001' => [
        'nome' => 'Omeprazol',
        'categoria' => 'Gastro',
        'principio_ativo' => 'Omeprazol',
        'dosagem' => '20 mg',
        'apresentacao' => 'Capsula',
        'fabricante' => 'Medley',
        'descricao' => 'Dados preenchidos por referencia local do registro ANVISA.',
    ],
    '323456789001' => [
        'nome' => 'Amoxicilina',
        'categoria' => 'Antibiotico',
        'principio_ativo' => 'Amoxicilina tri-hidratada',
        'dosagem' => '500 mg',
        'apresentacao' => 'Capsula',
        'fabricante' => 'EMS',
        'descricao' => 'Dados preenchidos por referencia local do registro ANVISA.',
    ],
];

$stmt = db()->prepare(
    "SELECT
        m.nome,
        COALESCE(c.nome, 'Medicamento Geral') AS categoria,
        m.principio_ativo,
        m.dosagem,
        m.apresentacao,
        m.fabricante,
        m.descricao
    FROM medicamentos m
    LEFT JOIN categorias c ON c.id = m.categoria_id
    WHERE REPLACE(REPLACE(REPLACE(m.registro_anvisa, '.', ''), '-', ''), '/', '') = ?
    LIMIT 1"
);
$stmt->execute([$registro]);
$row = $stmt->fetch();

if (is_array($row)) {
    echo json_encode(['ok' => true, 'source' => 'Banco local', 'data' => $row]);
    exit;
}

if (isset($catalog[$registro])) {
    echo json_encode(['ok' => true, 'source' => 'Catalogo local ANVISA', 'data' => $catalog[$registro]]);
    exit;
}

echo json_encode([
    'ok' => false,
    'message' => 'Registro nao encontrado na base local. Preencha manualmente ou cadastre uma referencia valida.',
]);
