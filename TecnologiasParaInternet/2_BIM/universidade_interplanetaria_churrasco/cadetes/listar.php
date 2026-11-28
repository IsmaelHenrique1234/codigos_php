<?php

require_once "../config/conexao.php";
require_once "../includes/funcoes.php";

$pesquisa = trim((string) ($_GET["pesquisa"] ?? ""));
$planetaFiltro = filter_input(INPUT_GET, "planeta", FILTER_VALIDATE_INT);
$planetaFiltro = $planetaFiltro !== false && $planetaFiltro !== null && $planetaFiltro > 0
    ? $planetaFiltro
    : null;
$ordem = (string) ($_GET["ordem"] ?? "nome_asc");
$pagina = filter_input(INPUT_GET, "pagina", FILTER_VALIDATE_INT);
$pagina = $pagina !== false && $pagina !== null && $pagina > 0 ? $pagina : 1;
$porPagina = 5;

$ordenacoesPermitidas = [
    "nome_asc" => "cadetes.nome ASC",
    "nome_desc" => "cadetes.nome DESC",
    "recentes" => "cadetes.criado_em DESC",
    "curso_asc" => "cadetes.curso ASC, cadetes.nome ASC",
];

if (!array_key_exists($ordem, $ordenacoesPermitidas)) {
    $ordem = "nome_asc";
}

$condicoes = [];
$parametros = [];

if ($pesquisa !== "") {
    $condicoes[] = "(cadetes.nome LIKE :nome OR cadetes.email LIKE :email)";
    $parametros[":nome"] = "%{$pesquisa}%";
    $parametros[":email"] = "%{$pesquisa}%";
}

if ($planetaFiltro !== null) {
    $condicoes[] = "cadetes.planeta_id = :planeta_id";
    $parametros[":planeta_id"] = $planetaFiltro;
}

$where = $condicoes === [] ? "" : " WHERE " . implode(" AND ", $condicoes);

$consultaTotal = $pdo->prepare(
    "SELECT COUNT(*)
     FROM cadetes
     INNER JOIN planetas ON planetas.id = cadetes.planeta_id
     {$where}"
);

foreach ($parametros as $nomeParametro => $valorParametro) {
    $consultaTotal->bindValue(
        $nomeParametro,
        $valorParametro,
        is_int($valorParametro) ? PDO::PARAM_INT : PDO::PARAM_STR
    );
}

$consultaTotal->execute();
$totalRegistros = (int) $consultaTotal->fetchColumn();
$totalPaginas = max(1, (int) ceil($totalRegistros / $porPagina));
$pagina = min($pagina, $totalPaginas);
$offset = ($pagina - 1) * $porPagina;

$consultaCadetes = $pdo->prepare(
    "SELECT cadetes.id, cadetes.nome, cadetes.email, cadetes.curso, cadetes.status,
            planetas.nome AS planeta_nome, planetas.sistema AS planeta_sistema
     FROM cadetes
     INNER JOIN planetas ON planetas.id = cadetes.planeta_id
     {$where}
     ORDER BY {$ordenacoesPermitidas[$ordem]}, cadetes.id ASC
     LIMIT :limite OFFSET :offset"
);

foreach ($parametros as $nomeParametro => $valorParametro) {
    $consultaCadetes->bindValue(
        $nomeParametro,
        $valorParametro,
        is_int($valorParametro) ? PDO::PARAM_INT : PDO::PARAM_STR
    );
}

$consultaCadetes->bindValue(":limite", $porPagina, PDO::PARAM_INT);
$consultaCadetes->bindValue(":offset", $offset, PDO::PARAM_INT);
$consultaCadetes->execute();
$cadetes = $consultaCadetes->fetchAll();
$planetas = buscarPlanetas($pdo);

