<?php

require_once "../config/conexao.php";
require_once "../includes/funcoes.php";

$planetaId = idDaUrl();

if ($planetaId === null) {
    definirMensagemFlash("erro", "Planeta não identificado.");
    redirecionar("listar.php");
}

$consultaPlaneta = $pdo->prepare(
    "SELECT id, nome, sistema, classe, capacidade_visitantes, descricao
     FROM planetas WHERE id = :id"
);
$consultaPlaneta->bindValue(":id", $planetaId, PDO::PARAM_INT);
$consultaPlaneta->execute();
$planeta = $consultaPlaneta->fetch();

if ($planeta === false) {
    definirMensagemFlash("erro", "Planeta não encontrado.");
    redirecionar("listar.php");
}

$dadosPlaneta = [
    "nome" => $planeta["nome"],
    "sistema" => $planeta["sistema"],
    "classe" => $planeta["classe"],
    "capacidade" => (int) $planeta["capacidade_visitantes"],
    "descricao" => $planeta["descricao"],
];
$erros = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $capacidade = filter_input(INPUT_POST, "capacidade", FILTER_VALIDATE_INT);
    $dadosPlaneta = [
        "nome" => trim((string) ($_POST["nome"] ?? "")),
        "sistema" => trim((string) ($_POST["sistema"] ?? "")),
        "classe" => trim((string) ($_POST["classe"] ?? "")),
        "capacidade" => $capacidade === false || $capacidade === null ? "" : $capacidade,
        "descricao" => trim((string) ($_POST["descricao"] ?? "")),
    ];

    if (!tokenCsrfValido()) {
        $erros[] = "Não foi possível validar o formulário. Tente novamente.";
    } else {
        $erros = validarDadosPlaneta($dadosPlaneta);
    }

    if ($erros === []) {
        try {
            $comando = $pdo->prepare(
                "UPDATE planetas
                 SET nome = :nome, sistema = :sistema, classe = :classe,
                     capacidade_visitantes = :capacidade, descricao = :descricao
                 WHERE id = :id"
            );
            $comando->bindValue(":nome", $dadosPlaneta["nome"], PDO::PARAM_STR);
            $comando->bindValue(":sistema", $dadosPlaneta["sistema"], PDO::PARAM_STR);
            $comando->bindValue(":classe", $dadosPlaneta["classe"], PDO::PARAM_STR);
            $comando->bindValue(":capacidade", $dadosPlaneta["capacidade"], PDO::PARAM_INT);
            $comando->bindValue(":descricao", $dadosPlaneta["descricao"], PDO::PARAM_STR);
            $comando->bindValue(":id", $planetaId, PDO::PARAM_INT);
            $comando->execute();

            definirMensagemFlash("sucesso", "Dados do planeta atualizados.");
            redirecionar("listar.php");
        } catch (PDOException $erro) {
            $erros[] = $erro->getCode() === "23000"
                ? "Já existe um planeta com esse nome neste sistema."
                : "Não foi possível atualizar o planeta. Tente novamente.";
        }
    }
}

$tituloPagina = "Editar planeta — UIC";
$prefixo = "../";
$paginaAtual = "planetas";
require_once "../includes/cabecalho.php";
?>
<section class="content-page container">
    <div class="content-header"><div><p class="eyebrow">Destinos de missão</p><h1>Editar planeta</h1><p>Ajuste as informações de <?= escapar($planeta["nome"]) ?>.</p></div></div>
    <form class="form-card" method="post" novalidate>
        <?= campoCsrf() ?>
        <?php if ($erros !== []): ?><ul class="errors"><?php foreach ($erros as $erro): ?><li><?= escapar($erro) ?></li><?php endforeach; ?></ul><?php endif; ?>
        <?php require "formulario.php"; ?>
        <div class="form-actions"><button class="button primary" type="submit">Salvar alterações</button><a class="button neutral" href="listar.php">Cancelar</a></div>
    </form>
</section>
<?php require_once "../includes/rodape.php"; ?>
