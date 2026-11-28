<div class="form-grid">
    <div class="form-field">
        <label for="nome">Nome do cadete</label>
        <input type="text" id="nome" name="nome" maxlength="100" required value="<?= escapar($dadosCadete["nome"]) ?>">
    </div>

    <div class="form-field">
        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" maxlength="150" required value="<?= escapar($dadosCadete["email"]) ?>">
    </div>

    <div class="form-field">
        <label for="curso">Curso</label>
        <select id="curso" name="curso" required>
            <option value="">Selecione um curso</option>
            <?php foreach (cursosDisponiveis() as $curso): ?>
                <option value="<?= escapar($curso) ?>" <?= $dadosCadete["curso"] === $curso ? "selected" : "" ?>>
                    <?= escapar($curso) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-field">
        <label for="planeta_id">Planeta anfitrião</label>
        <select id="planeta_id" name="planeta_id" required>
            <option value="">Selecione um planeta</option>
            <?php foreach ($planetas as $planeta): ?>
                <option value="<?= (int) $planeta["id"] ?>" <?= (int) $dadosCadete["planeta_id"] === (int) $planeta["id"] ? "selected" : "" ?>>
                    <?= escapar($planeta["nome"]) ?> — <?= escapar($planeta["sistema"]) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-field">
        <label for="status">Status da missão</label>
        <select id="status" name="status" required>
            <?php foreach (statusDisponiveis() as $status): ?>
                <option value="<?= escapar($status) ?>" <?= $dadosCadete["status"] === $status ? "selected" : "" ?>>
                    <?= escapar($status) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
</div>
