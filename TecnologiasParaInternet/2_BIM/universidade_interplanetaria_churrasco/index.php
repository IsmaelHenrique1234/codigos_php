<?php

require_once "includes/funcoes.php";

$tituloPagina = "UIC — Universidade Interplanetária do Churrasco";
$paginaAtual = "inicio";
require_once "includes/cabecalho.php";
?>
<section class="hero">
    <div class="container hero-grid">
        <div>
            <p class="eyebrow">Desde 3026, formando mestres da brasa cósmica</p>
            <h1>Seu futuro está <em>no ponto</em>.</h1>
            <p class="hero-text">A Universidade Interplanetária do Churrasco une gastronomia, ciência espacial e festas solares para preparar os maiores especialistas em sabor da galáxia.</p>
            <div class="button-row">
                <a class="button primary" href="cadetes/cadastrar.php">Tornar-se cadete</a>
                <a class="button secondary" href="sobre.php">Conhecer a UIC</a>
            </div>
        </div>
        <aside class="hero-card">
            <span class="orbit orbit-one"></span>
            <span class="orbit orbit-two"></span>
            <div class="planet">🔥</div>
            <p>Próxima missão</p>
            <strong>Festival Solar de Andrômeda</strong>
            <small>Inscrições abertas para cadetes e planetas anfitriões.</small>
        </aside>
    </div>
</section>

<section class="section container">
    <div class="section-heading">
        <p class="eyebrow">Cursos principais</p>
        <h2>Conhecimento servido em escala galáctica</h2>
    </div>
    <div class="card-grid">
        <article class="info-card"><span>✦</span><h3>Astrobrasa</h3><p>Domine combustíveis estelares, temperatura orbital e cortes de meteorito.</p></article>
        <article class="info-card"><span>◌</span><h3>Engenharia de Grelhas Quânticas</h3><p>Projete grelhas que existem em mais de uma dimensão ao mesmo tempo.</p></article>
        <article class="info-card"><span>☄</span><h3>Gestão de Festivais Solares</h3><p>Organize banquetes para multidões sem perder o ponto da farofa cósmica.</p></article>
        <article class="info-card"><span>✺</span><h3>Gastronomia de Nebulosas</h3><p>Transforme gases raros e poeira estelar em experiências inesquecíveis.</p></article>
    </div>
</section>

<section class="section section-dark">
    <div class="container split-content">
        <div>
            <p class="eyebrow">Por que escolher a UIC?</p>
            <h2>Mais que uma universidade. Uma expedição de sabores.</h2>
        </div>
        <ul class="check-list">
            <li>Laboratórios com grelhas de fusão controlada.</li>
            <li>Intercâmbio em planetas oficialmente saborosos.</li>
            <li>Professores reconhecidos pela Federação Gastronômica.</li>
            <li>Missões práticas em festivais interplanetários.</li>
        </ul>
    </div>
</section>

<section class="section container callout">
    <div>
        <p class="eyebrow">Sistema acadêmico</p>
        <h2>Gerencie nossa constelação.</h2>
        <p>Cadastre cadetes churrasqueiros e os planetas que recebem as missões da UIC.</p>
    </div>
    <div class="button-row">
        <a class="button primary" href="cadetes/listar.php">Ver cadetes</a>
        <a class="button secondary" href="planetas/listar.php">Ver planetas</a>
    </div>
</section>
<?php require_once "includes/rodape.php"; ?>
