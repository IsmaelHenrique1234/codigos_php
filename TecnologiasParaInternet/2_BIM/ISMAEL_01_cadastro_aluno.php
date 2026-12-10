<?php
// Receber e preservar nome, curso e idade. Validar nome preenchido e idade inteira positiva antes de exibir o resumo.
function campo(string $nome): string
{
    $valor = $_POST[$nome] ?? '';
    return is_string($valor) ? $valor : '';
}

function h(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$enviado = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
$erro = '';
$nome = campo('nome');
$curso = campo('curso');
$idade = campo('idade');

if ($enviado) {
    $anos = filter_var(trim($idade), FILTER_VALIDATE_INT);
    if (trim($nome) === '' || $anos === false || $anos <= 0) {
        $erro = 'Dados inválidos. Informe o nome do aluno e uma idade inteira maior que zero.';
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cadastro de aluno</title>
    <style>
        body { font: 1rem/1.5 system-ui, sans-serif; max-width: 34rem; margin: 2rem auto; padding: 0 1rem; color: #183047; }
        form { display: grid; gap: .8rem; }
        label { display: grid; gap: .25rem; }
        input, select, button { font: inherit; padding: .5rem; }
        button { background: #174b65; color: white; border: 0; cursor: pointer; }
        dt { font-weight: bold; }
        dd { margin: 0 0 .5rem; overflow-wrap: anywhere; }
        [role="alert"] { color: #92252a; }
    </style>
</head>
<body>
<main>
    <h1>Cadastro de aluno</h1>
    <form method="post">
        <label>Nome do aluno
            <input type="text" name="nome" value="<?= h($nome) ?>">
        </label>
        <label>Curso
            <input type="text" name="curso" value="<?= h($curso) ?>">
        </label>
        <label>Idade
            <input type="text" name="idade" inputmode="numeric" value="<?= h($idade) ?>">
        </label>
        <button type="submit">Exibir cadastro</button>
    </form>
    <?php if ($erro !== ''): ?>
        <p role="alert"><?= h($erro) ?></p>
    <?php elseif ($enviado): ?>
        <h2>Resumo</h2>
        <dl>
            <dt>Nome</dt><dd><?= h($nome) ?></dd>
            <dt>Curso</dt><dd><?= h($curso) ?></dd>
            <dt>Idade</dt><dd><?= $anos ?></dd>
        </dl>
    <?php endif; ?>
</main>
</body>
</html>
