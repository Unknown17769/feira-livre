<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo) ?> | Feira Livre</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
<header>
    <nav class="navbar navbar-expand-md navbar-dark barra-feira">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">🧺 Feira Livre</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                    aria-controls="menu" aria-expanded="false" aria-label="Abrir menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link <?= $pagina === 'produtos' ? 'active' : '' ?>" href="index.php">Produtos</a></li>
                    <li class="nav-item"><a class="nav-link <?= $pagina === 'novo' ? 'active' : '' ?>" href="produto_form.php">Novo produto</a></li>
                    <li class="nav-item"><a class="nav-link <?= $pagina === 'tipos' ? 'active' : '' ?>" href="tipos.php">Tipos de produto</a></li>
                </ul>
            </div>
        </div>
    </nav>
</header>
<main class="container py-4 flex-grow-1">
<?php foreach ($_SESSION['mensagens'] ?? [] as [$tipo, $texto]): ?>
    <div class="alert alert-<?= e($tipo) ?> alert-dismissible fade show" role="alert">
        <?= e($texto) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
    </div>
<?php endforeach; unset($_SESSION['mensagens']); ?>
