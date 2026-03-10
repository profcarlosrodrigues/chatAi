<?php
// teste_api.php
require_once 'config.php';
require_once 'vendor/autoload.php';

use Dotenv\Dotenv;

echo "🔍 Testando conexão com DeepSeek...\n\n";

// Verificar se a chave existe
if (!isset($_ENV['DEEPSEEK_API_KEY']) || empty($_ENV['DEEPSEEK_API_KEY'])) {
    die("❌ ERRO: DEEPSEEK_API_KEY não encontrada no arquivo .env\n");
}

if ($_ENV['DEEPSEEK_API_KEY'] == "sua-chave-deepseek-aqui") {
    die("❌ ERRO: Você precisa colocar sua chave REAL no arquivo .env\n");
}

echo "✅ Chave da API encontrada\n";

// Teste simples com a API
$ch = curl_init($_ENV['API_URL']);

$data = [
    'model' => 'deepseek-chat',
    'messages' => [
        [
            'role' => 'user',
            'content' => 'Responda apenas com a palavra "funcionando" se esta mensagem for recebida.'
        ]
    ],
    'max_tokens' => 10
];

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $_ENV['DEEPSEEK_API_KEY']
    ],
    CURLOPT_POSTFIELDS => json_encode($data),
    CURLOPT_TIMEOUT => 30
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if (curl_error($ch)) {
    echo "❌ Erro de conexão: " . curl_error($ch) . "\n";
} elseif ($httpCode !== 200) {
    echo "❌ Erro na API (código $httpCode):\n";
    echo $response . "\n";
} else {
    $result = json_decode($response, true);
    $reply = $result['choices'][0]['message']['content'] ?? '';
    echo "✅ Resposta da API: " . $reply . "\n";
}

curl_close($ch);