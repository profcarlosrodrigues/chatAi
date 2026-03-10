<?php
// teste_simples.php
$api_key = "sk-15549063f895491ea19e799b20e31a19";  // COLE SUA CHAVE AQUI

$ch = curl_init("https://api.deepseek.com/v1/chat/completions");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        "Content-Type: application/json",
        "Authorization: Bearer " . $api_key
    ],
    CURLOPT_POSTFIELDS => json_encode([
        "model" => "deepseek-chat",
        "messages" => [
            ["role" => "user", "content" => "Diga 'teste funcionou' em português"]
        ]
    ])
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if ($httpCode == 200) {
    $data = json_decode($response, true);
    echo "✅ " . $data['choices'][0]['message']['content'] . "\n";
} else {
    echo "❌ Erro $httpCode: $response\n";
}



