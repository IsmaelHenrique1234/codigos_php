<?php
/*
 * Planejamento
 * O POST traz nome, categoria, preco e quantidade. Todos são obrigatórios
 * e os quatro valores originais permanecem no formulário em caso de erro.
 * Nome e categoria devem conter texto após a limpeza dos espaços.
 * O preço vira um decimal positivo com ponto e até duas casas.
 * A quantidade vira um inteiro maior ou igual a zero.
 * Somente após validar tudo, abrir a conexão PDO e vincular os parâmetros
 * :nome, :categoria, :preco e :quantidade. O banco gera o id.
 */
function escapar(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$campos = ['nome' => '', 'categoria' => '', 'preco' => '', 'quantidade' => ''];
$erros = [];
$sucesso = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($campos as $campo => $valor) {
        $campos[$campo] = is_string($_POST[$campo] ?? null) ? $_POST[$campo] : '';
    }

    $textos = [];
    foreach (['nome' => 150, 'categoria' => 100] as $campo => $limite) {
        $texto = preg_replace('/\s+/u', ' ', $campos[$campo]);
        $textos[$campo] = trim($texto ?? '');
        if ($textos[$campo] === '' || mb_strlen($textos[$campo], 'UTF-8') > $limite) {
            $erros[] = ucfirst($campo) . " deve conter entre 1 e $limite caracteres.";
        }
    }

    $preco = str_replace(',', '.', trim($campos['preco']));
    if (!preg_match('/^[0-9]+(?:\.[0-9]{1,2})?$/D', $preco)
        || strlen(ltrim(explode('.', $preco)[0], '0')) > 8
        || !preg_match('/[1-9]/', $preco)) {
        $erros[] = 'Informe um preço entre 0,01 e 99999999,99, sem separador de milhar.';
    }

    $estoque = trim($campos['quantidade']);
    $digitos = ltrim($estoque, '0');
    if (!ctype_digit($estoque) || strlen($digitos) > 10
        || (strlen($digitos) === 10 && strcmp($digitos, '2147483647') > 0)) {
        $erros[] = 'A quantidade deve ser um número inteiro entre 0 e 2147483647.';
    }

    if (!$erros) {
        try {
            // Ajuste a porta e as credenciais conforme a instalação do MySQL.
            $pdo = new PDO('mysql:host=127.0.0.1;port=3307;dbname=loja_produtos;charset=utf8mb4', 'root', '', [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
            $comando = $pdo->prepare('INSERT INTO produtos (nome, categoria, preco, quantidade)
                VALUES (:nome, :categoria, :preco, :quantidade)');
            $comando->bindValue(':nome', $textos['nome'], PDO::PARAM_STR);
            $comando->bindValue(':categoria', $textos['categoria'], PDO::PARAM_STR);
            $comando->bindValue(':preco', $preco, PDO::PARAM_STR);
            $comando->bindValue(':quantidade', (int) $estoque, PDO::PARAM_INT);
            $comando->execute();
            $sucesso = true;
            $campos = array_fill_keys(array_keys($campos), '');
        } catch (PDOException $e) {
            $erros[] = 'Falha ao salvar o produto. Confira a conexão e a tabela do banco.';
        }
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cadastro de produtos</title>
    <style>
        body { font: 1rem/1.5 Roboto, Arial, sans-serif; color: #183431; margin: 2rem auto; max-width: 32rem; padding: 0 1rem; }
        form, label { display: grid; gap: .35rem; }
        form { gap: 1rem; }
        input, button { padding: .65rem; font: inherit; }
        button { background: #215952; color: white; border: 0; cursor: pointer; }
        [role=alert] { color: #952d23; }
    </style>
</head>
<body>
<main>
    <h1>Cadastro de produtos</h1>
    <?php if ($erros): ?>
        <ul role="alert">
            <?php foreach ($erros as $erro): ?>
                <li><?= escapar($erro) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php elseif ($sucesso): ?>
        <p role="status">Produto cadastrado com sucesso!</p>
    <?php endif; ?>
    <form method="post">
        <label>Nome do produto <input name="nome" value="<?= escapar($campos['nome']) ?>"></label>
        <label>Categoria <input name="categoria" value="<?= escapar($campos['categoria']) ?>"></label>
        <label>Preço (R$) <input name="preco" inputmode="decimal" placeholder="250,00" value="<?= escapar($campos['preco']) ?>"></label>
        <label>Quantidade em estoque <input name="quantidade" inputmode="numeric" value="<?= escapar($campos['quantidade']) ?>"></label>
        <button type="submit">Cadastrar produto</button>
    </form>
</main>
</body>
</html>
