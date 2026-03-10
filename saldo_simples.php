
<?php
// verificar_saldo_corrigido.php - Versão completa e corrigida

echo "============================================\n";
echo "💰 VERIFICADOR DE SALDO DEEPSEEK (CORRIGIDO)\n";
echo "============================================\n\n";

// ==========================================
// CONFIGURAÇÃO - INSIRA SUA CHAVE
// ==========================================
$api_key = "sk-15549063f895491ea19e799b20e31a19";

// Validar chave
if (strpos($api_key, 'sk-') !== 0) {
    echo "❌ ERRO: A chave API deve começar com 'sk-'\n";
    exit(1);
}

echo "🔑 Chave API: " . substr($api_key, 0, 15) . "...\n\n";

// ==========================================
// FUNÇÃO PARA CONSULTAR API
// ==========================================
function consultarDeepSeek($endpoint, $api_key) {
    $ch = curl_init("https://api.deepseek.com/" . $endpoint);
    
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            'Accept: application/json',
            'Authorization: Bearer ' . $api_key
        ],
        CURLOPT_TIMEOUT => 30,
        CURLOPT_SSL_VERIFYPEER => true
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    
    curl_close($ch);
    
    return [
        'response' => $response,
        'http_code' => $httpCode,
        'error' => $error
    ];
}

// ==========================================
// 1. CONSULTAR SALDO
// ==========================================
echo "📡 Consultando saldo...\n";
$result = consultarDeepSeek('user/balance', $api_key);

if ($result['error']) {
    echo "❌ Erro de conexão: " . $result['error'] . "\n";
    exit(1);
}

echo "Código HTTP: " . $result['http_code'] . "\n\n";

switch ($result['http_code']) {
    case 200:
        $data = json_decode($result['response'], true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            echo "❌ Erro ao decodificar resposta JSON\n";
            break;
        }
        
        echo "✅ CONSULTA BEM-SUCEDIDA!\n\n";
        echo "📊 INFORMAÇÕES DE SALDO:\n";
        echo str_repeat('-', 50) . "\n";
        
        if (isset($data['balance_infos']) && is_array($data['balance_infos'])) {
            foreach ($data['balance_infos'] as $balance) {
                $currency = $balance['currency'] ?? 'USD';
                $total = floatval($balance['total_balance'] ?? 0);
                $granted = floatval($balance['granted_balance'] ?? 0);
                $topped = floatval($balance['topped_up_balance'] ?? 0);
                
                echo "💰 Moeda: $currency\n";
                echo "   Saldo Total: $total\n";
                echo "   - Créditos Gratuitos: $granted\n";
                echo "   - Recarga Própria: $topped\n\n";
            }
            
            // Interpretação
            if ($total > 0) {
                echo "✅ CONTA ATIVA! Saldo disponível.\n";
                if ($granted > 0) {
                    echo "🎁 Você ainda tem créditos promocionais!\n";
                }
            } else {
                echo "❌ Saldo zerado. Precisa recarregar.\n";
                echo "🔗 https://platform.deepseek.com/topup\n";
            }
        } else {
            echo "Resposta inesperada:\n";
            print_r($data);
        }
        break;
        
    case 402:
        echo "❌ SALDO INSUFICIENTE!\n";
        echo "   Sua conta DeepSeek está sem créditos.\n";
        echo "   Para recarregar: https://platform.deepseek.com/topup\n";
        break;
        
    case 401:
        echo "❌ ERRO DE AUTENTICAÇÃO!\n";
        echo "   Chave API inválida. Gere uma nova:\n";
        echo "   https://platform.deepseek.com/api_keys\n";
        break;
        
    case 429:
        echo "⏰ MUITAS REQUISIÇÕES!\n";
        echo "   Aguarde alguns minutos e tente novamente.\n";
        break;
        
    default:
        echo "❌ Erro desconhecido:\n";
        echo $result['response'] . "\n";
}

echo "\n============================================\n";