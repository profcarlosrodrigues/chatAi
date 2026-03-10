<?php
/**
 * VERIFICADOR DE USO E SALDO DEEPSEEK
 * 
 * Este script mostra:
 * ✅ Saldo disponível em CNY/USD
 * ✅ Estimativa de tokens que podem ser usados
 * ✅ Histórico aproximado de uso
 */

// ==========================================
// CONFIGURAÇÃO - COLE SUA CHAVE AQUI
// ==========================================
$api_key = "sk-15549063f895491ea19e799b20e31a19";

// Preços da DeepSeek (por 1M tokens) [citation:9]
$PRECO_INPUT = 0.14;      // $0.14 USD por 1M tokens de entrada
$PRECO_OUTPUT = 0.28;     // $0.28 USD por 1M tokens de saída
$TAXA_CONVERSAO = 0.14;    // 1 CNY ≈ 0.14 USD (aproximado)

echo "============================================\n";
echo "💰 VERIFICADOR DE USO DEEPSEEK\n";
echo "============================================\n\n";

// ==========================================
// FUNÇÃO PARA CHAMAR API
// ==========================================
function chamarAPI($endpoint, $api_key) {
    $ch = curl_init("https://api.deepseek.com/" . $endpoint);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            'Accept: application/json',
            'Authorization: Bearer ' . trim($api_key)
        ],
        CURLOPT_TIMEOUT => 30
    ]);
    
    $resposta = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    return [
        'resposta' => json_decode($resposta, true),
        'http_code' => $httpCode
    ];
}

// ==========================================
// 1. VERIFICAR SALDO ATUAL
// ==========================================
echo "📡 Consultando saldo atual...\n";

$resultado = chamarAPI('user/balance', $api_key);

if ($resultado['http_code'] !== 200) {
    echo "❌ Erro ao consultar saldo: Código " . $resultado['http_code'] . "\n";
    exit(1);
}

$dados = $resultado['resposta'];

if (!isset($dados['balance_infos'])) {
    echo "❌ Resposta inválida da API\n";
    print_r($dados);
    exit(1);
}

echo "✅ Saldo consultado com sucesso!\n\n";

// ==========================================
// 2. EXIBIR INFORMAÇÕES DE SALDO
// ==========================================
echo "📊 INFORMAÇÕES DE SALDO:\n";
echo str_repeat('─', 50) . "\n";

foreach ($dados['balance_infos'] as $balance) {
    $moeda = $balance['currency'];
    $total = floatval($balance['total_balance']);
    $gratis = floatval($balance['granted_balance']);
    $pago = floatval($balance['topped_up_balance']);
    
    echo "💰 Moeda: $moeda\n";
    echo "   Saldo TOTAL: " . number_format($total, 2) . " $moeda\n";
    echo "   ├─ Créditos gratuitos: " . number_format($gratis, 2) . " $moeda\n";
    echo "   └─ Créditos pagos: " . number_format($pago, 2) . " $moeda\n\n";
    
    // Converter para USD se for CNY
    $total_usd = $total;
    if ($moeda === 'CNY') {
        $total_usd = $total * $TAXA_CONVERSAO;
        echo "   💵 Equivalente em USD: $" . number_format($total_usd, 2) . "\n\n";
    }
    
    // ==========================================
    // 3. ESTIMAR TOKENS DISPONÍVEIS
    // ==========================================
    echo "   📈 ESTIMATIVA DE TOKENS DISPONÍVEIS:\n";
    
    // Tokens de entrada (mais baratos)
    $tokens_entrada = floor(($total_usd * 1000000) / $PRECO_INPUT);
    // Tokens de saída (mais caros)
    $tokens_saida = floor(($total_usd * 1000000) / $PRECO_OUTPUT);
    // Média ponderada (considerando 70% entrada, 30% saída)
    $preco_medio = ($PRECO_INPUT * 0.7) + ($PRECO_OUTPUT * 0.3);
    $tokens_medio = floor(($total_usd * 1000000) / $preco_medio);
    
    echo "      ├─ Apenas entrada (mais econômico): ~" . number_format($tokens_entrada) . " tokens\n";
    echo "      ├─ Apenas saída (mais caro): ~" . number_format($tokens_saida) . " tokens\n";
    echo "      └─ Uso misto (70% entrada/30% saída): ~" . number_format($tokens_medio) . " tokens\n";
    
    // Exemplos práticos
    echo "\n   💡 EXEMPLOS PRÁTICOS:\n";
    echo "      ├─ Perguntas simples (~100 tokens): ~" . floor($tokens_medio / 100) . " perguntas\n";
    echo "      ├─ Respostas médias (~500 tokens): ~" . floor($tokens_medio / 500) . " respostas\n";
    echo "      └─ Conversas longas (~2000 tokens): ~" . floor($tokens_medio / 2000) . " conversas\n";
}

echo str_repeat('─', 50) . "\n\n";

// ==========================================
// 4. SIMULAR GASTO DE UMA CONSULTA
// ==========================================
echo "📊 SIMULAÇÃO DE CONSUMO:\n";

// Fazer uma consulta de teste para ver gasto real
$teste_chat = [
    'model' => 'deepseek-chat',
    'messages' => [
        ['role' => 'user', 'content' => 'Teste rápido de token']
    ],
    'max_tokens' => 10
];

$ch = curl_init("https://api.deepseek.com/v1/chat/completions");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $api_key
    ],
    CURLOPT_POSTFIELDS => json_encode($teste_chat)
]);

$resposta_chat = curl_exec($ch);
$dados_chat = json_decode($resposta_chat, true);

if (isset($dados_chat['usage'])) {
    $tokens_prompt = $dados_chat['usage']['prompt_tokens'];
    $tokens_completion = $dados_chat['usage']['completion_tokens'];
    $tokens_total = $dados_chat['usage']['total_tokens'];
    
    $custo_prompt = ($tokens_prompt / 1000000) * $PRECO_INPUT;
    $custo_completion = ($tokens_completion / 1000000) * $PRECO_OUTPUT;
    $custo_total = $custo_prompt + $custo_completion;
    
    echo "   Última consulta (teste):\n";
    echo "   ├─ Tokens de entrada: $tokens_prompt\n";
    echo "   ├─ Tokens de saída: $tokens_completion\n";
    echo "   ├─ Total: $tokens_total tokens\n";
    echo "   └─ Custo: $" . number_format($custo_total, 6) . " USD\n";
}

// ==========================================
// 5. RECOMENDAÇÕES
// ==========================================
echo "\n💡 RECOMENDAÇÕES:\n";
if ($total > 0) {
    if ($gratis > 0) {
        echo "✅ Você tem créditos promocionais! Use-os primeiro.\n";
    }
    echo "✅ Saldo disponível. Pode continuar usando a API.\n";
    echo "📌 Para monitorar gastos em tempo real: https://platform.deepseek.com/usage\n";
} else {
    echo "❌ Saldo zerado. Recarregue em: https://platform.deepseek.com/topup\n";
}

echo "\n============================================\n";