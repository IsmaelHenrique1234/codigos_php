<?php

require_once "../config/conexao.php";
require_once "../includes/funcoes.php";

$cadeteId = idDaUrl();

if ($cadeteId === null) {
    definirMensagemFlash("erro", "Cadete não identificado.");
    redirecionar("listar.php");
}

$consultaCadete = $pdo->prepare("SELECT id, nome, email, curso, status, planeta_id FROM cadetes WHERE id = :id");
$consultaCadete->bindValue(":id", $cadeteId, PDO::PARAM_INT);
$consultaCadete->execute();
$cadete = $consultaCadete->fetch();

if ($cadete === false) {
    definirMensagemFlash("erro", "Cadete não encontrado.");
    redirecionar("listar.php");
}

$dadosCadete = [
    "nome" => $cadete["nome"],
    "email" => $cadete["email"],
    "curso" => $cadete["curso"],
    "status" => $cadete["status"],
    "planeta_id" => (int) $cadete["planeta_id"],
];
$erros = [];
$planetas = buscarPlanetas($pdo);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $planetaId = filter_input(INPUT_POST, "planeta_id", FILTER_VALIDATE_INT);
    $dadosCadete = [
        "nome" => trim((string) ($_POST["nome"] ?? "")),
        "email" => trim((string) ($_POST["email"] ?? "")),
        "curso" => (string) ($_POST["curso"] ?? ""),
        "status" => (string) ($_POST["status"] ?? ""),
        "planeta_id" => $planetaId === false || $planetaId === null ? 0 : $planetaId,
    ];

    if (!tokenCsrfValido()) {
        $erros[] = "Não foi possível validar o formulário. Tente novamente.";
    } else {
        $erros = validarDadosCadete($pdo, $dadosCadete);
    }

    if ($erros === []) {
        try {
            $comando = $pdo->prepare(
                "UPDATE cadetes
                 SET nome = :nome, email = :email, curso = :curso,
                     status = :status, planeta_id = :planeta_id
                 WHERE id = :id"
            );
            $comando->bindValue(":nome", $dadosCadete["nome"], PDO::PARAM_STR);
            $comando->bindValue(":email", $dadosCadete["email"], PDO::PARAM_STR);
            $comando->bindValue(":curso", $dadosCadete["curso"], PDO::PARAM_STR);
            $comando->bindValue(":status", $dadosCadete["status"], PDO::PARAM_STR);
            $comando->bindValue(":planeta_id", $dadosCadete["planeta_id"], PDO::PARAM_INT);
            $comando->bindValue(":id", $cadeteId, PDO::PARAM_INT);
            $comando->execute();

            definirMensagemFlash("sucesso", "Dados do cadete atualizados.");
            redirecionar("listar.php");
        } catch (PDOException $erro) {
            $erros[] = $erro->getCode() === "23000"
                ? "Já existe outro cadete cadastrado com este e-mail."
                : "Não foi possível atualizar o cadete. Tente novamente.";
        }
    }
}

$tituloPagina = "Editar cadete — UIC";
$prefixo = "../";
$paginaAtual = "cadetes";
require_once "../includes/cabecalho.php";
?>
<section class="content-page container">
    <div class="content-header"><div><p class="eyebrow">Secretaria de cadetes</p><h1>Editar cadete</h1><p>Atualize a rota acadêmica de <?= escapar($cadete["nome"]) ?>.</p></div></div>
    <form class="form-card" method="post" novalidate>
        <?= campoCsrf() ?>
        <?php if ($erros !== []): ?><ul class="errors"><?php foreach ($erros as $erro): ?><li><?= escapar($erro) ?></li><?php endforeach; ?></ul><?php endif; ?>
        <?php require "formulario.php"; ?>
        <div class="form-actions"><button class="button primary" type="submit">Salvar alterações</button><a class="button neutral" href="listar.php">Cancelar</a></div>
    </form>
</section>
<?php require_once "../includes/rodape.php"; ?>
