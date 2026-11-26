<?php
require __DIR__ . '/includes/funcoes.php';
exigirPost('index.php');

$id = (int) ($_POST['id'] ?? 0);

$consulta = $pdo->prepare('SELECT caminhofoto FROM fotos WHERE codprodutofk = ?');
$consulta->execute([$id]);
$arquivos = $consulta->fetchAll(PDO::FETCH_COLUMN);

// Exclusão segura: fotos e produto na mesma transação, sem registros órfãos
$pdo->beginTransaction();
$pdo->prepare('DELETE FROM fotos WHERE codprodutofk = ?')->execute([$id]);
$exclusao = $pdo->prepare('DELETE FROM produto WHERE codproduto = ?');
$exclusao->execute([$id]);
$pdo->commit();

// Os arquivos só são apagados depois que o banco confirmou a exclusão
array_map('apagarArquivo', $arquivos);

if ($exclusao->rowCount()) {
    mensagem('Produto e fotos excluídos.');
} else {
    mensagem('Produto não encontrado.', 'danger');
}
redirecionar('index.php');
