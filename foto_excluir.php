<?php
require __DIR__ . '/includes/funcoes.php';
exigirPost('index.php');

$id = (int) ($_POST['id'] ?? 0);
$consulta = $pdo->prepare('SELECT * FROM fotos WHERE codfoto = ?');
$consulta->execute([$id]);
$foto = $consulta->fetch();

if (!$foto) {
    mensagem('Foto não encontrada.', 'danger');
    redirecionar('index.php');
}

$pdo->prepare('DELETE FROM fotos WHERE codfoto = ?')->execute([$id]);
apagarArquivo($foto['caminhofoto']);
mensagem('Foto excluída.');
redirecionar('produto_form.php?id=' . (int) $foto['codprodutofk']);
