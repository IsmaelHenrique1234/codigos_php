<?php

require_once "../config/conexao.php";
require_once "../includes/funcoes.php";

$dadosCadete = ["nome" => "", "email" => "", "curso" => "", "status" => "Ativo", "planeta_id" => 0];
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
                "INSERT INTO cadetes (nome, email, curso, status, planeta_id)
                 VALUES (:nome, :email, :curso, :status, :planeta_id)"
            );
            $comando->bindValue(":nome", $dadosCadete["nome"], PDO::PARAM_STR);
            $comando->bindValue(":email", $dadosCadete["email"], PDO::PARAM_STR);
            $comando->bindValue(":curso", $dadosCadete["curso"], PDO::PARAM_STR);
            $comando->bindValue(":status", $dadosCadete["status"], PDO::PARAM_STR);
            $comando->bindValue(":planeta_id", $dadosCadete["planeta_id"], PDO::PARAM_INT);
            $comando->execute();

            definirMensagemFlash("sucesso", "Cadete cadastrado com sucesso.");
            redirecionar("listar.php");
        } catch (PDOException $erro) {
            $erros[] = $erro->getCode() === "23000"
                ? "Já existe um cadete cadastrado com este e-mail."
                : "Não foi possível cadastrar o cadete. Tente novamente.";
        }
    }
}

$tituloPagina = "Cadastrar cadete — UIC";
$prefixo = "../";
$paginaAtual = "cadetes";
require_once "../includes/cabecalho.php";
?>
<section class="content-page container">
    <div class="content-header"><div><p class="eyebrow">Secretaria de cadetes</p><h1>Novo cadete</h1><p>O cadete será vinculado a um planeta anfitrião para suas missões práticas.</p></div></div>
    <form class="form-card" method="post" novalidate>
        <?= campoCsrf() ?>
        <?php if ($erros !== []): ?><ul class="errors"><?php foreach ($erros as $erro): ?><li><?= escapar($erro) ?></li><?php endforeach; ?></ul><?php endif; ?>
        <?php require "formulario.php"; ?>
        <div class="form-actions"><button class="button primary" type="submit">Cadastrar cadete</button><a class="button neutral" href="listar.php">Cancelar</a></div>
    </form>
</section>
<?php require_once "../includes/rodape.php"; ?>
