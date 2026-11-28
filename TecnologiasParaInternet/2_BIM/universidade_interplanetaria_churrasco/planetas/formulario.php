<div class="form-grid">
    <div class="form-field">
        <label for="nome">Nome do planeta</label>
        <input type="text" id="nome" name="nome" maxlength="100" required value="<?= escapar($dadosPlaneta["nome"]) ?>">
    </div>

    <div class="form-field">
        <label for="sistema">Sistema ou galáxia</label>
        <input type="text" id="sistema" name="sistema" maxlength="100" required value="<?= escapar($dadosPlaneta["sistema"]) ?>">
    </div>

    <div class="form-field">
        <label for="classe">Classe gastronômica</label>
        <input type="text" id="classe" name="classe" maxlength="80" required placeholder="Ex.: Mundo-churrascaria" value="<?= escapar($dadosPlaneta["classe"]) ?>">
    </div>

    <div class="form-field">
        <label for="capacidade">Capacidade de visitantes</label>
        <input type="number" id="capacidade" name="capacidade" min="1" max="1000000" required value="<?= escapar($dadosPlaneta["capacidade"]) ?>">
    </div>

    <div class="form-field full">
        <label for="descricao">Descrição</label>
        <textarea id="descricao" name="descricao" maxlength="500" placeholder="Conte por que este planeta é perfeito para uma missão gastronômica."><?= escapar($dadosPlaneta["descricao"]) ?></textarea>
    </div>
</div>
