<?php
// api/chat.php
require_once '../config.php';

// Verificar rate limiting
if ($_SESSION['request_count'] >= MAX_REQUESTS_PER_HOUR) {
    http_response_code(429);
    echo json_encode(['error' => 'Limite de requisições excedido. Tente novamente mais tarde.']);
    exit;
}

// Verificar método da requisição
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Método não permitido']);
    exit;
}

// Obter e validar dados
$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['message']) || empty(trim($input['message']))) {
    http_response_code(400);
    echo json_encode(['error' => 'Mensagem não fornecida']);
    exit;
}

$message = trim($input['message']);

// Sanitizar entrada
$message = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');

// Preparar prompt para programação Python
$systemPrompt = "Você é um tutor de programação Python. Responda perguntas sobre Python, explicando conceitos, sugerindo melhorias e ajudando com problemas de código. Forneça exemplos curtos quando relevante, mas evite dar código muito extenso. Foque em ensinar os conceitos em vez de apenas fornecer a solução completa.";

try {
    $ch = curl_init($_ENV['API_URL']);
    
    $data = [
        //'model' => 'gpt-3.5-turbo',
        // DEPOIS (opções DeepSeek) [citation:7]
        'model' => 'deepseek-chat',  // Para conversação geral
        'messages' => [
            [
                'role' => 'system',
                'content' => $systemPrompt
            ],
            [
                'role' => 'user',
                'content' => $message
            ]
        ],
        'temperature' => 0.7,
        'max_tokens' => 500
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
        throw new Exception('Erro de conexão: ' . curl_error($ch));
    }
    
    curl_close($ch);
    
    if ($httpCode !== 200) {
        throw new Exception('Erro na API: ' . $httpCode);
    }
    
    $result = json_decode($response, true);
    
    // Incrementar contagem de requisições
    $_SESSION['request_count']++;
    
    echo json_encode([
        'success' => true,
        'response' => $result['choices'][0]['message']['content']
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Erro ao processar requisição: ' . $e->getMessage()]);
}
?>