<?php

require_once "../config/conexao.php";
require_once "../includes/funcoes.php";

$planetaId = idDaUrl();

if ($planetaId === null) {
    definirMensagemFlash("erro", "Planeta não identificado.");
    redirecionar("listar.php");
}

$consultaPlaneta = $pdo->prepare("SELECT id, nome, sistema FROM planetas WHERE id = :id");
$consultaPlaneta->bindValue(":id", $planetaId, PDO::PARAM_INT);
$consultaPlaneta->execute();
$planeta = $consultaPlaneta->fetch();

if ($planeta === false) {
    definirMensagemFlash("erro", "Planeta não encontrado.");
    redirecionar("listar.php");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!tokenCsrfValido()) {
        definirMensagemFlash("erro", "Não foi possível validar a exclusão.");
        redirecionar("listar.php");
    }

    try {
        $comando = $pdo->prepare("DELETE FROM planetas WHERE id = :id");
        $comando->bindValue(":id", $planetaId, PDO::PARAM_INT);
        $comando->execute();
        definirMensagemFlash("sucesso", "Planeta anfitrião excluído.");
    } catch (PDOException $erro) {
        $mensagem = $erro->getCode() === "23000"
            ? "Este planeta possui cadetes vinculados. Transfira-os ou exclua-os antes de remover o planeta."
            : "Não foi possível excluir o planeta. Tente novamente.";
        definirMensagemFlash("erro", $mensagem);
    }

    redirecionar("listar.php");
}

$tituloPagina = "Excluir planeta — UIC";
$prefixo = "../";
$paginaAtual = "planetas";
require_once "../includes/cabecalho.php";
?>
<section class="content-page container confirmation">
    <p class="eyebrow">Excluir registro</p>
    <h1>Remover <?= escapar($planeta["nome"]) ?>?</h1>
    <p>O planeta do sistema <strong><?= escapar($planeta["sistema"]) ?></strong> será removido se não houver cadetes vinculados a ele.</p>
    <form class="form-card" method="post">
        <?= campoCsrf() ?>
        <div class="form-actions"><button class="button danger" type="submit">Confirmar exclusão</button><a class="button neutral" href="listar.php">Cancelar</a></div>
    </form>
</section>
<?php require_once "../includes/rodape.php"; ?>
