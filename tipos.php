<?php
require __DIR__ . '/includes/funcoes.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigirPost('tipos.php');
    $id = (int) ($_POST['codtipo'] ?? 0);
    $nome = trim((string) ($_POST['nometipo'] ?? ''));

    if ($nome === '' || mb_strlen($nome) > 100) {
        mensagem('Informe o nome do tipo (até 100 caracteres).', 'danger');
    } else {
        try {
            if ($id) {
                $pdo->prepare('UPDATE tipoproduto SET nometipo = ? WHERE codtipo = ?')->execute([$nome, $id]);
                mensagem('Tipo atualizado.');
            } else {
                $pdo->prepare('INSERT INTO tipoproduto (nometipo) VALUES (?)')->execute([$nome]);
                mensagem('Tipo cadastrado.');
            }
        } catch (PDOException $erro) {
            if ($erro->getCode() !== '23000') {
                throw $erro;
            }
            mensagem('Já existe um tipo com esse nome.', 'danger');
        }
    }
    redirecionar('tipos.php');
}

$editando = ['codtipo' => 0, 'nometipo' => ''];
if (isset($_GET['id'])) {
    $consulta = $pdo->prepare('SELECT * FROM tipoproduto WHERE codtipo = ?');
    $consulta->execute([(int) $_GET['id']]);
    $editando = $consulta->fetch() ?: $editando;
}

$tipos = $pdo->query('SELECT t.codtipo, t.nometipo, COUNT(p.codproduto) AS total
                      FROM tipoproduto t LEFT JOIN produto p ON p.codtipofk = t.codtipo
                      GROUP BY t.codtipo, t.nometipo ORDER BY t.nometipo')->fetchAll();

$titulo = 'Tipos de produto';
$pagina = 'tipos';
require __DIR__ . '/includes/cabecalho.php';
?>
<h1 class="h3 mb-3">Tipos de produto</h1>
<div class="row g-3">
    <section class="col-lg-4">
        <form method="post" action="tipos.php" class="cartao p-3 formulario-validado" novalidate>
            <?= campoToken() ?>
            <input type="hidden" name="codtipo" value="<?= $editando['codtipo'] ?>">
            <label for="nometipo" class="form-label"><?= $editando['codtipo'] ? 'Editar tipo' : 'Novo tipo' ?></label>
            <input type="text" class="form-control" id="nometipo" name="nometipo" maxlength="100" required placeholder="Ex.: Frutas" value="<?= e($editando['nometipo']) ?>">
            <div class="invalid-feedback">Informe o nome do tipo.</div>
            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn btn-feira">Salvar</button>
                <?php if ($editando['codtipo']): ?><a href="tipos.php" class="btn btn-outline-secondary">Cancelar</a><?php endif; ?>
            </div>
        </form>
    </section>
    <section class="col-lg-8">
        <div class="table-responsive cartao">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-success">
                    <tr><th>Código</th><th>Nome</th><th class="text-center">Produtos</th><th class="text-end">Ações</th></tr>
                </thead>
                <tbody>
                <?php if (!$tipos): ?>
                    <tr><td colspan="4" class="text-center py-4 text-secondary">Nenhum tipo cadastrado.</td></tr>
                <?php endif; ?>
                <?php foreach ($tipos as $t): ?>
                    <tr>
                        <td><?= $t['codtipo'] ?></td>
                        <td><?= e($t['nometipo']) ?></td>
                        <td class="text-center"><?= $t['total'] ?></td>
                        <td class="text-end text-nowrap">
                            <a href="tipos.php?id=<?= $t['codtipo'] ?>" class="btn btn-sm btn-outline-primary">Editar</a>
                            <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalExcluir"
                                    data-acao="tipo_excluir.php" data-id="<?= $t['codtipo'] ?>"
                                    data-texto="Excluir o tipo &quot;<?= e($t['nometipo']) ?>&quot;?">Excluir</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
<?php require __DIR__ . '/includes/rodape.php'; ?>
