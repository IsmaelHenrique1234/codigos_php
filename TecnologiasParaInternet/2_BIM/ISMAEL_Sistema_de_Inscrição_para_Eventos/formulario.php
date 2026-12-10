<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inscrição — Workshop EventTech</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; padding: 1rem; background: #eff5f4; color: #17342e; font: 1rem/1.5 system-ui, sans-serif; }
        main { max-width: 34rem; margin: 2rem auto; padding: clamp(1rem, 4vw, 2rem); background: white; border-radius: 1rem; }
        h1 { line-height: 1.2; }
        label { display: block; margin-top: 1rem; font-weight: 600; }
        input, select, button { width: 100%; padding: .65rem; font: inherit; border-radius: .4rem; }
        input, select { border: 1px solid #869c95; }
        button { margin-top: 1.4rem; background: #12634d; color: white; border: 0; cursor: pointer; }
        .erro { color: #9a241e; }
        .sucesso { color: #12634d; }
    </style>
</head>
<body>
<main>
    <h1>Inscrição — Workshop EventTech</h1>
    <?php if ($erro !== ''): ?>
        <p class="erro" role="alert"><?= escapar($erro) ?></p>
    <?php elseif ($sucesso): ?>
        <p class="sucesso" role="status">Inscrição realizada com sucesso!</p>
        <ul>
            <li>Nome: <?= escapar($nome) ?></li>
            <li>Cidade: <?= escapar($cidade) ?></li>
            <li>Curso: <?= escapar($curso) ?></li>
        </ul>
    <?php endif; ?>

    <!-- O PHP exibe a primeira mensagem de validação na ordem do enunciado. -->
    <form method="post" novalidate>
        <label for="nome">Nome completo</label>
        <input type="text" id="nome" name="nome" value="<?= escapar($nome) ?>" required>

        <label for="email">E-mail</label>
        <input type="text" inputmode="email" id="email" name="email" value="<?= escapar($email) ?>" required>

        <label for="idade">Idade</label>
        <input type="number" id="idade" name="idade" min="16" step="1" value="<?= escapar($idade) ?>" required>

        <label for="cidade">Cidade</label>
        <input type="text" id="cidade" name="cidade" value="<?= escapar($cidade) ?>" required>

        <label for="curso">Curso desejado</label>
        <select id="curso" name="curso" required>
            <option value="">Selecione um curso</option>
            <?php foreach ($cursos as $opcao): ?>
                <option value="<?= escapar($opcao) ?>" <?= $curso === $opcao ? 'selected' : '' ?>><?= escapar($opcao) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Realizar inscrição</button>
    </form>
</main>
</body>
</html>
