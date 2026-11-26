<?php
require __DIR__ . '/includes/funcoes.php';

$id = (int) ($_POST['codproduto'] ?? 0);
$formulario = $id ? "produto_form.php?id=$id" : 'produto_form.php';
exigirPost('index.php');

$nome = trim((string) ($_POST['nomeproduto'] ?? ''));
$codtipo = (int) ($_POST['codtipofk'] ?? 0);
$textoQtd = trim((string) ($_POST['quantidade'] ?? ''));
$textoValor = trim((string) ($_POST['valor'] ?? ''));
$data = (string) ($_POST['datavencimento'] ?? '');

// "R$ 1.234,56" -> "1234.56"
$qtd = str_replace(',', '.', $textoQtd);
$valor = str_replace(['R$', ' ', "\u{00A0}", '.'], '', $textoValor);
$valor = str_replace(',', '.', $valor);

// Validação no servidor (a do JavaScript pode ser contornada)
$erros = [];
if ($nome === '' || mb_strlen($nome) > 150) {
    $erros[] = 'Informe o nome do produto (até 150 caracteres).';
}
$consulta = $pdo->prepare('SELECT COUNT(*) FROM tipoproduto WHERE codtipo = ?');
$consulta->execute([$codtipo]);
if (!$consulta->fetchColumn()) {
    $erros[] = 'Selecione um tipo de produto.';
}
if (!preg_match('/^\d{1,8}(\.\d{1,2})?$/', $qtd)) {
    $erros[] = 'Quantidade inválida.';
}
if (!preg_match('/^\d{1,8}(\.\d{1,2})?$/', $valor) || (float) $valor <= 0) {
    $erros[] = 'Valor inválido.';
}
$d = DateTime::createFromFormat('Y-m-d', $data);
if (!$d || $d->format('Y-m-d') !== $data || $data < '2000-01-01' || $data > '2100-12-31') {
    $erros[] = 'Data de vencimento inválida.';
}

if ($erros) {
    foreach ($erros as $erro) {
        mensagem($erro, 'danger');
    }
    $_SESSION['formulario'] = [
        'nomeproduto' => $nome, 'codtipofk' => $codtipo, 'quantidade' => $textoQtd,
        'valor' => $textoValor, 'datavencimento' => $data,
    ];
    redirecionar($formulario);
}

$novosArquivos = [];
try {
    $pdo->beginTransaction();

    if ($id) {
        $existe = $pdo->prepare('SELECT COUNT(*) FROM produto WHERE codproduto = ?');
        $existe->execute([$id]);
        if (!$existe->fetchColumn()) {
            throw new RuntimeException('Produto inexistente');
        }
        $pdo->prepare('UPDATE produto SET nomeproduto = ?, quantidade = ?, valor = ?, datavencimento = ?, codtipofk = ? WHERE codproduto = ?')
            ->execute([$nome, $qtd, $valor, $data, $codtipo, $id]);

        $atualizar = $pdo->prepare('UPDATE fotos SET descricao = ? WHERE codfoto = ? AND codprodutofk = ?');
        foreach ((array) ($_POST['descricao_atual'] ?? []) as $codfoto => $descricao) {
            $atualizar->execute([mb_substr(trim((string) $descricao), 0, 255), (int) $codfoto, $id]);
        }
        $codproduto = $id;
    } else {
        $pdo->prepare('INSERT INTO produto (nomeproduto, quantidade, valor, datavencimento, codtipofk) VALUES (?, ?, ?, ?, ?)')
            ->execute([$nome, $qtd, $valor, $data, $codtipo]);
        $codproduto = (int) $pdo->lastInsertId();
    }

    // Upload das múltiplas fotos
    $extensoes = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp'];
    $inserir = $pdo->prepare('INSERT INTO fotos (descricao, caminhofoto, codprodutofk) VALUES (?, ?, ?)');
    $detector = new finfo(FILEINFO_MIME_TYPE);

    foreach ((array) ($_FILES['fotos']['name'] ?? []) as $i => $original) {
        $erroUpload = $_FILES['fotos']['error'][$i];
        if ($erroUpload === UPLOAD_ERR_NO_FILE) {
            continue;
        }
        $temporario = $_FILES['fotos']['tmp_name'][$i];
        // O tipo é conferido pelo conteúdo do arquivo, não pelo nome
        $mime = $erroUpload === UPLOAD_ERR_OK ? $detector->file($temporario) : '';

        if (!isset($extensoes[$mime]) || $_FILES['fotos']['size'][$i] > TAMANHO_MAXIMO || !getimagesize($temporario)) {
            mensagem("A foto \"$original\" não foi enviada: use uma imagem de até 2 MB.", 'warning');
            continue;
        }
        $arquivo = bin2hex(random_bytes(16)) . '.' . $extensoes[$mime];
        if (!move_uploaded_file($temporario, PASTA_UPLOADS . $arquivo)) {
            mensagem("Não foi possível gravar a foto \"$original\".", 'warning');
            continue;
        }
        $novosArquivos[] = $arquivo;
        $descricao = mb_substr(trim((string) ($_POST['descricoes'][$i] ?? '')), 0, 255);
        $inserir->execute([$descricao, "uploads/$arquivo", $codproduto]);
    }

    $pdo->commit();
    mensagem($id ? 'Produto atualizado com sucesso.' : 'Produto cadastrado com sucesso.');
} catch (Throwable $erro) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    array_map('apagarArquivo', $novosArquivos);
    error_log($erro->getMessage());
    mensagem('Erro ao salvar o produto.', 'danger');
}

redirecionar('index.php');
