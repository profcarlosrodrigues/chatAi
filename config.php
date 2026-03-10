<?php
// config.php
require_once 'vendor/autoload.php';

use Dotenv\Dotenv;

// Carregar variáveis de ambiente
$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

// Configurações de segurança
header("X-Frame-Options: DENY");
header("X-Content-Type-Options: nosniff");
header("X-XSS-Protection: 1; mode=block");

// Configuração de sessão
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 1);

session_start();

// Rate limiting simples
if (!isset($_SESSION['last_request'])) {
    $_SESSION['last_request'] = time();
    $_SESSION['request_count'] = 0;
}

// Reset contagem após 1 hora
if (time() - $_SESSION['last_request'] > 3600) {
    $_SESSION['request_count'] = 0;
    $_SESSION['last_request'] = time();
}

define('MAX_REQUESTS_PER_HOUR', 20);

// DEPOIS (com DeepSeek)
define('API_URL', 'https://api.deepseek.com/v1/chat/completions');  // [citation:7]
// DEEPSEEK_API_KEY=sua-chave-deepseek
?>