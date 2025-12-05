<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


$host   = 'localhost';
$banco  = 'rede';
$usuario = 'root';
$senha   = ''; 

try {
    $pdo = new PDO("mysql:host=$host;dbname=$banco;charset=utf8mb4", $usuario, $senha);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Erro na conexão com o banco de dados: ' . $e->getMessage());
}


define('BASE_PATH', dirname(__DIR__));              // pasta /AVALIAÇÃO 3ª ETAPA
define('BASE_URL', '/AVALIACAO_3_ETAPA/publico');  