$tituloPagina = "Cadetes — UIC";
$prefixo = "../";
$paginaAtual = "cadetes";
require_once "../includes/cabecalho.php";
?>
<section class="content-page container">
    <div class="content-header">
        <div>
            <p class="eyebrow">Secretaria de cadetes</p>
            <h1>Cadetes churrasqueiros</h1>
            <p>Controle quem está pronto para levar o sabor da UIC às estrelas.</p>
        </div>
        <a class="button primary" href="cadastrar.php">Cadastrar cadete</a>
    </div>

    <form class="filter-panel filters" method="get">
        <div class="form-field">
            <label for="pesquisa">Pesquisar</label>
            <input type="search" id="pesquisa" name="pesquisa" placeholder="Nome ou e-mail" value="<?= escapar($pesquisa) ?>">
        </div>
        <div class="form-field">
            <label for="planeta">Planeta anfitrião</label>
            <select id="planeta" name="planeta">
                <option value="">Todos os planetas</option>
                <?php foreach ($planetas as $planeta): ?>
                    <option value="<?= (int) $planeta["id"] ?>" <?= $planetaFiltro === (int) $planeta["id"] ? "selected" : "" ?>>
                        <?= escapar($planeta["nome"]) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-field">
            <label for="ordem">Ordenar por</label>
            <select id="ordem" name="ordem">
                <option value="nome_asc" <?= $ordem === "nome_asc" ? "selected" : "" ?>>Nome A–Z</option>
                <option value="nome_desc" <?= $ordem === "nome_desc" ? "selected" : "" ?>>Nome Z–A</option>
                <option value="recentes" <?= $ordem === "recentes" ? "selected" : "" ?>>Mais recentes</option>
                <option value="curso_asc" <?= $ordem === "curso_asc" ? "selected" : "" ?>>Curso A–Z</option>
            </select>
        </div>
        <div class="filter-actions">
            <button class="button primary small" type="submit">Aplicar</button>
            <a class="button neutral small" href="listar.php">Limpar</a>
        </div>
    </form>

    <p class="meta"><strong><?= $totalRegistros ?></strong> cadete(s) encontrado(s).</p>

    <div class="table-wrap">
        <table>
            <thead><tr><th>Cadete</th><th>Curso</th><th>Planeta anfitrião</th><th>Status</th><th>Ações</th></tr></thead>
            <tbody>
                <?php if ($cadetes === []): ?>
                    <tr><td class="empty" colspan="5">Nenhum cadete corresponde à sua busca.</td></tr>
                <?php else: ?>
                    <?php foreach ($cadetes as $cadete): ?>
                        <tr>
                            <td><strong><?= escapar($cadete["nome"]) ?></strong><br><small><?= escapar($cadete["email"]) ?></small></td>
                            <td><?= escapar($cadete["curso"]) ?></td>
                            <td><?= escapar($cadete["planeta_nome"]) ?><br><small><?= escapar($cadete["planeta_sistema"]) ?></small></td>
                            <td><span class="status"><?= escapar($cadete["status"]) ?></span></td>
                            <td><div class="table-actions"><a class="button neutral small" href="editar.php?id=<?= (int) $cadete["id"] ?>">Editar</a><a class="button danger small" href="excluir.php?id=<?= (int) $cadete["id"] ?>">Excluir</a></div></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if ($totalPaginas > 1): ?>
        <nav class="pagination" aria-label="Paginação de cadetes">
            <?php for ($numeroPagina = 1; $numeroPagina <= $totalPaginas; $numeroPagina++): ?>
                <?php $linkPagina = "listar.php?" . http_build_query(["pesquisa" => $pesquisa, "planeta" => $planetaFiltro, "ordem" => $ordem, "pagina" => $numeroPagina]); ?>
                <?php if ($numeroPagina === $pagina): ?>
                    <strong aria-current="page"><?= $numeroPagina ?></strong>
                <?php else: ?>
                    <a href="<?= escapar($linkPagina) ?>"><?= $numeroPagina ?></a>
                <?php endif; ?>
            <?php endfor; ?>
        </nav>
    <?php endif; ?>
</section>
<?php require_once "../includes/rodape.php"; ?>
