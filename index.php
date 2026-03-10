<?php
// index.php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tutor Python - Assistente de Programação</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Highlight.js para syntax highlighting -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/styles/default.min.css">
    <!-- CSS customizado -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-md-10 mx-auto">
                <!-- Cabeçalho -->
                <div class="card bg-primary text-white mb-4">
                    <div class="card-body text-center">
                        <h1 class="display-4">
                            <i class="bi bi-code-square"></i> Tutor Python
                        </h1>
                        <p class="lead">
                            Tire suas dúvidas sobre programação Python. Receba explicações e exemplos práticos!
                        </p>
                    </div>
                </div>
                
                <!-- Card principal -->
                <div class="card shadow-lg">
                    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="bi bi-chat-dots"></i> Assistente de Programação Python
                        </h5>
                        <span class="badge bg-info" id="requestCount">
                            Requisições: <?php echo $_SESSION['request_count'] ?? 0; ?>/<?php echo MAX_REQUESTS_PER_HOUR; ?>
                        </span>
                    </div>
                    
                    <div class="card-body">
                        <!-- Área de mensagens -->
                        <div class="chat-container mb-3" id="chatMessages">
                            <div class="message assistant">
                                <div class="message-avatar">
                                    <i class="bi bi-robot"></i>
                                </div>
                                <div class="message-content">
                                    <strong>Assistente:</strong>
                                    <p>Olá! Sou seu tutor de Python. Faça uma pergunta sobre programação Python e eu te ajudarei a entender os conceitos!</p>
                                    <p class="text-muted small">Exemplos: "Como funciona uma lista em Python?", "Explique funções com exemplos"</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Formulário de pergunta -->
                        <form id="chatForm">
                            <div class="input-group">
                                <textarea 
                                    class="form-control" 
                                    id="messageInput" 
                                    rows="2" 
                                    placeholder="Digite sua pergunta sobre Python..."
                                    required
                                ></textarea>
                                <button class="btn btn-primary" type="submit" id="sendButton">
                                    <i class="bi bi-send"></i> Enviar
                                </button>
                            </div>
                            <div class="form-text">
                                <i class="bi bi-info-circle"></i> 
                                Limite de <?php echo MAX_REQUESTS_PER_HOUR; ?> perguntas por hora.
                                Faça perguntas claras e específicas para melhores respostas.
                            </div>
                        </form>
                        
                        <!-- Loading spinner -->
                        <div class="text-center mt-3 d-none" id="loadingSpinner">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Processando...</span>
                            </div>
                            <p class="mt-2">Consultando assistente...</p>
                        </div>
                    </div>
                </div>
                
                <!-- Dicas de uso -->
                <div class="row mt-4">
                    <div class="col-md-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title">
                                    <i class="bi bi-lightbulb text-warning"></i> Dica 1
                                </h5>
                                <p class="card-text">
                                    Seja específico em suas perguntas. Em vez de "Como faço um programa?", 
                                    pergunte "Como criar uma função que calcula média de números?"
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title">
                                    <i class="bi bi-lightbulb text-warning"></i> Dica 2
                                </h5>
                                <p class="card-text">
                                    Compartilhe seu código (sem informações sensíveis) e pergunte como melhorá-lo 
                                    ou entender melhor o que ele faz.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title">
                                    <i class="bi bi-lightbulb text-warning"></i> Dica 3
                                </h5>
                                <p class="card-text">
                                    Peça exemplos práticos e explicações passo a passo para entender 
                                    melhor os conceitos.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/highlight.min.js"></script>
    <script src="assets/js/script.js"></script>
</body>
</html>