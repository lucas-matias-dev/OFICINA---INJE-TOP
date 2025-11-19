<?php
// ARQUIVO: config.php
// Objetivo: Estabelecer conexão segura com o banco e definir constantes globais.

// Configurações do Banco de Dados
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); // Senha vazia padrão em ambientes locais (XAMPP/WAMP)
define('DB_NAME', 'oficina_preparacao');

// Configurações de Erros (Essencial para depuração)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Conexão PDO com Tratamento de Exceção (Try-Catch)
try {
    $conn = new PDO("mysql:host=". DB_HOST. ";dbname=". DB_NAME. ";charset=utf8mb4", DB_USER, DB_PASS);
    
    // Configura o PDO para lançar exceções em caso de erro (Critical para debugging)
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Define o modo de fetch padrão para array associativo (mais legível que numérico)
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    // Em produção, jamais exibir o $e->getMessage() diretamente ao usuário final por segurança.
    // Gravar em log e mostrar mensagem genérica.
    die("Erro crítico de conexão com o banco de dados. Contate o suporte.");
}

// Funções Auxiliares Globais (Opcional)
function formatarMoeda($valor) {
    return "R$ ". number_format($valor, 2, ',', '.');
}
?>