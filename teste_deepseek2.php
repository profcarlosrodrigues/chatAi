<?php
/**
 * TESTE DA API DEEPSEEK
 * Arquivo simples para verificar se a conexão com a DeepSeek está funcionando
 */

echo "==================================\n";
echo "🚀 TESTE DA API DEEPSEEK\n";
echo "==================================\n\n";

// ==========================================
// 1. COLE SUA CHAVE API AQUI
// ==========================================
// 👇 SUBSTITUA pelo valor da sua chave real (copiada do site da DeepSeek)
$api_key = "sk-15549063f895491ea19e799b20e31a19";

// Verificar se a chave foi alterada
if ($api_key == "") {
    echo "❌ ERRO: Você precisa colocar sua chave API!\n";
    echo "  1. Acesse: https://platform.deepseek.com/api_keys\n";
    echo "  2. Crie uma nova chave\n";
    echo "  3. Copie e cole no lugar de 'sk-sua-chave-aqui'\n\n";
    exit(1);
}

// Mostrar os primeiros caracteres da chave (segurança)
echo "🔑 Chave API: " . substr($api_key, 0, 10) . "... (oculto por segurança)\n\n";

// ==========================================
// 2. CONFIGURAÇÃO DA REQUISIÇÃO
// ==========================================
$url = "https://api.deepseek.com/v1/chat/completions";

$data = [
    'model' => 'deepseek-chat',  // Modelo de chat (também pode ser 'deepseek-reasoner')
    'messages' => [
        [
            'role' => 'system',
            'content' => 'Você é um assistente útil que responde em português de forma clara e concisa.'
        ],
        [
            'role' => 'user',
            'content' => 'Explique o que é Python em 3 frases curtas.'
        ]
    ],
    'temperature' => 0.7,
    'max_tokens' => 150,
    'stream' => false  // Importante: false para teste
];

echo "📤 Enviando requisição para DeepSeek...\n";
echo "   Modelo: deepseek-chat\n";
echo "   Pergunta: 'Explique o que é Python em 3 frases curtas.'\n\n";

// ==========================================
// 3. ENVIAR REQUISIÇÃO VIA CURL
// ==========================================
$ch = curl_init($url);

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json',
        'Authorization: Bearer ' . trim($api_key)  // trim remove espaços extras
    ],
    CURLOPT_POSTFIELDS => json_encode($data),
    CURLOPT_TIMEOUT => 30,
    CURLOPT_SSL_VERIFYPEER => true,  // Manter verificação SSL
    CURLOPT_VERBOSE => false
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);

curl_close($ch);

// ==========================================
// 4. ANALISAR RESPOSTA
// ==========================================
echo "📥 Resposta recebida (código HTTP: $httpCode)\n\n";

if ($error) {
    echo "❌ ERRO DE CONEXÃO:\n";
    echo "   $error\n";
    exit(1);
}

if ($httpCode == 200) {
    // Sucesso!
    $result = json_decode($response, true);
    
    echo "✅ SUCESSO! Conexão com DeepSeek funcionando!\n\n";
    
    echo "📝 RESPOSTA DA DEEPSEEK:\n";
    echo "----------------------------------------\n";
    echo $result['choices'][0]['message']['content'] ?? "Sem conteúdo";
    echo "\n----------------------------------------\n\n";
    
    // Estatísticas de uso
    if (isset($result['usage'])) {
        echo "📊 ESTATÍSTICAS:\n";
        echo "   Tokens de entrada: " . $result['usage']['prompt_tokens'] . "\n";
        echo "   Tokens de saída: " . $result['usage']['completion_tokens'] . "\n";
        echo "   Total: " . $result['usage']['total_tokens'] . " tokens\n";
    }
    
} else {
    // Erro
    echo "❌ FALHA NA CONEXÃO!\n\n";
    echo "Código HTTP: $httpCode\n";
    
    if ($httpCode == 401) {
        echo "🔑 ERRO DE AUTENTICAÇÃO: Sua chave API é inválida\n";
        echo "   Solução: Gere uma nova chave em https://platform.deepseek.com/api_keys\n";
    } elseif ($httpCode == 429) {
        echo "⏰ LIMITE EXCEDIDO: Muitas requisições ou sem créditos\n";
        echo "   Solução: Verifique seu saldo em https://platform.deepseek.com/balance\n";
    } elseif ($httpCode >= 500) {
        echo "🔧 ERRO NO SERVIDOR: A DeepSeek pode estar ocupada\n";
        echo "   Solução: Tente novamente em alguns minutos\n";
    }
    
    echo "\n📋 DETALHES DO ERRO:\n";
    $error_details = json_decode($response, true);
    print_r($error_details);
}

echo "\n==================================\n";
echo "🏁 FIM DO TESTE\n";
echo "==================================\n";