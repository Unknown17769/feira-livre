<?php
session_start();
date_default_timezone_set('America/Sao_Paulo');
require __DIR__ . '/../config/conexao.php';

const PASTA_UPLOADS = __DIR__ . '/../uploads/';
const TAMANHO_MAXIMO = 2 * 1024 * 1024; // 2 MB por foto
const DIAS_ALERTA = 7;

// Evita XSS ao escrever dados na página
function e($texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

function moeda($valor): string
{
    return 'R$ ' . number_format((float) $valor, 2, ',', '.');
}

function quantidade($valor): string
{
    $texto = number_format((float) $valor, 2, ',', '.');
    return str_ends_with($texto, ',00') ? substr($texto, 0, -3) : $texto;
}

function dataBr(string $data): string
{
    return date('d/m/Y', strtotime($data));
}

// Devolve [chave, texto, cor do Bootstrap] conforme o prazo de validade
function statusValidade(string $data): array
{
    $hoje = new DateTime('today');
    $dias = (int) $hoje->diff(new DateTime($data))->format('%r%a');

    if ($dias < 0) {
        return ['vencido', 'Vencido', 'danger'];
    }
    if ($dias === 0) {
        return ['alerta', 'Vence hoje', 'warning'];
    }
    if ($dias <= DIAS_ALERTA) {
        return ['alerta', "Vence em $dias dia" . ($dias > 1 ? 's' : ''), 'warning'];
    }
    return ['ok', 'No prazo', 'success'];
}

function mensagem(string $texto, string $tipo = 'success'): void
{
    $_SESSION['mensagens'][] = [$tipo, $texto];
}

function redirecionar(string $pagina): never
{
    header("Location: $pagina");
    exit;
}

// Proteção contra envio de formulários por outros sites (CSRF)
function token(): string
{
    return $_SESSION['token'] ??= bin2hex(random_bytes(32));
}

function campoToken(): string
{
    return '<input type="hidden" name="token" value="' . token() . '">';
}

function exigirPost(string $volta): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirecionar($volta);
    }
    // Se o envio passar do post_max_size, o PHP entrega o $_POST vazio
    if (empty($_POST)) {
        mensagem('Envio muito grande. Anexe menos fotos de cada vez.', 'danger');
        redirecionar($volta);
    }
    if (!hash_equals(token(), (string) ($_POST['token'] ?? ''))) {
        mensagem('Sessão expirada. Tente novamente.', 'danger');
        redirecionar($volta);
    }
}

function apagarArquivo(string $caminho): void
{
    $arquivo = PASTA_UPLOADS . basename($caminho);
    if (is_file($arquivo)) {
        unlink($arquivo);
    }
}
