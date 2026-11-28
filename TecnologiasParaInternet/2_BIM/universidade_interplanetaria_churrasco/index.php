<?php
require_once __DIR__ . '/includes/funcoes.php';
$tituloPagina = 'UIC • Universidade Interplanetária do Churrasco';
$paginaAtual = 'inicio';
require __DIR__ . '/includes/cabecalho.php';
?>
<section class="hero">
  <div class="container">
    <p class="eyebrow">Estação Picanha I · Campus orbital</p>
    <h1>Universidade<br>Interplanetária<br>do Churrasco</h1>
    <p class="slogan">A ciência da brasa em qualquer órbita.</p>
    <div class="button-row"><a class="button primary" href="sobre.php">Conheça a estação</a><a class="button secondary" href="cadetes/listar.php">Acessar cadetes</a></div>
  </div>
</section>
<section class="section container">
  <p class="eyebrow">Formação dos cadetes</p><h2>Cursos do campus</h2>
  <div class="courses">
    <article><h3>Astrobrasa</h3><p>Teste combustíveis estelares e controle a temperatura de uma grelha em órbita.</p></article>
    <article><h3>Engenharia de Grelhas Quânticas</h3><p>Projete equipamentos para cozinhas que operam em gravidades diferentes.</p></article>
    <article><h3>Gastronomia de Nebulosas</h3><p>Experimente técnicas de defumação com a equipe do observatório.</p></article>
    <article><h3>Gestão de Festivais Solares</h3><p>Planeje o abastecimento e o serviço de um banquete entre planetas.</p></article>
  </div>
</section>
<section class="container feature"><img src="assets/img/aula.jpg" alt="Dois cadetes astronautas em uma aula na grelha orbital"><div><p class="eyebrow">Missões práticas</p><h2>Da sala de aula ao planeta anfitrião</h2><p>Os cadetes aprendem nas grelhas experimentais da estação e fazem intercâmbio em mundos parceiros. Cada missão tem um destino cadastrado pela secretaria.</p><a class="button secondary" href="planetas/listar.php">Explorar planetas</a></div></section>
<?php require __DIR__ . '/includes/rodape.php'; ?>
