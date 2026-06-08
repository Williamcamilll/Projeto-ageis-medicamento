<?php
require_once __DIR__ . '/config.php';

if (session_status() === PHP_SESSION_NONE) {
    $secureCookie = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => $secureCookie,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function now_iso(): string
{
    return date('c');
}

function seed_users(): array
{
    return [
        [
            'id' => 1,
            'username' => 'admin',
            'password' => password_hash(DEFAULT_ADMIN_PASSWORD, PASSWORD_DEFAULT),
            'name' => 'Administrador',
            'role' => 'Gestor',
        ],
        [
            'id' => 2,
            'username' => 'farmacia',
            'password' => password_hash(DEFAULT_FARMACIA_PASSWORD, PASSWORD_DEFAULT),
            'name' => 'Equipe da Unidade',
            'role' => 'Atendente',
        ],
    ];
}

function seed_medicamentos(): array
{
    $now = now_iso();

    return [
        [
            'id' => 1,
            'nome' => 'Dipirona',
            'categoria' => 'Analgesico',
            'principio_ativo' => 'Metamizol sodico',
            'dosagem' => '500 mg',
            'apresentacao' => 'Comprimido',
            'fabricante' => 'Neo Quimica',
            'fornecedor' => 'Distribuidora Vida',
            'lote' => 'DIP-2026-001',
            'registro_anvisa' => '123456789001',
            'validade' => '2026-11-30',
            'estoque' => 180,
            'estoque_minimo' => 50,
            'preco' => 12.9,
            'status' => 'ATIVO',
            'controlado' => false,
            'uso_regular' => true,
            'localizacao' => 'Prateleira A1',
            'descricao' => 'Medicamento para controle de dor e febre.',
            'created_at' => $now,
            'updated_at' => $now,
        ],
        [
            'id' => 2,
            'nome' => 'Omeprazol',
            'categoria' => 'Gastro',
            'principio_ativo' => 'Omeprazol',
            'dosagem' => '20 mg',
            'apresentacao' => 'Capsula',
            'fabricante' => 'Medley',
            'fornecedor' => 'Central Pharma',
            'lote' => 'OME-2026-114',
            'registro_anvisa' => '223456789001',
            'validade' => '2026-08-15',
            'estoque' => 64,
            'estoque_minimo' => 30,
            'preco' => 18.5,
            'status' => 'ATIVO',
            'controlado' => false,
            'uso_regular' => true,
            'localizacao' => 'Prateleira B2',
            'descricao' => 'Protecao gastrica e tratamento de refluxo.',
            'created_at' => $now,
            'updated_at' => $now,
        ],
        [
            'id' => 3,
            'nome' => 'Amoxicilina',
            'categoria' => 'Antibiotico',
            'principio_ativo' => 'Amoxicilina tri-hidratada',
            'dosagem' => '500 mg',
            'apresentacao' => 'Capsula',
            'fabricante' => 'EMS',
            'fornecedor' => 'Bio Distribuicao',
            'lote' => 'AMO-2026-332',
            'registro_anvisa' => '323456789001',
            'validade' => '2026-05-21',
            'estoque' => 22,
            'estoque_minimo' => 25,
            'preco' => 27.4,
            'status' => 'EM FALTA',
            'controlado' => false,
            'uso_regular' => false,
            'localizacao' => 'Geladeira Farmaceutica 01',
            'descricao' => 'Antibiotico oral com estoque abaixo do minimo.',
            'created_at' => $now,
            'updated_at' => $now,
        ],
        [
            'id' => 4,
            'nome' => 'Rivotril',
            'categoria' => 'Controlado',
            'principio_ativo' => 'Clonazepam',
            'dosagem' => '2 mg',
            'apresentacao' => 'Comprimido',
            'fabricante' => 'Roche',
            'fornecedor' => 'ControlMed',
            'lote' => 'RIV-2026-090',
            'registro_anvisa' => '423456789001',
            'validade' => '2026-07-12',
            'estoque' => 16,
            'estoque_minimo' => 10,
            'preco' => 32.8,
            'status' => 'ATIVO',
            'controlado' => true,
            'uso_regular' => false,
            'localizacao' => 'Armario Controlados C3',
            'descricao' => 'Medicamento controlado com acesso restrito.',
            'created_at' => $now,
            'updated_at' => $now,
        ],
        [
            'id' => 5,
            'nome' => 'Vitamina C',
            'categoria' => 'Suplemento',
            'principio_ativo' => 'Acido ascorbico',
            'dosagem' => '1 g',
            'apresentacao' => 'Envelope',
            'fabricante' => 'Cimed',
            'fornecedor' => 'Distribuidora Vida',
            'lote' => 'VTC-2026-441',
            'registro_anvisa' => '523456789001',
            'validade' => '2027-02-28',
            'estoque' => 210,
            'estoque_minimo' => 80,
            'preco' => 9.7,
            'status' => 'ATIVO',
            'controlado' => false,
            'uso_regular' => true,
            'localizacao' => 'Prateleira D4',
            'descricao' => 'Suplemento vitaminico de alta rotatividade.',
            'created_at' => $now,
            'updated_at' => $now,
        ],
    ];
}

function db(bool $withoutDatabase = false): PDO
{
    static $pdo = null;
    static $serverPdo = null;

    if ($withoutDatabase) {
        if ($serverPdo === null) {
            $serverPdo = new PDO(
                'mysql:host=' . DB_HOST . ';charset=' . DB_CHARSET,
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
        }

        return $serverPdo;
    }

    if ($pdo === null) {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET,
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
    }

    return $pdo;
}

function ensure_data_setup(): void
{
    static $setupDone = false;

    if ($setupDone) {
        return;
    }

    db(true)->exec(
        'CREATE DATABASE IF NOT EXISTS `' . DB_NAME . '`
        CHARACTER SET utf8mb4
        COLLATE utf8mb4_unicode_ci'
    );

    $pdo = db();

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS usuarios (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            nome VARCHAR(120) NOT NULL,
            username VARCHAR(60) NOT NULL UNIQUE,
            senha_hash VARCHAR(255) NOT NULL,
            perfil ENUM('Gestor', 'Atendente', 'Farmaceutico') NOT NULL DEFAULT 'Atendente',
            ativo TINYINT(1) NOT NULL DEFAULT 1,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS categorias (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            nome VARCHAR(80) NOT NULL UNIQUE,
            descricao VARCHAR(255) NULL,
            controlado TINYINT(1) NOT NULL DEFAULT 0,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS fornecedores (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            nome VARCHAR(120) NOT NULL UNIQUE,
            cnpj VARCHAR(18) NULL,
            contato VARCHAR(120) NULL,
            telefone VARCHAR(20) NULL,
            email VARCHAR(120) NULL,
            cidade VARCHAR(80) NULL,
            uf CHAR(2) NULL,
            ativo TINYINT(1) NOT NULL DEFAULT 1,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS medicamentos (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            categoria_id INT UNSIGNED NULL,
            fornecedor_id INT UNSIGNED NULL,
            nome VARCHAR(150) NOT NULL,
            principio_ativo VARCHAR(150) NOT NULL,
            dosagem VARCHAR(60) NULL,
            apresentacao VARCHAR(60) NULL,
            fabricante VARCHAR(120) NULL,
            lote VARCHAR(60) NULL,
            registro_anvisa VARCHAR(30) NULL,
            validade DATE NULL,
            estoque_atual INT NOT NULL DEFAULT 0,
            estoque_minimo INT NOT NULL DEFAULT 0,
            preco_unitario DECIMAL(10,2) NOT NULL DEFAULT 0.00,
            controlado TINYINT(1) NOT NULL DEFAULT 0,
            uso_regular TINYINT(1) NOT NULL DEFAULT 0,
            localizacao VARCHAR(120) NULL,
            status ENUM('ATIVO', 'EM FALTA', 'INATIVO') NOT NULL DEFAULT 'ATIVO',
            descricao TEXT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_medicamentos_nome (nome),
            INDEX idx_medicamentos_status (status),
            INDEX idx_medicamentos_validade (validade),
            CONSTRAINT fk_medicamentos_categoria
                FOREIGN KEY (categoria_id) REFERENCES categorias(id),
            CONSTRAINT fk_medicamentos_fornecedor
                FOREIGN KEY (fornecedor_id) REFERENCES fornecedores(id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    ensure_column_exists('medicamentos', 'uso_regular', 'TINYINT(1) NOT NULL DEFAULT 0 AFTER controlado');

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS movimentacoes_estoque (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            medicamento_id INT UNSIGNED NOT NULL,
            usuario_id INT UNSIGNED NOT NULL,
            tipo ENUM('ENTRADA', 'SAIDA', 'AJUSTE') NOT NULL,
            quantidade INT NOT NULL,
            motivo VARCHAR(150) NULL,
            observacao TEXT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_movimentacoes_tipo (tipo),
            CONSTRAINT fk_movimentacoes_medicamento
                FOREIGN KEY (medicamento_id) REFERENCES medicamentos(id) ON DELETE CASCADE,
            CONSTRAINT fk_movimentacoes_usuario
                FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS alertas (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            medicamento_id INT UNSIGNED NOT NULL,
            tipo ENUM('ESTOQUE', 'VALIDADE', 'VENCIDO', 'CONTROLADO') NOT NULL,
            mensagem VARCHAR(255) NOT NULL,
            resolvido TINYINT(1) NOT NULL DEFAULT 0,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_alertas_tipo (tipo),
            INDEX idx_alertas_resolvido (resolvido),
            CONSTRAINT fk_alertas_medicamento
                FOREIGN KEY (medicamento_id) REFERENCES medicamentos(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    seed_database_if_empty($pdo);
    seed_consumption_history_if_empty($pdo);
    upgrade_default_passwords($pdo);
    $setupDone = true;
}

function ensure_column_exists(string $table, string $column, string $definition): void
{
    $pdo = db();
    $stmt = $pdo->prepare(
        'SELECT COUNT(*)
        FROM information_schema.COLUMNS
        WHERE TABLE_SCHEMA = ?
            AND TABLE_NAME = ?
            AND COLUMN_NAME = ?'
    );
    $stmt->execute([DB_NAME, $table, $column]);

    if ((int)$stmt->fetchColumn() > 0) {
        return;
    }

    $pdo->exec("ALTER TABLE `$table` ADD COLUMN `$column` $definition");
}

function seed_database_if_empty(PDO $pdo): void
{
    $count = (int)$pdo->query('SELECT COUNT(*) FROM usuarios')->fetchColumn();

    if ($count === 0) {
        $stmt = $pdo->prepare(
            'INSERT INTO usuarios (id, nome, username, senha_hash, perfil)
            VALUES (:id, :nome, :username, :senha_hash, :perfil)'
        );

        foreach (seed_users() as $user) {
            $stmt->execute([
                'id' => $user['id'],
                'nome' => $user['name'],
                'username' => $user['username'],
                'senha_hash' => $user['password'],
                'perfil' => $user['role'],
            ]);
        }
    }

    $count = (int)$pdo->query('SELECT COUNT(*) FROM medicamentos')->fetchColumn();

    if ($count === 0) {
        foreach (seed_medicamentos() as $medicamento) {
            upsert_medicamento($medicamento);
        }
    }

    seed_initial_movements_if_empty($pdo);
}

function medicamento_id_by_name(PDO $pdo, string $nome): ?int
{
    $stmt = $pdo->prepare('SELECT id FROM medicamentos WHERE nome = ? LIMIT 1');
    $stmt->execute([$nome]);
    $id = $stmt->fetchColumn();

    return $id ? (int)$id : null;
}

function seed_initial_movements_if_empty(PDO $pdo): void
{
    $count = (int)$pdo->query('SELECT COUNT(*) FROM movimentacoes_estoque')->fetchColumn();

    if ($count > 0) {
        return;
    }

    $adminId = (int)($pdo->query("SELECT id FROM usuarios WHERE username = 'admin' LIMIT 1")->fetchColumn() ?: 1);
    $farmaciaId = (int)($pdo->query("SELECT id FROM usuarios WHERE username = 'farmacia' LIMIT 1")->fetchColumn() ?: $adminId);
    $stmt = $pdo->prepare(
        'INSERT INTO movimentacoes_estoque (medicamento_id, usuario_id, tipo, quantidade, motivo, observacao)
        VALUES (:medicamento_id, :usuario_id, :tipo, :quantidade, :motivo, :observacao)'
    );

    foreach ([
        ['Dipirona', $adminId, 'ENTRADA', 210, 'Carga inicial', 'Entrada inicial de Dipirona'],
        ['Dipirona', $farmaciaId, 'SAIDA', -30, 'Dispensacao', 'Consumo registrado para previsao'],
        ['Omeprazol', $adminId, 'ENTRADA', 80, 'Carga inicial', 'Entrada inicial de Omeprazol'],
        ['Omeprazol', $farmaciaId, 'SAIDA', -16, 'Dispensacao', 'Consumo registrado para previsao'],
        ['Amoxicilina', $adminId, 'ENTRADA', 30, 'Carga inicial', 'Entrada inicial de Amoxicilina'],
        ['Amoxicilina', $farmaciaId, 'SAIDA', -8, 'Dispensacao', 'Consumo registrado para previsao'],
        ['Rivotril', $adminId, 'ENTRADA', 16, 'Controle especial', 'Entrada de medicamento controlado'],
        ['Vitamina C', $adminId, 'ENTRADA', 240, 'Reposicao', 'Entrada inicial de suplemento'],
        ['Vitamina C', $farmaciaId, 'SAIDA', -30, 'Dispensacao', 'Consumo registrado para previsao'],
    ] as $row) {
        $medicamentoId = medicamento_id_by_name($pdo, $row[0]);

        if (!$medicamentoId) {
            continue;
        }

        $stmt->execute([
            'medicamento_id' => $medicamentoId,
            'usuario_id' => $row[1],
            'tipo' => $row[2],
            'quantidade' => $row[3],
            'motivo' => $row[4],
            'observacao' => $row[5],
        ]);
    }
}

function seed_consumption_history_if_empty(PDO $pdo): void
{
    $count = (int)$pdo->query("SELECT COUNT(*) FROM movimentacoes_estoque WHERE tipo = 'SAIDA'")->fetchColumn();

    if ($count > 0) {
        return;
    }

    $usuarioId = (int)($pdo->query("SELECT id FROM usuarios WHERE username = 'farmacia' LIMIT 1")->fetchColumn() ?: 0);

    if ($usuarioId <= 0) {
        $usuarioId = (int)($pdo->query("SELECT id FROM usuarios ORDER BY id LIMIT 1")->fetchColumn() ?: 0);
    }

    if ($usuarioId <= 0) {
        return;
    }

    $stmt = $pdo->prepare(
        'INSERT INTO movimentacoes_estoque (medicamento_id, usuario_id, tipo, quantidade, motivo, observacao, created_at)
        VALUES (:medicamento_id, :usuario_id, :tipo, :quantidade, :motivo, :observacao, :created_at)'
    );

    foreach ([
        ['Amoxicilina', -8, 'Dispensacao', 'Historico inicial para previsao de falta', date('Y-m-d H:i:s', strtotime('-12 days'))],
        ['Vitamina C', -18, 'Dispensacao', 'Historico inicial para previsao de falta', date('Y-m-d H:i:s', strtotime('-8 days'))],
    ] as $row) {
        $medicamentoId = medicamento_id_by_name($pdo, $row[0]);

        if (!$medicamentoId) {
            continue;
        }

        $stmt->execute([
            'medicamento_id' => $medicamentoId,
            'usuario_id' => $usuarioId,
            'tipo' => 'SAIDA',
            'quantidade' => $row[1],
            'motivo' => $row[2],
            'observacao' => $row[3],
            'created_at' => $row[4],
        ]);
    }
}

function upgrade_default_passwords(PDO $pdo): void
{
    $users = [
        ['username' => 'admin', 'old_password' => 'admin123', 'new_password' => DEFAULT_ADMIN_PASSWORD],
        ['username' => 'farmacia', 'old_password' => 'farmacia123', 'new_password' => DEFAULT_FARMACIA_PASSWORD],
    ];

    $select = $pdo->prepare('SELECT id, senha_hash FROM usuarios WHERE username = ? LIMIT 1');
    $update = $pdo->prepare('UPDATE usuarios SET senha_hash = ? WHERE id = ?');

    foreach ($users as $user) {
        $select->execute([$user['username']]);
        $row = $select->fetch();

        if (!$row || !password_verify($user['old_password'], $row['senha_hash'])) {
            continue;
        }

        $update->execute([
            password_hash($user['new_password'], PASSWORD_DEFAULT),
            $row['id'],
        ]);
    }
}

function medicamento_defaults(): array
{
    $now = now_iso();

    return [
        'id' => 0,
        'nome' => '',
        'categoria' => 'Medicamento Geral',
        'principio_ativo' => '',
        'dosagem' => '',
        'apresentacao' => 'Comprimido',
        'fabricante' => '',
        'fornecedor' => '',
        'lote' => '',
        'registro_anvisa' => '',
        'validade' => '',
        'estoque' => 0,
        'estoque_minimo' => 0,
        'preco' => 0.0,
        'status' => 'ATIVO',
        'controlado' => false,
        'uso_regular' => false,
        'localizacao' => '',
        'descricao' => '',
        'created_at' => $now,
        'updated_at' => $now,
    ];
}

function load_users(): array
{
    ensure_data_setup();
    $stmt = db()->query(
        'SELECT id, username, senha_hash AS password, nome AS name, perfil AS role
        FROM usuarios
        WHERE ativo = 1
        ORDER BY id'
    );
    $users = $stmt->fetchAll();

    return is_array($users) ? $users : [];
}

function user_role_options(): array
{
    return ['Gestor', 'Farmaceutico', 'Atendente'];
}

function normalize_user_role(string $role): string
{
    $role = trim($role);

    return in_array($role, user_role_options(), true) ? $role : 'Atendente';
}

function load_all_users(): array
{
    ensure_data_setup();
    $stmt = db()->query(
        'SELECT id, username, nome AS name, perfil AS role, ativo, created_at, updated_at
        FROM usuarios
        ORDER BY ativo DESC, nome ASC, id ASC'
    );
    $users = $stmt->fetchAll();

    return is_array($users) ? $users : [];
}

function find_user_by_id(int $id): ?array
{
    if ($id <= 0) {
        return null;
    }

    ensure_data_setup();
    $stmt = db()->prepare(
        'SELECT id, username, nome AS name, perfil AS role, ativo, created_at, updated_at
        FROM usuarios
        WHERE id = ?
        LIMIT 1'
    );
    $stmt->execute([$id]);
    $user = $stmt->fetch();

    return is_array($user) ? $user : null;
}

function sanitize_user_input(array $input, ?array $existing = null): array
{
    return [
        'id' => (int)($existing['id'] ?? 0),
        'name' => trim((string)($input['name'] ?? $existing['name'] ?? '')),
        'username' => trim((string)($input['username'] ?? $existing['username'] ?? '')),
        'role' => normalize_user_role((string)($input['role'] ?? $existing['role'] ?? 'Atendente')),
        'active' => !empty($input['active']) ? 1 : 0,
        'password' => (string)($input['password'] ?? ''),
    ];
}

function create_user(array $user): int
{
    ensure_data_setup();
    $stmt = db()->prepare(
        'INSERT INTO usuarios (nome, username, senha_hash, perfil, ativo)
        VALUES (:nome, :username, :senha_hash, :perfil, :ativo)'
    );
    $stmt->execute([
        'nome' => $user['name'],
        'username' => $user['username'],
        'senha_hash' => password_hash($user['password'], PASSWORD_DEFAULT),
        'perfil' => $user['role'],
        'ativo' => (int)$user['active'],
    ]);

    return (int)db()->lastInsertId();
}

function update_user(array $user): void
{
    ensure_data_setup();
    $params = [
        'id' => (int)$user['id'],
        'nome' => $user['name'],
        'username' => $user['username'],
        'perfil' => $user['role'],
        'ativo' => (int)$user['active'],
    ];

    if ($user['password'] !== '') {
        $params['senha_hash'] = password_hash($user['password'], PASSWORD_DEFAULT);
        $sql = 'UPDATE usuarios
            SET nome = :nome, username = :username, perfil = :perfil, ativo = :ativo, senha_hash = :senha_hash
            WHERE id = :id';
    } else {
        $sql = 'UPDATE usuarios
            SET nome = :nome, username = :username, perfil = :perfil, ativo = :ativo
            WHERE id = :id';
    }

    $stmt = db()->prepare($sql);
    $stmt->execute($params);
}

function delete_user_by_id(int $id): bool
{
    if ($id <= 0) {
        return false;
    }

    ensure_data_setup();
    $stmt = db()->prepare('UPDATE usuarios SET ativo = 0 WHERE id = ?');
    $stmt->execute([$id]);

    return $stmt->rowCount() > 0;
}

function nullable_string(string $value): ?string
{
    $value = trim($value);

    return $value === '' ? null : $value;
}

function mysql_datetime(?string $value): string
{
    if (!$value) {
        return date('Y-m-d H:i:s');
    }

    $timestamp = strtotime($value);

    return $timestamp ? date('Y-m-d H:i:s', $timestamp) : date('Y-m-d H:i:s');
}

function ensure_categoria(string $nome, bool $controlado = false): int
{
    $nome = trim($nome) ?: 'Medicamento Geral';
    $pdo = db();
    $stmt = $pdo->prepare('SELECT id FROM categorias WHERE nome = ? LIMIT 1');
    $stmt->execute([$nome]);
    $id = $stmt->fetchColumn();

    if ($id) {
        if ($controlado) {
            $update = $pdo->prepare('UPDATE categorias SET controlado = 1 WHERE id = ?');
            $update->execute([$id]);
        }

        return (int)$id;
    }

    $stmt = $pdo->prepare('INSERT INTO categorias (nome, controlado) VALUES (?, ?)');
    $stmt->execute([$nome, $controlado ? 1 : 0]);

    return (int)$pdo->lastInsertId();
}

function ensure_fornecedor(string $nome): ?int
{
    $nome = trim($nome);

    if ($nome === '') {
        return null;
    }

    $pdo = db();
    $stmt = $pdo->prepare('SELECT id FROM fornecedores WHERE nome = ? LIMIT 1');
    $stmt->execute([$nome]);
    $id = $stmt->fetchColumn();

    if ($id) {
        return (int)$id;
    }

    $stmt = $pdo->prepare('INSERT INTO fornecedores (nome) VALUES (?)');
    $stmt->execute([$nome]);

    return (int)$pdo->lastInsertId();
}

function upsert_medicamento(array $medicamento): void
{
    $medicamento = normalize_medicamento($medicamento);
    $categoriaId = ensure_categoria($medicamento['categoria'], $medicamento['controlado']);
    $fornecedorId = ensure_fornecedor($medicamento['fornecedor']);
    $pdo = db();

    $stmt = $pdo->prepare(
        'INSERT INTO medicamentos (
            id, categoria_id, fornecedor_id, nome, principio_ativo, dosagem, apresentacao,
            fabricante, lote, registro_anvisa, validade, estoque_atual, estoque_minimo,
            preco_unitario, controlado, uso_regular, localizacao, status, descricao, created_at, updated_at
        ) VALUES (
            :id, :categoria_id, :fornecedor_id, :nome, :principio_ativo, :dosagem, :apresentacao,
            :fabricante, :lote, :registro_anvisa, :validade, :estoque_atual, :estoque_minimo,
            :preco_unitario, :controlado, :uso_regular, :localizacao, :status, :descricao, :created_at, :updated_at
        )
        ON DUPLICATE KEY UPDATE
            categoria_id = VALUES(categoria_id),
            fornecedor_id = VALUES(fornecedor_id),
            nome = VALUES(nome),
            principio_ativo = VALUES(principio_ativo),
            dosagem = VALUES(dosagem),
            apresentacao = VALUES(apresentacao),
            fabricante = VALUES(fabricante),
            lote = VALUES(lote),
            registro_anvisa = VALUES(registro_anvisa),
            validade = VALUES(validade),
            estoque_atual = VALUES(estoque_atual),
            estoque_minimo = VALUES(estoque_minimo),
            preco_unitario = VALUES(preco_unitario),
            controlado = VALUES(controlado),
            uso_regular = VALUES(uso_regular),
            localizacao = VALUES(localizacao),
            status = VALUES(status),
            descricao = VALUES(descricao),
            updated_at = VALUES(updated_at)'
    );

    $stmt->execute([
        'id' => $medicamento['id'],
        'categoria_id' => $categoriaId,
        'fornecedor_id' => $fornecedorId,
        'nome' => $medicamento['nome'],
        'principio_ativo' => $medicamento['principio_ativo'],
        'dosagem' => nullable_string($medicamento['dosagem']),
        'apresentacao' => nullable_string($medicamento['apresentacao']),
        'fabricante' => nullable_string($medicamento['fabricante']),
        'lote' => nullable_string($medicamento['lote']),
        'registro_anvisa' => nullable_string($medicamento['registro_anvisa']),
        'validade' => nullable_string($medicamento['validade']),
        'estoque_atual' => $medicamento['estoque'],
        'estoque_minimo' => $medicamento['estoque_minimo'],
        'preco_unitario' => $medicamento['preco'],
        'controlado' => $medicamento['controlado'] ? 1 : 0,
        'uso_regular' => $medicamento['uso_regular'] ? 1 : 0,
        'localizacao' => nullable_string($medicamento['localizacao']),
        'status' => $medicamento['status'],
        'descricao' => nullable_string($medicamento['descricao']),
        'created_at' => mysql_datetime($medicamento['created_at']),
        'updated_at' => mysql_datetime($medicamento['updated_at']),
    ]);
}

function normalize_medicamento_status(string $status): string
{
    $status = strtoupper(trim($status));
    $valid = medicamento_status_options();

    return in_array($status, $valid, true) ? $status : 'ATIVO';
}

function normalize_medicamento(array $medicamento): array
{
    $defaults = medicamento_defaults();
    $normalized = array_merge($defaults, $medicamento);

    $normalized['id'] = max(0, (int)($normalized['id'] ?? 0));
    $normalized['nome'] = trim((string)($normalized['nome'] ?? ''));
    $normalized['categoria'] = trim((string)($normalized['categoria'] ?? 'Medicamento Geral'));
    $normalized['principio_ativo'] = trim((string)($normalized['principio_ativo'] ?? ''));
    $normalized['dosagem'] = trim((string)($normalized['dosagem'] ?? ''));
    $normalized['apresentacao'] = trim((string)($normalized['apresentacao'] ?? ''));
    $normalized['fabricante'] = trim((string)($normalized['fabricante'] ?? ''));
    $normalized['fornecedor'] = trim((string)($normalized['fornecedor'] ?? ''));
    $normalized['lote'] = trim((string)($normalized['lote'] ?? ''));
    $normalized['registro_anvisa'] = trim((string)($normalized['registro_anvisa'] ?? ''));
    $normalized['validade'] = trim((string)($normalized['validade'] ?? ''));
    $normalized['estoque'] = max(0, (int)($normalized['estoque'] ?? 0));
    $normalized['estoque_minimo'] = max(0, (int)($normalized['estoque_minimo'] ?? 0));
    $normalized['preco'] = max(0, (float)str_replace(',', '.', (string)($normalized['preco'] ?? 0)));
    $normalized['status'] = normalize_medicamento_status((string)($normalized['status'] ?? 'ATIVO'));
    $normalized['controlado'] = filter_var($normalized['controlado'], FILTER_VALIDATE_BOOLEAN);
    $normalized['uso_regular'] = filter_var($normalized['uso_regular'], FILTER_VALIDATE_BOOLEAN);
    $normalized['localizacao'] = trim((string)($normalized['localizacao'] ?? ''));
    $normalized['descricao'] = trim((string)($normalized['descricao'] ?? ''));
    $normalized['created_at'] = trim((string)($normalized['created_at'] ?? now_iso())) ?: now_iso();
    $normalized['updated_at'] = trim((string)($normalized['updated_at'] ?? now_iso())) ?: now_iso();

    return $normalized;
}

function load_medicamentos(): array
{
    ensure_data_setup();
    $stmt = db()->query(
        "SELECT
            m.id,
            COALESCE(c.nome, 'Medicamento Geral') AS categoria,
            COALESCE(f.nome, '') AS fornecedor,
            m.nome,
            m.principio_ativo,
            m.dosagem,
            m.apresentacao,
            m.fabricante,
            m.lote,
            m.registro_anvisa,
            DATE_FORMAT(m.validade, '%Y-%m-%d') AS validade,
            m.estoque_atual AS estoque,
            m.estoque_minimo,
            m.preco_unitario AS preco,
            m.status,
            m.controlado,
            m.uso_regular,
            m.localizacao,
            m.descricao,
            m.created_at,
            m.updated_at
        FROM medicamentos m
        LEFT JOIN categorias c ON c.id = m.categoria_id
        LEFT JOIN fornecedores f ON f.id = m.fornecedor_id
        ORDER BY m.id"
    );

    return array_map('normalize_medicamento', $stmt->fetchAll());
}

function save_medicamentos(array $medicamentos): bool
{
    ensure_data_setup();
    $normalized = array_map('normalize_medicamento', array_values($medicamentos));
    $pdo = db();

    try {
        $pdo->beginTransaction();

        foreach ($normalized as $medicamento) {
            upsert_medicamento($medicamento);
        }

        $pdo->commit();

        return true;
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        throw $exception;
    }
}

function save_medicamento(array $medicamento): void
{
    ensure_data_setup();
    upsert_medicamento($medicamento);
    sync_alertas(load_medicamentos());
}

function delete_medicamento_by_id(int $id): bool
{
    if ($id <= 0) {
        return false;
    }

    ensure_data_setup();
    $stmt = db()->prepare('DELETE FROM medicamentos WHERE id = ?');
    $stmt->execute([$id]);

    $deleted = $stmt->rowCount() > 0;

    if ($deleted) {
        sync_alertas(load_medicamentos());
    }

    return $deleted;
}

function movimentacao_tipo_options(): array
{
    return ['ENTRADA', 'SAIDA'];
}

function normalize_movimentacao_tipo(string $tipo): string
{
    $tipo = strtoupper(trim($tipo));

    return in_array($tipo, movimentacao_tipo_options(), true) ? $tipo : 'ENTRADA';
}

function load_movimentacoes(?int $medicamentoId = null, int $limit = 100): array
{
    ensure_data_setup();
    $limit = max(1, min(300, $limit));
    $params = [];
    $where = '';

    if ($medicamentoId !== null && $medicamentoId > 0) {
        $where = 'WHERE me.medicamento_id = ?';
        $params[] = $medicamentoId;
    }

    $stmt = db()->prepare(
        "SELECT
            me.id,
            me.medicamento_id,
            m.nome AS medicamento,
            u.nome AS usuario,
            me.tipo,
            me.quantidade,
            me.motivo,
            me.observacao,
            me.created_at
        FROM movimentacoes_estoque me
        INNER JOIN medicamentos m ON m.id = me.medicamento_id
        INNER JOIN usuarios u ON u.id = me.usuario_id
        $where
        ORDER BY me.created_at DESC, me.id DESC
        LIMIT $limit"
    );
    $stmt->execute($params);
    $rows = $stmt->fetchAll();

    return is_array($rows) ? $rows : [];
}

function register_movimentacao(array $input, int $usuarioId): void
{
    ensure_data_setup();
    $medicamentoId = (int)($input['medicamento_id'] ?? 0);
    $tipo = normalize_movimentacao_tipo((string)($input['tipo'] ?? 'ENTRADA'));
    $quantidade = max(0, (int)($input['quantidade'] ?? 0));
    $motivo = trim((string)($input['motivo'] ?? ''));
    $observacao = trim((string)($input['observacao'] ?? ''));

    if ($medicamentoId <= 0 || $quantidade <= 0) {
        throw new InvalidArgumentException('Informe medicamento e quantidade validos.');
    }

    $pdo = db();
    $stmt = $pdo->prepare('SELECT estoque_atual, estoque_minimo, status FROM medicamentos WHERE id = ? LIMIT 1');
    $stmt->execute([$medicamentoId]);
    $medicamentoAtual = $stmt->fetch();

    if (!is_array($medicamentoAtual)) {
        throw new InvalidArgumentException('Medicamento nao encontrado.');
    }

    $estoqueAtual = (int)$medicamentoAtual['estoque_atual'];
    $delta = $tipo === 'SAIDA' ? -$quantidade : $quantidade;
    $novoEstoque = $estoqueAtual + $delta;

    if ($novoEstoque < 0) {
        throw new InvalidArgumentException('A saida informada e maior que o estoque atual.');
    }

    try {
        $pdo->beginTransaction();

        $novoStatus = (string)$medicamentoAtual['status'];

        if ($novoStatus !== 'INATIVO') {
            $novoStatus = $novoEstoque <= (int)$medicamentoAtual['estoque_minimo'] ? 'EM FALTA' : 'ATIVO';
        }

        $update = $pdo->prepare('UPDATE medicamentos SET estoque_atual = ?, status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?');
        $update->execute([$novoEstoque, $novoStatus, $medicamentoId]);

        $insert = $pdo->prepare(
            'INSERT INTO movimentacoes_estoque (medicamento_id, usuario_id, tipo, quantidade, motivo, observacao)
            VALUES (:medicamento_id, :usuario_id, :tipo, :quantidade, :motivo, :observacao)'
        );
        $insert->execute([
            'medicamento_id' => $medicamentoId,
            'usuario_id' => $usuarioId,
            'tipo' => $tipo,
            'quantidade' => $delta,
            'motivo' => nullable_string($motivo),
            'observacao' => nullable_string($observacao),
        ]);

        $pdo->commit();
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        throw $exception;
    }

    sync_alertas(load_medicamentos());
}

function average_daily_consumption(int $medicamentoId, int $days = 30): float
{
    ensure_data_setup();
    $days = max(1, min(365, $days));
    $stmt = db()->prepare(
        "SELECT COALESCE(SUM(ABS(quantidade)), 0)
        FROM movimentacoes_estoque
        WHERE medicamento_id = ?
            AND tipo = 'SAIDA'
            AND created_at >= DATE_SUB(NOW(), INTERVAL $days DAY)"
    );
    $stmt->execute([$medicamentoId]);
    $total = (float)$stmt->fetchColumn();

    return $total / $days;
}

function load_consumption_summary(int $days = 30, int $limit = 5): array
{
    ensure_data_setup();
    $days = max(1, min(365, $days));
    $limit = max(1, min(20, $limit));
    $stmt = db()->prepare(
        "SELECT
            m.id,
            m.nome,
            m.estoque_atual AS estoque,
            m.estoque_minimo,
            COALESCE(SUM(ABS(me.quantidade)), 0) AS total_saida
        FROM movimentacoes_estoque me
        INNER JOIN medicamentos m ON m.id = me.medicamento_id
        WHERE me.tipo = 'SAIDA'
            AND me.created_at >= DATE_SUB(NOW(), INTERVAL $days DAY)
        GROUP BY m.id, m.nome, m.estoque_atual, m.estoque_minimo
        ORDER BY total_saida DESC, m.nome ASC
        LIMIT $limit"
    );
    $stmt->execute();
    $rows = $stmt->fetchAll();

    return is_array($rows) ? $rows : [];
}

function estoque_inteligencia(array $medicamento): array
{
    $medicamento = normalize_medicamento($medicamento);
    $estoque = (int)$medicamento['estoque'];
    $minimo = (int)$medicamento['estoque_minimo'];
    $mediaDiaria = average_daily_consumption((int)$medicamento['id']);
    $diasAteFaltar = $mediaDiaria > 0 ? (int)floor($estoque / $mediaDiaria) : null;
    $sugestaoMinima = max(0, ($minimo * 2) - $estoque);
    $sugestaoConsumo = $mediaDiaria > 0 ? max(0, (int)ceil(($mediaDiaria * 30) + $minimo - $estoque)) : 0;
    $sugestaoReposicao = max($sugestaoMinima, $sugestaoConsumo);

    if ($estoque <= $minimo) {
        $status = 'Reposicao necessaria';
        $class = 'badge-warning';
    } elseif ($diasAteFaltar !== null && $diasAteFaltar <= 15) {
        $status = 'Risco de falta';
        $class = 'badge-warning';
    } elseif ($mediaDiaria <= 0) {
        $status = 'Sem consumo registrado';
        $class = 'badge-soft';
    } else {
        $status = 'Estoque previsto regular';
        $class = 'badge-success';
    }

    return [
        'media_diaria' => $mediaDiaria,
        'dias_ate_faltar' => $diasAteFaltar,
        'sugestao_reposicao' => $sugestaoReposicao,
        'status' => $status,
        'class' => $class,
    ];
}

function flash_set(string $type, string $message): void
{
    $_SESSION['_flash'] = ['type' => $type, 'message' => $message];
}

function flash_get(): ?array
{
    if (!isset($_SESSION['_flash'])) {
        return null;
    }

    $flash = $_SESSION['_flash'];
    unset($_SESSION['_flash']);

    return $flash;
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['_csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function csrf_is_valid($token): bool
{
    $sessionToken = $_SESSION['_csrf_token'] ?? '';

    return is_string($sessionToken)
        && is_string($token)
        && $sessionToken !== ''
        && hash_equals($sessionToken, $token);
}

function require_valid_csrf(): void
{
    if (csrf_is_valid($_POST['_csrf'] ?? null)) {
        return;
    }

    http_response_code(419);
    exit('Sessao expirada. Volte e tente novamente.');
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function user_can_manage_medicamentos(?array $user = null): bool
{
    $user ??= current_user();
    $role = $user['role'] ?? '';

    return in_array($role, ['Gestor', 'Farmaceutico'], true);
}

function user_can_manage_users(?array $user = null): bool
{
    $user ??= current_user();

    return ($user['role'] ?? '') === 'Gestor';
}

function require_medicamento_manager(): void
{
    if (user_can_manage_medicamentos()) {
        return;
    }

    flash_set('error', 'Seu perfil nao tem permissao para alterar medicamentos.');
    redirect('medicamentos.php');
}

function require_user_manager(): void
{
    if (user_can_manage_users()) {
        return;
    }

    flash_set('error', 'Seu perfil nao tem permissao para administrar usuarios.');
    redirect('dashboard.php');
}

function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

function require_login(): void
{
    if (current_user() === null) {
        redirect('login.php');
    }
}

function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function next_medicamento_id(array $medicamentos): int
{
    $ids = array_column($medicamentos, 'id');

    return empty($ids) ? 1 : max($ids) + 1;
}

function asset_path(string $file): string
{
    $file = ltrim($file, '/');
    $path = ASSETS_URL . '/' . $file;
    $fullPath = __DIR__ . '/../assets/' . $file;

    if (is_file($fullPath)) {
        return $path . '?v=' . filemtime($fullPath);
    }

    return $path;
}

function medicamento_status_options(): array
{
    return ['ATIVO', 'EM FALTA', 'INATIVO'];
}

function medicamento_categories(array $medicamentos): array
{
    $categories = array_unique(array_filter(array_map(
        static fn(array $medicamento): string => trim((string)$medicamento['categoria']),
        $medicamentos
    )));

    natcasesort($categories);

    return array_values($categories);
}

function sanitize_medicamento_input(array $input, int $id, ?array $existing = null): array
{
    $base = $existing ? normalize_medicamento($existing) : medicamento_defaults();

    return [
        'id' => $id,
        'nome' => trim((string)($input['nome'] ?? '')),
        'categoria' => trim((string)($input['categoria'] ?? $base['categoria'])) ?: 'Medicamento Geral',
        'principio_ativo' => trim((string)($input['principio_ativo'] ?? '')),
        'dosagem' => trim((string)($input['dosagem'] ?? '')),
        'apresentacao' => trim((string)($input['apresentacao'] ?? $base['apresentacao'])) ?: 'Comprimido',
        'fabricante' => trim((string)($input['fabricante'] ?? '')),
        'fornecedor' => trim((string)($input['fornecedor'] ?? '')),
        'lote' => trim((string)($input['lote'] ?? '')),
        'registro_anvisa' => trim((string)($input['registro_anvisa'] ?? '')),
        'validade' => trim((string)($input['validade'] ?? '')),
        'estoque' => max(0, (int)($input['estoque'] ?? 0)),
        'estoque_minimo' => max(0, (int)($input['estoque_minimo'] ?? 0)),
        'preco' => max(0, (float)str_replace(',', '.', (string)($input['preco'] ?? 0))),
        'status' => normalize_medicamento_status((string)($input['status'] ?? $base['status'])),
        'controlado' => !empty($input['controlado']),
        'uso_regular' => !empty($input['uso_regular']),
        'localizacao' => trim((string)($input['localizacao'] ?? '')),
        'descricao' => trim((string)($input['descricao'] ?? '')),
        'created_at' => $base['created_at'] ?? now_iso(),
        'updated_at' => now_iso(),
    ];
}

function find_medicamento_by_id(array $medicamentos, int $id): ?array
{
    foreach ($medicamentos as $medicamento) {
        if ((int)$medicamento['id'] === $id) {
            return normalize_medicamento($medicamento);
        }
    }

    return null;
}

function find_medicamento_index_by_id(array $medicamentos, int $id): ?int
{
    foreach ($medicamentos as $index => $medicamento) {
        if ((int)$medicamento['id'] === $id) {
            return $index;
        }
    }

    return null;
}

function format_date_br(?string $date): string
{
    if (!$date) {
        return '--';
    }

    $timestamp = strtotime($date);

    return $timestamp ? date('d/m/Y', $timestamp) : (string)$date;
}

function format_datetime_br(?string $date): string
{
    if (!$date) {
        return '--';
    }

    $timestamp = strtotime($date);

    return $timestamp ? date('d/m/Y H:i', $timestamp) : (string)$date;
}

function format_currency_br(float $value): string
{
    return 'R$ ' . number_format($value, 2, ',', '.');
}

function days_until(?string $date): ?int
{
    if (!$date) {
        return null;
    }

    try {
        $today = new DateTimeImmutable('today');
        $target = new DateTimeImmutable($date);
    } catch (Exception $exception) {
        return null;
    }

    return (int)$today->diff($target->setTime(0, 0))->format('%r%a');
}

function is_expired(?string $date): bool
{
    $days = days_until($date);

    return $days !== null && $days < 0;
}

function is_expiring_soon(?string $date, int $days = 90): bool
{
    $remaining = days_until($date);

    return $remaining !== null && $remaining >= 0 && $remaining <= $days;
}

function is_low_stock(array $medicamento): bool
{
    return (int)$medicamento['estoque'] <= (int)$medicamento['estoque_minimo']
        && $medicamento['status'] !== 'INATIVO';
}

function medicamento_priority(array $medicamento): int
{
    if (is_expired($medicamento['validade'])) {
        return 1;
    }

    if (is_low_stock($medicamento)) {
        return 2;
    }

    if (is_expiring_soon($medicamento['validade'])) {
        return 3;
    }

    if ($medicamento['status'] === 'EM FALTA') {
        return 4;
    }

    return 5;
}

function sort_medicamentos(array &$medicamentos): void
{
    usort($medicamentos, static function (array $left, array $right): int {
        $leftPriority = medicamento_priority($left);
        $rightPriority = medicamento_priority($right);

        if ($leftPriority !== $rightPriority) {
            return $leftPriority <=> $rightPriority;
        }

        $leftDate = strtotime($left['validade'] ?: '2999-12-31') ?: strtotime('2999-12-31');
        $rightDate = strtotime($right['validade'] ?: '2999-12-31') ?: strtotime('2999-12-31');

        if ($leftDate !== $rightDate) {
            return $leftDate <=> $rightDate;
        }

        return strcasecmp($left['nome'], $right['nome']);
    });
}

function filter_medicamentos(array $medicamentos, array $filters): array
{
    $search = trim((string)($filters['q'] ?? ''));
    $status = strtoupper(trim((string)($filters['status'] ?? '')));
    $categoria = trim((string)($filters['categoria'] ?? ''));
    $risco = trim((string)($filters['risco'] ?? ''));

    $filtered = array_filter($medicamentos, static function (array $medicamento) use ($search, $status, $categoria, $risco): bool {
        if ($search !== '') {
            $haystack = implode(' ', [
                $medicamento['nome'],
                $medicamento['principio_ativo'],
                $medicamento['categoria'],
                $medicamento['fabricante'],
                $medicamento['fornecedor'],
                $medicamento['lote'],
                $medicamento['localizacao'],
            ]);

            if (stripos($haystack, $search) === false) {
                return false;
            }
        }

        if ($status !== '' && $medicamento['status'] !== $status) {
            return false;
        }

        if ($categoria !== '' && $medicamento['categoria'] !== $categoria) {
            return false;
        }

        if ($risco === 'baixo_estoque' && !is_low_stock($medicamento)) {
            return false;
        }

        if ($risco === 'vencendo' && !is_expiring_soon($medicamento['validade'])) {
            return false;
        }

        if ($risco === 'vencido' && !is_expired($medicamento['validade'])) {
            return false;
        }

        if ($risco === 'controlado' && !$medicamento['controlado']) {
            return false;
        }

        if ($risco === 'uso_regular' && !$medicamento['uso_regular']) {
            return false;
        }

        return true;
    });

    $result = array_values($filtered);
    sort_medicamentos($result);

    return $result;
}

function dashboard_stats(array $medicamentos): array
{
    $stats = [
        'total' => count($medicamentos),
        'ativos' => 0,
        'baixo_estoque' => 0,
        'vencendo' => 0,
        'controlados' => 0,
        'estoque_total' => 0,
        'valor_estoque' => 0.0,
    ];

    foreach ($medicamentos as $medicamento) {
        if ($medicamento['status'] === 'ATIVO') {
            $stats['ativos']++;
        }

        if (is_low_stock($medicamento)) {
            $stats['baixo_estoque']++;
        }

        if (is_expiring_soon($medicamento['validade'])) {
            $stats['vencendo']++;
        }

        if ($medicamento['controlado']) {
            $stats['controlados']++;
        }

        $stats['estoque_total'] += (int)$medicamento['estoque'];
        $stats['valor_estoque'] += (float)$medicamento['estoque'] * (float)$medicamento['preco'];
    }

    return $stats;
}

function medicamento_alert_rows(array $medicamentos): array
{
    $rows = [];

    foreach ($medicamentos as $medicamento) {
        if (is_expired($medicamento['validade'])) {
            $rows[] = [
                'medicamento_id' => (int)$medicamento['id'],
                'tipo' => 'VENCIDO',
                'mensagem' => $medicamento['nome'] . ' esta vencido.',
            ];
        } elseif (is_expiring_soon($medicamento['validade'])) {
            $days = days_until($medicamento['validade']);
            $rows[] = [
                'medicamento_id' => (int)$medicamento['id'],
                'tipo' => 'VALIDADE',
                'mensagem' => $medicamento['nome'] . ' vence em ' . (int)$days . ' dias.',
            ];
        }

        if (is_low_stock($medicamento)) {
            $rows[] = [
                'medicamento_id' => (int)$medicamento['id'],
                'tipo' => 'ESTOQUE',
                'mensagem' => $medicamento['nome'] . ' esta abaixo do estoque minimo.',
            ];
        }

        if ($medicamento['controlado']) {
            $rows[] = [
                'medicamento_id' => (int)$medicamento['id'],
                'tipo' => 'CONTROLADO',
                'mensagem' => $medicamento['nome'] . ' exige acompanhamento especial.',
            ];
        }
    }

    return $rows;
}

function sync_alertas(array $medicamentos): void
{
    ensure_data_setup();
    $pdo = db();
    $rows = medicamento_alert_rows($medicamentos);

    try {
        $pdo->beginTransaction();
        $pdo->exec('DELETE FROM alertas WHERE resolvido = 0');

        if (!empty($rows)) {
            $stmt = $pdo->prepare(
                'INSERT INTO alertas (medicamento_id, tipo, mensagem)
                VALUES (:medicamento_id, :tipo, :mensagem)'
            );

            foreach ($rows as $row) {
                $stmt->execute($row);
            }
        }

        $pdo->commit();
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        throw $exception;
    }
}

function medicamento_status_badge(string $status): string
{
    return match ($status) {
        'ATIVO' => 'badge-success',
        'EM FALTA' => 'badge-warning',
        'INATIVO' => 'badge-neutral',
        default => 'badge-neutral',
    };
}

function medicamento_risk_labels(array $medicamento): array
{
    $labels = [];
    $days = days_until($medicamento['validade']);

    if (is_expired($medicamento['validade'])) {
        $labels[] = ['class' => 'badge-danger', 'text' => 'Vencido'];
    } elseif (is_expiring_soon($medicamento['validade']) && $days !== null) {
        $labels[] = ['class' => 'badge-warning', 'text' => 'Vence em ' . $days . ' dias'];
    }

    if (is_low_stock($medicamento)) {
        $labels[] = ['class' => 'badge-warning', 'text' => 'Baixo estoque'];
    }

    if ($medicamento['controlado']) {
        $labels[] = ['class' => 'badge-info', 'text' => 'Controlado'];
    }

    if ($medicamento['uso_regular']) {
        $labels[] = ['class' => 'badge-success', 'text' => 'Uso regular'];
    }

    if (empty($labels)) {
        $labels[] = ['class' => 'badge-soft', 'text' => 'Sem alerta'];
    }

    return $labels;
}
