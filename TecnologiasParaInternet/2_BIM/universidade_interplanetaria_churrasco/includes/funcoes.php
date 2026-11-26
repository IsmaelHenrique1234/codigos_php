<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function escapar(mixed $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, "UTF-8");
}

function redirecionar(string $destino): void
{
    header("Location: {$destino}");
    exit;
}

function tokenCsrf(): string
{
    if (empty($_SESSION["token_csrf"])) {
        $_SESSION["token_csrf"] = bin2hex(random_bytes(32));
    }

    return $_SESSION["token_csrf"];
}

function campoCsrf(): string
{
    return '<input type="hidden" name="token_csrf" value="' . escapar(tokenCsrf()) . '">';
}

function tokenCsrfValido(): bool
{
    $tokenEnviado = $_POST["token_csrf"] ?? "";

    return is_string($tokenEnviado)
        && hash_equals(tokenCsrf(), $tokenEnviado);
}

function definirMensagemFlash(string $tipo, string $texto): void
{
    $_SESSION["mensagem_flash"] = [
        "tipo" => $tipo,
        "texto" => $texto,
    ];
}

function obterMensagemFlash(): ?array
{
    $mensagem = $_SESSION["mensagem_flash"] ?? null;
    unset($_SESSION["mensagem_flash"]);

    return $mensagem;
}

function idDaUrl(): ?int
{
    $identificador = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

    if ($identificador === false || $identificador === null || $identificador < 1) {
        return null;
    }

    return $identificador;
}

function cursosDisponiveis(): array
{
    return [
        "Astrobrasa",
        "Engenharia de Grelhas Quânticas",
        "Gestão de Festivais Solares",
        "Gastronomia de Nebulosas",
    ];
}

function statusDisponiveis(): array
{
    return [
        "Ativo",
        "Em missão",
        "Em intercâmbio",
    ];
}

function buscarPlanetas(PDO $pdo): array
{
    $consulta = $pdo->query(
        "SELECT id, nome, sistema FROM planetas ORDER BY nome ASC, sistema ASC"
    );

    return $consulta->fetchAll();
}

function planetaExiste(PDO $pdo, int $planetaId): bool
{
    $consulta = $pdo->prepare("SELECT id FROM planetas WHERE id = :id");
    $consulta->bindValue(":id", $planetaId, PDO::PARAM_INT);
    $consulta->execute();

    return (bool) $consulta->fetch();
}

function validarDadosCadete(PDO $pdo, array $dados): array
{
    $erros = [];

    if ($dados["nome"] === "" || mb_strlen($dados["nome"]) < 3 || mb_strlen($dados["nome"]) > 100) {
        $erros[] = "Informe um nome entre 3 e 100 caracteres.";
    }

    if (!filter_var($dados["email"], FILTER_VALIDATE_EMAIL) || mb_strlen($dados["email"]) > 150) {
        $erros[] = "Informe um e-mail válido.";
    }

    if (!in_array($dados["curso"], cursosDisponiveis(), true)) {
        $erros[] = "Selecione um curso válido.";
    }

    if (!in_array($dados["status"], statusDisponiveis(), true)) {
        $erros[] = "Selecione um status válido.";
    }

    if (!is_int($dados["planeta_id"]) || !planetaExiste($pdo, $dados["planeta_id"])) {
        $erros[] = "Selecione um planeta anfitrião válido.";
    }

    return $erros;
}

function validarDadosPlaneta(array $dados): array
{
    $erros = [];

    if ($dados["nome"] === "" || mb_strlen($dados["nome"]) < 3 || mb_strlen($dados["nome"]) > 100) {
        $erros[] = "Informe o nome do planeta entre 3 e 100 caracteres.";
    }

    if ($dados["sistema"] === "" || mb_strlen($dados["sistema"]) < 3 || mb_strlen($dados["sistema"]) > 100) {
        $erros[] = "Informe o sistema solar ou galáxia entre 3 e 100 caracteres.";
    }

    if ($dados["classe"] === "" || mb_strlen($dados["classe"]) < 3 || mb_strlen($dados["classe"]) > 80) {
        $erros[] = "Informe a classe gastronômica entre 3 e 80 caracteres.";
    }

    if (!is_int($dados["capacidade"]) || $dados["capacidade"] < 1 || $dados["capacidade"] > 1000000) {
        $erros[] = "Informe uma capacidade inteira entre 1 e 1.000.000.";
    }

    if (mb_strlen($dados["descricao"]) > 500) {
        $erros[] = "A descrição deve ter no máximo 500 caracteres.";
    }

    return $erros;
}
