<?php

require_once "../config/conexao.php";
require_once "../includes/funcoes.php";

$pesquisa = trim((string) ($_GET["pesquisa"] ?? ""));
$ordem = (string) ($_GET["ordem"] ?? "nome_asc");
$pagina = filter_input(INPUT_GET, "pagina", FILTER_VALIDATE_INT);
$pagina = $pagina !== false && $pagina !== null && $pagina > 0 ? $pagina : 1;
$porPagina = 5;

$ordenacoesPermitidas = [
    "nome_asc" => "nome ASC",
    "capacidade_desc" => "capacidade_visitantes DESC",
    "recentes" => "criado_em DESC",
];

if (!array_key_exists($ordem, $ordenacoesPermitidas)) {
    $ordem = "nome_asc";
}

$where = "";
$parametros = [];

if ($pesquisa !== "") {
    $where = " WHERE nome LIKE :nome OR sistema LIKE :sistema OR classe LIKE :classe";
    $parametros[":nome"] = "%{$pesquisa}%";
    $parametros[":sistema"] = "%{$pesquisa}%";
    $parametros[":classe"] = "%{$pesquisa}%";
}

$consultaTotal = $pdo->prepare("SELECT COUNT(*) FROM planetas{$where}");
foreach ($parametros as $nomeParametro => $valorParametro) {
    $consultaTotal->bindValue($nomeParametro, $valorParametro, PDO::PARAM_STR);
}
$consultaTotal->execute();
$totalRegistros = (int) $consultaTotal->fetchColumn();
$totalPaginas = max(1, (int) ceil($totalRegistros / $porPagina));
$pagina = min($pagina, $totalPaginas);
$offset = ($pagina - 1) * $porPagina;

$consultaPlanetas = $pdo->prepare(
    "SELECT id, nome, sistema, classe, capacidade_visitantes, descricao
     FROM planetas{$where}
     ORDER BY {$ordenacoesPermitidas[$ordem]}, planetas.id ASC
     LIMIT :limite OFFSET :offset"
);
foreach ($parametros as $nomeParametro => $valorParametro) {
    $consultaPlanetas->bindValue($nomeParametro, $valorParametro, PDO::PARAM_STR);
}
$consultaPlanetas->bindValue(":limite", $porPagina, PDO::PARAM_INT);
$consultaPlanetas->bindValue(":offset", $offset, PDO::PARAM_INT);
$consultaPlanetas->execute();
$planetas = $consultaPlanetas->fetchAll();

$tituloPagina = "Planetas — UIC";
$prefixo = "../";
$paginaAtual = "planetas";
require_once "../includes/cabecalho.php";
?>
<section class="content-page container">
    <div class="content-header">
        <div>
            <p class="eyebrow">Destinos de missão</p>
            <h1>Planetas anfitriões</h1>
            <p>Mapeie os mundos que abrem espaço para as missões da UIC.</p>
        </div>
        <a class="button primary" href="cadastrar.php">Cadastrar planeta</a>
    </div>

    <form class="filter-panel filters" method="get">
        <div class="form-field">
            <label for="pesquisa">Pesquisar</label>
            <input type="search" id="pesquisa" name="pesquisa" placeholder="Planeta, sistema ou classe" value="<?= escapar($pesquisa) ?>">
        </div>
        <div class="form-field">
            <label for="ordem">Ordenar por</label>
            <select id="ordem" name="ordem">
                <option value="nome_asc" <?= $ordem === "nome_asc" ? "selected" : "" ?>>Nome A–Z</option>
                <option value="capacidade_desc" <?= $ordem === "capacidade_desc" ? "selected" : "" ?>>Maior capacidade</option>
                <option value="recentes" <?= $ordem === "recentes" ? "selected" : "" ?>>Mais recentes</option>
            </select>
        </div>
        <div class="filter-actions"><button class="button primary small" type="submit">Aplicar</button><a class="button neutral small" href="listar.php">Limpar</a></div>
    </form>

    <p class="meta"><strong><?= $totalRegistros ?></strong> planeta(s) encontrado(s).</p>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Planeta</th><th>Classe</th><th>Capacidade</th><th>Descrição</th><th>Ações</th></tr></thead>
            <tbody>
                <?php if ($planetas === []): ?>
                    <tr><td class="empty" colspan="5">Nenhum planeta corresponde à sua busca.</td></tr>
                <?php else: ?>
                    <?php foreach ($planetas as $planeta): ?>
                        <tr>
                            <td><strong><?= escapar($planeta["nome"]) ?></strong><br><small><?= escapar($planeta["sistema"]) ?></small></td>
                            <td><?= escapar($planeta["classe"]) ?></td>
                            <td><?= (int) $planeta["capacidade_visitantes"] ?> visitantes</td>
                            <td><?= escapar($planeta["descricao"] ?: "Sem descrição.") ?></td>
                            <td><div class="table-actions"><a class="button neutral small" href="editar.php?id=<?= (int) $planeta["id"] ?>">Editar</a><a class="button danger small" href="excluir.php?id=<?= (int) $planeta["id"] ?>">Excluir</a></div></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if ($totalPaginas > 1): ?>
        <nav class="pagination" aria-label="Paginação de planetas">
            <?php for ($numeroPagina = 1; $numeroPagina <= $totalPaginas; $numeroPagina++): ?>
                <?php $linkPagina = "listar.php?" . http_build_query(["pesquisa" => $pesquisa, "ordem" => $ordem, "pagina" => $numeroPagina]); ?>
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
