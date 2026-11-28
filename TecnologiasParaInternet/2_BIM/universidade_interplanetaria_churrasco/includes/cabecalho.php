<?php

$tituloPagina = $tituloPagina ?? "Universidade Interplanetária do Churrasco";
$prefixo = $prefixo ?? "";
$paginaAtual = $paginaAtual ?? "";
$mensagemFlash = obterMensagemFlash();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Universidade Interplanetária do Churrasco — ensino galáctico, brasa quântica e ciência do sabor.">
    <title><?= escapar($tituloPagina) ?></title>
    <link rel="stylesheet" href="<?= escapar($prefixo) ?>assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container navigation">
            <a class="brand" href="<?= escapar($prefixo) ?>index.php" aria-label="Página inicial">
                <span class="brand-mark">✦</span>
                <span>UIC <small>Universidade Interplanetária do Churrasco</small></span>
            </a>
            <nav aria-label="Navegação principal">
                <a class="<?= $paginaAtual === "inicio" ? "active" : "" ?>" href="<?= escapar($prefixo) ?>index.php">Início</a>
                <a class="<?= $paginaAtual === "sobre" ? "active" : "" ?>" href="<?= escapar($prefixo) ?>sobre.php">Institucional</a>
                <a class="<?= $paginaAtual === "cadetes" ? "active" : "" ?>" href="<?= escapar($prefixo) ?>cadetes/listar.php">Cadetes</a>
                <a class="<?= $paginaAtual === "planetas" ? "active" : "" ?>" href="<?= escapar($prefixo) ?>planetas/listar.php">Planetas</a>
            </nav>
        </div>
    </header>
    <main>
        <?php if ($mensagemFlash !== null): ?>
            <div class="container flash <?= escapar($mensagemFlash["tipo"]) ?>" role="status">
                <?= escapar($mensagemFlash["texto"]) ?>
            </div>
        <?php endif; ?>
