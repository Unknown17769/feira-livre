<?php
require __DIR__ . '/includes/funcoes.php';
exigirPost('tipos.php');

$id = (int) ($_POST['id'] ?? 0);
$consulta = $pdo->prepare('SELECT COUNT(*) FROM produto WHERE codtipofk = ?');
$consulta->execute([$id]);

if ($consulta->fetchColumn() > 0) {
    mensagem('Este tipo possui produtos vinculados e não pode ser excluído.', 'danger');
} else {
    $pdo->prepare('DELETE FROM tipoproduto WHERE codtipo = ?')->execute([$id]);
    mensagem('Tipo excluído.');
}
redirecionar('tipos.php');
