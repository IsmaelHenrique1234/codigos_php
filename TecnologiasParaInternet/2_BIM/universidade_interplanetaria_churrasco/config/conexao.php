<?php

$host = getenv("DB_HOST") ?: "localhost";
$banco = getenv("DB_NAME") ?: "universidade_interplanetaria_churrasco";
$usuario = getenv("DB_USER") ?: "root";
$senha = getenv("DB_PASSWORD") ?: "root";
$porta = getenv("DB_PORT") ?: "3307";

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$banco};port={$porta};charset=utf8mb4",
        $usuario,
        $senha,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $erro) {
    http_response_code(500);
    exit("Não foi possível conectar ao banco de dados. Confira a configuração em config/conexao.php.");
}
