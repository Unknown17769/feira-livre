<?php
require __DIR__ . '/includes/funcoes.php';

$busca = trim((string) ($_GET['busca'] ?? ''));
$tipo = (int) ($_GET['tipo'] ?? 0);

$sql = 'SELECT p.*, t.nometipo FROM produto p
        JOIN tipoproduto t ON t.codtipo = p.codtipofk
        WHERE 1 = 1';
$parametros = [];
if ($busca !== '') {
    $sql .= ' AND p.nomeproduto LIKE ?';
    $parametros[] = "%$busca%";
}
if ($tipo > 0) {
    $sql .= ' AND p.codtipofk = ?';
    $parametros[] = $tipo;
}
$consulta = $pdo->prepare($sql . ' ORDER BY p.nomeproduto');
$consulta->execute($parametros);
$produtos = $consulta->fetchAll();

$fotos = [];
foreach ($pdo->query('SELECT * FROM fotos ORDER BY codfoto') as $foto) {
    $fotos[$foto['codprodutofk']][] = [
        'caminho' => $foto['caminhofoto'],
        'descricao' => (string) $foto['descricao'],
    ];
}
$tipos = $pdo->query('SELECT * FROM tipoproduto ORDER BY nometipo')->fetchAll();

$titulo = 'Produtos';
$pagina = 'produtos';
require __DIR__ . '/includes/cabecalho.php';
?>
<section aria-labelledby="tituloLista">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h3 mb-0" id="tituloLista">Produtos em estoque</h1>
        <a href="produto_form.php" class="btn btn-feira">+ Novo produto</a>
    </div>

    <form class="row g-2 mb-3" method="get">
        <div class="col-12 col-md-6">
            <label for="busca" class="visually-hidden">Buscar por nome</label>
            <input type="search" class="form-control" id="busca" name="busca" placeholder="Buscar por nome" value="<?= e($busca) ?>">
        </div>
        <div class="col-8 col-md-4">
            <label for="tipo" class="visually-hidden">Tipo</label>
            <select class="form-select" id="tipo" name="tipo">
                <option value="0">Todos os tipos</option>
                <?php foreach ($tipos as $t): ?>
                    <option value="<?= $t['codtipo'] ?>" <?= $tipo === (int) $t['codtipo'] ? 'selected' : '' ?>><?= e($t['nometipo']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-4 col-md-2 d-grid">
            <button class="btn btn-outline-success">Filtrar</button>
        </div>
    </form>

    <div class="table-responsive cartao">
        <table class="table table-hover align-middle mb-0 tabela-produtos">
            <thead class="table-success">
                <tr>
                    <th>Foto</th><th>Produto</th><th>Tipo</th><th class="text-end">Quantidade</th>
                    <th class="text-end">Valor</th><th>Vencimento</th><th>Status</th><th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$produtos): ?>
                <tr><td colspan="8" class="text-center py-4 text-secondary">Nenhum produto encontrado.</td></tr>
            <?php endif; ?>
            <?php foreach ($produtos as $p):
                [$chave, $texto, $cor] = statusValidade($p['datavencimento']);
                $lista = $fotos[$p['codproduto']] ?? [];
            ?>
                <tr class="linha-<?= $chave ?>">
                    <td data-rotulo="Foto">
                        <?php if ($lista): ?>
                            <button type="button" class="btn p-0 position-relative" data-bs-toggle="modal" data-bs-target="#modalGaleria"
                                    data-nome="<?= e($p['nomeproduto']) ?>" data-fotos="<?= e(json_encode($lista)) ?>"
                                    aria-label="Ver fotos de <?= e($p['nomeproduto']) ?>">
                                <img src="<?= e($lista[0]['caminho']) ?>" alt="" class="miniatura">
                                <span class="badge text-bg-dark contador-fotos"><?= count($lista) ?></span>
                            </button>
                        <?php else: ?>
                            <span class="text-secondary small">Sem foto</span>
                        <?php endif; ?>
                    </td>
                    <td data-rotulo="Produto" class="fw-semibold"><?= e($p['nomeproduto']) ?></td>
                    <td data-rotulo="Tipo"><?= e($p['nometipo']) ?></td>
                    <td data-rotulo="Quantidade" class="text-end"><?= quantidade($p['quantidade']) ?></td>
                    <td data-rotulo="Valor" class="text-end text-nowrap"><?= moeda($p['valor']) ?></td>
                    <td data-rotulo="Vencimento"><?= dataBr($p['datavencimento']) ?></td>
                    <td data-rotulo="Status"><span class="badge text-bg-<?= $cor ?>"><?= $texto ?></span></td>
                    <td data-rotulo="Ações" class="text-end text-nowrap">
                        <a href="produto_form.php?id=<?= $p['codproduto'] ?>" class="btn btn-sm btn-outline-primary">Editar</a>
                        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalExcluir"
                                data-acao="produto_excluir.php" data-id="<?= $p['codproduto'] ?>"
                                data-texto="Excluir o produto &quot;<?= e($p['nomeproduto']) ?>&quot; e todas as suas fotos?">Excluir</button>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<!-- Galeria com carrossel -->
<div class="modal fade" id="modalGaleria" tabindex="-1" aria-labelledby="tituloGaleria" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="tituloGaleria"></h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
                <div id="carrossel" class="carousel slide bg-dark rounded">
                    <div class="carousel-inner"></div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carrossel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span><span class="visually-hidden">Anterior</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carrossel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span><span class="visually-hidden">Próxima</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/includes/rodape.php'; ?>
