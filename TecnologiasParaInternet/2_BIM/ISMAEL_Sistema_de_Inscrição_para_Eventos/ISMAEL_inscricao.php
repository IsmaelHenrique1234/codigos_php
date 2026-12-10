<?php
require_once __DIR__ . '/funcoes.php';

$cursos = ['Desenvolvimento Web', 'Banco de Dados', 'Inteligência Artificial'];
$nome = $email = $idade = $cidade = $curso = '';
$erro = '';
$sucesso = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = campoPost('nome');
    $email = campoPost('email');
    $idade = campoPost('idade');
    $cidade = campoPost('cidade');
    $curso = campoPost('curso');

    if ($nome === '') {
        $erro = 'O nome é obrigatório.';
    } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $erro = 'Informe um e-mail válido.';
    } elseif (filter_var($idade, FILTER_VALIDATE_INT, ['options' => ['min_range' => 16]]) === false) {
        $erro = 'A idade mínima é 16 anos.';
    } elseif ($cidade === '') {
        $erro = 'Informe a cidade.';
    } elseif (!in_array($curso, $cursos, true)) {
        $erro = 'Selecione um curso.';
    } else {
        $sucesso = true;
    }
}

require __DIR__ . '/formulario.php';
