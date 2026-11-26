<?php
// Ajuste aqui se o seu MySQL tiver outro usuário ou senha (padrão do XAMPP: root sem senha)
const DB_HOST = 'localhost';
const DB_NOME = 'feira_livre';
const DB_USUARIO = 'root';
const DB_SENHA = '';

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NOME . ';charset=utf8mb4',
        DB_USUARIO,
        DB_SENHA,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit('Erro ao conectar ao banco de dados. Verifique se o MySQL está ligado e se o arquivo database/feira_livre.sql foi importado.');
}
