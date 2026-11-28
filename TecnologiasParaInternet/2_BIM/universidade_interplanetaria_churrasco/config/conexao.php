<?php
$local = is_file(__DIR__ . '/local.php') ? require __DIR__ . '/local.php' : [];
function opcaoBanco(string $chave, string $padrao, array $local): string
{
    $valor = getenv('DB_' . $chave);
    return $valor === false ? ($local[$chave] ?? $padrao) : $valor;
}
$host = opcaoBanco('HOST', '127.0.0.1', $local);
$porta = opcaoBanco('PORT', '3306', $local);
$banco = opcaoBanco('NAME', 'uic_prova_final', $local);
try {
    $pdo = new PDO("mysql:host={$host};port={$porta};dbname={$banco};charset=utf8mb4",
        opcaoBanco('USER', 'root', $local), opcaoBanco('PASSWORD', '', $local),
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_EMULATE_PREPARES => false, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
} catch (PDOException $erro) {
    http_response_code(503);
    exit('Banco indisponível. Confira a instalação e os dados de conexão no README.');
}
