<?php
// teste_deepseek_php.php
require_once 'config.php';

echo "🚀 Testando conexão com DeepSeek API...\n\n";

// Sua chave da DeepSeek (coloque aqui ou no .env)
$api_key = "sk-15549063f895491ea19e799b20e31a19";  // Substitua pela sua chave

$url = "https://api.deepseek.com/v1/chat/completions";  // URL da DeepSeek [citation:5]

$data = [
    'model' => 'deepseek-chat',  // Modelo de chat [citation:1][citation:5]
    'messages' => [
        [
            'role' => 'system',
            'content' => 'Você é um tutor de Python. Responda de forma concisa.'
        ],
        [
            'role' => 'user',
            'content' => 'O que é uma lista em Python? Dê um exemplo simples.'
        ]
    ],
    'temperature' => 0.7,
    'max_tokens' => 200,
    'stream' => false  // Desativar streaming para teste [citation:7]
];

$ch = curl_init($url);

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $api_key  // Autenticação Bearer Token [citation:5]
    ],
    CURLOPT_POSTFIELDS => json_encode($data),
    CURLOPT_TIMEOUT => 30,
    CURLOPT_SSL_VERIFYPEER => true  // Manter verificação SSL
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
    
    echo "✅ CONEXÃO BEM-SUCEDIDA!\n\n";
    echo "📝 RESPOSTA DA DEEPSEEK:\n";
    echo "========================\n";
    echo $result['choices'][0]['message']['content'] ?? "Sem conteúdo retornado";
    echo "\n========================\n\n";
    
    // Mostrar estatísticas de uso
    if (isset($result['usage'])) {
        echo "📊 Tokens usados: " . $result['usage']['total_tokens'] . "\n";
    }
}

curl_close($ch);