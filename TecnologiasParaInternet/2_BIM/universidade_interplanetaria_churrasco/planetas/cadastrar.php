<?php

require_once "../config/conexao.php";
require_once "../includes/funcoes.php";

$dadosPlaneta = ["nome" => "", "sistema" => "", "classe" => "", "capacidade" => "", "descricao" => ""];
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
                "INSERT INTO planetas (nome, sistema, classe, capacidade_visitantes, descricao)
                 VALUES (:nome, :sistema, :classe, :capacidade, :descricao)"
            );
            $comando->bindValue(":nome", $dadosPlaneta["nome"], PDO::PARAM_STR);
            $comando->bindValue(":sistema", $dadosPlaneta["sistema"], PDO::PARAM_STR);
            $comando->bindValue(":classe", $dadosPlaneta["classe"], PDO::PARAM_STR);
            $comando->bindValue(":capacidade", $dadosPlaneta["capacidade"], PDO::PARAM_INT);
            $comando->bindValue(":descricao", $dadosPlaneta["descricao"], PDO::PARAM_STR);
            $comando->execute();

            definirMensagemFlash("sucesso", "Planeta anfitrião cadastrado com sucesso.");
            redirecionar("listar.php");
        } catch (PDOException $erro) {
            $erros[] = $erro->getCode() === "23000"
                ? "Este planeta já está cadastrado neste sistema."
                : "Não foi possível cadastrar o planeta. Tente novamente.";
        }
    }
}

$tituloPagina = "Cadastrar planeta — UIC";
$prefixo = "../";
$paginaAtual = "planetas";
require_once "../includes/cabecalho.php";
?>
<section class="content-page container">
    <div class="content-header"><div><p class="eyebrow">Destinos de missão</p><h1>Novo planeta anfitrião</h1><p>Registre uma nova parada para as expedições gastronômicas da UIC.</p></div></div>
    <form class="form-card" method="post" novalidate>
        <?= campoCsrf() ?>
        <?php if ($erros !== []): ?><ul class="errors"><?php foreach ($erros as $erro): ?><li><?= escapar($erro) ?></li><?php endforeach; ?></ul><?php endif; ?>
        <?php require "formulario.php"; ?>
        <div class="form-actions"><button class="button primary" type="submit">Cadastrar planeta</button><a class="button neutral" href="listar.php">Cancelar</a></div>
    </form>
</section>
<?php require_once "../includes/rodape.php"; ?>
