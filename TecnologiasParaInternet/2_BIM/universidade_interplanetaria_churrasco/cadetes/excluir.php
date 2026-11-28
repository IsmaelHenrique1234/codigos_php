<?php

require_once "../config/conexao.php";
require_once "../includes/funcoes.php";

$cadeteId = idDaUrl();

if ($cadeteId === null) {
    definirMensagemFlash("erro", "Cadete não identificado.");
    redirecionar("listar.php");
}

$consultaCadete = $pdo->prepare("SELECT id, nome, email FROM cadetes WHERE id = :id");
$consultaCadete->bindValue(":id", $cadeteId, PDO::PARAM_INT);
$consultaCadete->execute();
$cadete = $consultaCadete->fetch();

if ($cadete === false) {
    definirMensagemFlash("erro", "Cadete não encontrado.");
    redirecionar("listar.php");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!tokenCsrfValido()) {
        definirMensagemFlash("erro", "Não foi possível validar a exclusão.");
        redirecionar("listar.php");
    }

    $comando = $pdo->prepare("DELETE FROM cadetes WHERE id = :id");
    $comando->bindValue(":id", $cadeteId, PDO::PARAM_INT);
    $comando->execute();

    definirMensagemFlash("sucesso", "Cadete excluído da missão.");
    redirecionar("listar.php");
}

$tituloPagina = "Excluir cadete — UIC";
$prefixo = "../";
$paginaAtual = "cadetes";
require_once "../includes/cabecalho.php";
?>
<section class="content-page container confirmation">
    <p class="eyebrow">Excluir registro</p>
    <h1>Remover <?= escapar($cadete["nome"]) ?>?</h1>
    <p>O cadete <strong><?= escapar($cadete["email"]) ?></strong> será removido permanentemente do sistema.</p>
    <form class="form-card" method="post">
        <?= campoCsrf() ?>
        <div class="form-actions"><button class="button danger" type="submit">Confirmar exclusão</button><a class="button neutral" href="listar.php">Cancelar</a></div>
    </form>
</section>
<?php require_once "../includes/rodape.php"; ?>
