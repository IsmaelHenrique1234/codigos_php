<?php
// Preservar nome e notas como texto. Normalizar vírgulas e validar as duas notas de 0 a 10 antes de calcular. Avaliar primeiro o limite 7, depois o limite 4.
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
$nota1 = campo('nota1');
$nota2 = campo('nota2');

if ($enviado) {
    $primeira = str_replace(',', '.', trim($nota1));
    $segunda = str_replace(',', '.', trim($nota2));
    if (!is_numeric($primeira) || !is_numeric($segunda)
        || $primeira < 0 || $primeira > 10 || $segunda < 0 || $segunda > 10) {
        $erro = 'Nota inválida. Informe duas notas entre 0 e 10.';
    } else {
        $media = ((float) $primeira + (float) $segunda) / 2;
        if ($media >= 7) {
            $situacao = 'APROVADO';
        } elseif ($media >= 4) {
            $situacao = 'RECUPERAÇÃO';
        } else {
            $situacao = 'REPROVADO';
        }
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Calculadora de média</title>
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
    <h1>Calculadora de média</h1>
    <form method="post">
        <label>Nome do aluno
            <input type="text" name="nome" value="<?= h($nome) ?>">
        </label>
        <label>Primeira nota
            <input type="text" name="nota1" inputmode="decimal" value="<?= h($nota1) ?>">
        </label>
        <label>Segunda nota
            <input type="text" name="nota2" inputmode="decimal" value="<?= h($nota2) ?>">
        </label>
        <button type="submit">Calcular média</button>
    </form>
    <?php if ($erro !== ''): ?>
        <p role="alert"><?= h($erro) ?></p>
    <?php elseif ($enviado): ?>
        <h2>Resumo</h2>
        <dl>
            <dt>Aluno</dt><dd><?= h($nome) ?></dd>
            <dt>Média</dt><dd><?= number_format($media, 2, ',', '.') ?></dd>
            <dt>Situação</dt><dd><?= $situacao ?></dd>
        </dl>
    <?php endif; ?>
</main>
</body>
</html>
