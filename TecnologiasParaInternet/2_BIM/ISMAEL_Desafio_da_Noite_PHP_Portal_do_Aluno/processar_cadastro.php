<?php
session_start();
require_once __DIR__ . '/includes/funcoes.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: cadastro.php');
    exit;
}

$dados = [];
foreach (['nome', 'email', 'idade'] as $campo) {
    $valor = filter_input(INPUT_POST, $campo, FILTER_UNSAFE_RAW);
    $dados[$campo] = is_string($valor) ? $valor : '';
}
$nome = limparTexto($dados['nome']);
$email = $dados['email'];
$idade = filter_input(INPUT_POST, 'idade', FILTER_VALIDATE_INT);

$erro = '';
if ($nome === '') {
    $erro = 'Informe o nome do aluno.';
} elseif (!validarEmail($email)) {
    $erro = 'Informe um e-mail válido.';
} elseif (!is_int($idade) || $idade <= 0) {
    $erro = 'A idade deve ser um inteiro maior que zero.';
}

if ($erro !== '') {
    $_SESSION['erro'] = $erro;
    $_SESSION['dados_anteriores'] = $dados;
    header('Location: cadastro.php');
    exit;
}

$_SESSION['aluno'] = compact('nome', 'email', 'idade');
$_SESSION['mensagem'] = 'Cadastro realizado com sucesso!';
header('Location: resultado.php');
exit;
