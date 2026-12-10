<?php
// Preservar cliente, produto, preço, quantidade e tipo. Validar os textos, o preço em reais, a quantidade inteira e o tipo antes de calcular. Aplicar a faixa do subtotal e somar o adicional premium. Arredondar o desconto ao centavo antes de obter o total.
function campo(string $nome): string
{
    $valor = $_POST[$nome] ?? '';
    return is_string($valor) ? $valor : '';
}

function h(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function moeda(float $valor): string
{
    return 'R$ ' . number_format($valor, 2, ',', '.');
}

$enviado = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
$erro = '';
$cliente = campo('cliente');
$produto = campo('produto');
$preco = campo('preco');
$quantidade = campo('quantidade');
$tipo = $enviado ? campo('tipo') : 'comum';

if ($enviado) {
    $valor = str_replace(',', '.', trim($preco));
    $unidades = filter_var(trim($quantidade), FILTER_VALIDATE_INT);
    if (trim($cliente) === '' || trim($produto) === ''
        || !preg_match('/^[0-9]+(?:\.[0-9]{1,2})?$/D', $valor) || (float) $valor <= 0
        || $unidades === false || $unidades <= 0 || !in_array($tipo, ['comum', 'premium'], true)) {
        $erro = 'Dados inválidos. Informe cliente, produto, preço positivo com até duas casas decimais, quantidade inteira positiva e tipo de cliente.';
    } else {
        $subtotal = round((float) $valor * $unidades, 2);
        if ($subtotal >= 500) {
            $percentual = 10;
        } elseif ($subtotal >= 200) {
            $percentual = 5;
        } else {
            $percentual = 0;
        }
        if ($tipo === 'premium') {
            $percentual += 2;
        }
        $desconto = round($subtotal * ($percentual / 100), 2);
        $total = $subtotal - $desconto;
        if (!is_finite($total)) {
            $erro = 'Valor do pedido muito alto.';
        }
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Simulador de pedido</title>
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
    <h1>Simulador de pedido</h1>
    <form method="post">
        <label>Nome do cliente
            <input type="text" name="cliente" value="<?= h($cliente) ?>">
        </label>
        <label>Produto
            <input type="text" name="produto" value="<?= h($produto) ?>">
        </label>
        <label>Preço unitário (R$)
            <input type="text" name="preco" inputmode="decimal" value="<?= h($preco) ?>">
        </label>
        <label>Quantidade
            <input type="text" name="quantidade" inputmode="numeric" value="<?= h($quantidade) ?>">
        </label>
        <label>Tipo de cliente
            <select name="tipo">
                <option value="comum" <?= $tipo === 'comum' ? 'selected' : '' ?>>Comum</option>
                <option value="premium" <?= $tipo === 'premium' ? 'selected' : '' ?>>Premium</option>
            </select>
        </label>
        <button type="submit">Simular pedido</button>
    </form>
    <?php if ($erro !== ''): ?>
        <p role="alert"><?= h($erro) ?></p>
    <?php elseif ($enviado): ?>
        <h2>Resumo</h2>
        <dl>
            <dt>Cliente</dt><dd><?= h($cliente) ?></dd>
            <dt>Produto</dt><dd><?= h($produto) ?></dd>
            <dt>Preço unitário</dt><dd><?= moeda((float) $valor) ?></dd>
            <dt>Quantidade</dt><dd><?= $unidades ?></dd>
            <dt>Subtotal</dt><dd><?= moeda($subtotal) ?></dd>
            <dt>Desconto total</dt><dd><?= $percentual . '%' ?></dd>
            <dt>Valor do desconto</dt><dd><?= moeda($desconto) ?></dd>
            <dt>Total a pagar</dt><dd><?= moeda($total) ?></dd>
        </dl>
    <?php endif; ?>
</main>
</body>
</html>
