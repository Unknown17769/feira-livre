<?php
require __DIR__ . '/includes/funcoes.php';

$id = (int) ($_GET['id'] ?? 0);
$produto = ['nomeproduto' => '', 'quantidade' => '', 'valor' => '', 'datavencimento' => '', 'codtipofk' => ''];
$fotos = [];

if ($id > 0) {
    $consulta = $pdo->prepare('SELECT * FROM produto WHERE codproduto = ?');
    $consulta->execute([$id]);
    $encontrado = $consulta->fetch();
    if (!$encontrado) {
        mensagem('Produto não encontrado.', 'danger');
        redirecionar('index.php');
    }
    $produto = $encontrado;
    $produto['quantidade'] = str_replace('.', ',', (string) (float) $produto['quantidade']);
    $produto['valor'] = moeda($produto['valor']);

    $consulta = $pdo->prepare('SELECT * FROM fotos WHERE codprodutofk = ? ORDER BY codfoto');
    $consulta->execute([$id]);
    $fotos = $consulta->fetchAll();
}

// Se o servidor recusou os dados, devolve o que o usuário havia digitado
if (isset($_SESSION['formulario'])) {
    $produto = array_merge($produto, $_SESSION['formulario']);
    unset($_SESSION['formulario']);
}

$tipos = $pdo->query('SELECT * FROM tipoproduto ORDER BY nometipo')->fetchAll();

$titulo = $id ? 'Editar produto' : 'Novo produto';
$pagina = $id ? 'produtos' : 'novo';
require __DIR__ . '/includes/cabecalho.php';
?>
<section class="cartao p-3 p-md-4" aria-labelledby="tituloForm">
    <h1 class="h3 mb-3" id="tituloForm"><?= $titulo ?></h1>

    <?php if (!$tipos): ?>
        <div class="alert alert-warning">Cadastre um <a href="tipos.php">tipo de produto</a> antes de continuar.</div>
    <?php endif; ?>

    <form action="produto_salvar.php" method="post" enctype="multipart/form-data" id="formProduto" novalidate>
        <?= campoToken() ?>
        <input type="hidden" name="codproduto" value="<?= $id ?>">

        <div class="row g-3">
            <div class="col-md-8">
                <label for="nomeproduto" class="form-label">Nome do produto *</label>
                <input type="text" class="form-control" id="nomeproduto" name="nomeproduto" maxlength="150" required value="<?= e($produto['nomeproduto']) ?>">
                <div class="invalid-feedback">Informe o nome do produto.</div>
            </div>
            <div class="col-md-4">
                <label for="codtipofk" class="form-label">Tipo *</label>
                <select class="form-select" id="codtipofk" name="codtipofk" required>
                    <option value="">Selecione...</option>
                    <?php foreach ($tipos as $t): ?>
                        <option value="<?= $t['codtipo'] ?>" <?= (int) $produto['codtipofk'] === (int) $t['codtipo'] ? 'selected' : '' ?>><?= e($t['nometipo']) ?></option>
                    <?php endforeach; ?>
                </select>
                <div class="invalid-feedback">Selecione o tipo.</div>
            </div>
            <div class="col-md-4">
                <label for="quantidade" class="form-label">Quantidade *</label>
                <input type="text" class="form-control" id="quantidade" name="quantidade" inputmode="decimal" required placeholder="Ex.: 10 ou 2,5" value="<?= e($produto['quantidade']) ?>">
                <div class="invalid-feedback">Informe uma quantidade válida (zero ou mais, até 2 casas).</div>
            </div>
            <div class="col-md-4">
                <label for="valor" class="form-label">Valor *</label>
                <input type="text" class="form-control" id="valor" name="valor" inputmode="numeric" required placeholder="R$ 0,00" value="<?= e($produto['valor']) ?>">
                <div class="invalid-feedback">Informe um valor maior que zero.</div>
            </div>
            <div class="col-md-4">
                <label for="datavencimento" class="form-label">Data de vencimento *</label>
                <input type="date" class="form-control" id="datavencimento" name="datavencimento" min="2000-01-01" max="2100-12-31" required value="<?= e($produto['datavencimento']) ?>">
                <div class="invalid-feedback">Selecione uma data válida.</div>
                <div class="form-text text-danger d-none" id="avisoVencido">Atenção: este produto já está vencido.</div>
            </div>
        </div>

        <?php if ($fotos): ?>
            <h2 class="h5 mt-4">Fotos cadastradas</h2>
            <div class="row g-3">
                <?php foreach ($fotos as $f): ?>
                    <div class="col-12 col-sm-6 col-lg-3">
                        <figure class="card h-100 mb-0">
                            <img src="<?= e($f['caminhofoto']) ?>" class="card-img-top foto-card" alt="<?= e($f['descricao'] ?: $produto['nomeproduto']) ?>">
                            <figcaption class="card-body p-2">
                                <label for="desc<?= $f['codfoto'] ?>" class="form-label small mb-1">Descrição</label>
                                <input type="text" class="form-control form-control-sm mb-2" id="desc<?= $f['codfoto'] ?>" name="descricao_atual[<?= $f['codfoto'] ?>]" maxlength="255" value="<?= e($f['descricao']) ?>">
                                <button type="button" class="btn btn-sm btn-outline-danger w-100" data-bs-toggle="modal" data-bs-target="#modalExcluir"
                                        data-acao="foto_excluir.php" data-id="<?= $f['codfoto'] ?>"
                                        data-texto="Excluir esta foto? Alterações não salvas no formulário serão perdidas.">Excluir foto</button>
                            </figcaption>
                        </figure>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <fieldset class="mt-4">
            <legend class="h5">Adicionar fotos</legend>
            <p class="form-text">JPG, PNG, GIF ou WEBP, com até 2 MB cada.</p>
            <div id="listaFotos"></div>
            <button type="button" class="btn btn-sm btn-outline-success" id="adicionarFoto">+ Adicionar outra foto</button>
        </fieldset>

        <template id="modeloFoto">
            <div class="row g-2 align-items-end mb-2 linha-foto">
                <div class="col-auto"><img class="miniatura previa d-none" alt="Pré-visualização"></div>
                <div class="col-12 col-md">
                    <label class="form-label small">Arquivo
                        <input type="file" class="form-control arquivo-foto" name="fotos[]" accept="image/jpeg,image/png,image/gif,image/webp">
                        <span class="invalid-feedback">Use uma imagem de até 2 MB.</span>
                    </label>
                </div>
                <div class="col-12 col-md">
                    <label class="form-label small">Descrição
                        <input type="text" class="form-control" name="descricoes[]" maxlength="255">
                    </label>
                </div>
                <div class="col-auto"><button type="button" class="btn btn-outline-secondary remover-foto">Remover</button></div>
            </div>
        </template>

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-feira">Salvar</button>
            <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
        </div>
    </form>
</section>
<?php require __DIR__ . '/includes/rodape.php'; ?>
