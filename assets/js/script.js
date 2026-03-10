// assets/js/script.js
document.addEventListener('DOMContentLoaded', function() {
    const chatForm = document.getElementById('chatForm');
    const messageInput = document.getElementById('messageInput');
    const chatMessages = document.getElementById('chatMessages');
    const sendButton = document.getElementById('sendButton');
    const loadingSpinner = document.getElementById('loadingSpinner');
    const requestCountSpan = document.getElementById('requestCount');

    // Função para adicionar mensagem ao chat
    function addMessage(message, isUser = false) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `message ${isUser ? 'user' : 'assistant'}`;
        
        const avatar = document.createElement('div');
        avatar.className = 'message-avatar';
        avatar.innerHTML = isUser ? '<i class="bi bi-person"></i>' : '<i class="bi bi-robot"></i>';
        
        const content = document.createElement('div');
        content.className = 'message-content';
        
        const strong = document.createElement('strong');
        strong.textContent = isUser ? 'Você:' : 'Assistente:';
        
        const paragraph = document.createElement('div');
        
        if (!isUser) {
            // Processar blocos de código na resposta
            const formattedMessage = formatMessage(message);
            paragraph.innerHTML = formattedMessage;
            
            // Aplicar syntax highlighting
            paragraph.querySelectorAll('pre code').forEach((block) => {
                hljs.highlightElement(block);
            });
        } else {
            paragraph.textContent = message;
        }
        
        content.appendChild(strong);
        content.appendChild(paragraph);
        
        messageDiv.appendChild(avatar);
        messageDiv.appendChild(content);
        
        chatMessages.appendChild(messageDiv);
        
        // Scroll para a nova mensagem
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    // Função para formatar mensagens com blocos de código
    function formatMessage(message) {
        // Substituir blocos de código markdown
        let formatted = message.replace(/```(\w+)?\n([\s\S]*?)```/g, function(match, lang, code) {
            lang = lang || 'python';
            return `<pre><code class="language-${lang}">${escapeHtml(code.trim())}</code></pre>`;
        });
        
        // Substituir código inline
        formatted = formatted.replace(/`([^`]+)`/g, '<code>$1</code>');
        
        // Converter quebras de linha para <br>
        formatted = formatted.replace(/\n/g, '<br>');
        
        return formatted;
    }

    // Função para escapar HTML
    function escapeHtml(unsafe) {
        return unsafe
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    // Função para atualizar contador de requisições
    function updateRequestCount(count) {
        if (requestCountSpan) {
            requestCountSpan.textContent = `Requisições: ${count}/${MAX_REQUESTS_PER_HOUR}`;
        }
    }

    // Enviar mensagem
    chatForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const message = messageInput.value.trim();
        
        if (!message) {
            alert('Por favor, digite uma pergunta.');
            return;
        }
        
        // Desabilitar input e botão durante envio
        messageInput.disabled = true;
        sendButton.disabled = true;
        loadingSpinner.classList.remove('d-none');
        
        // Adicionar mensagem do usuário ao chat
        addMessage(message, true);
        
        // Limpar input
        messageInput.value = '';
        
        try {
            const response = await fetch('api/chat.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ message: message })
            });
            
            const data = await response.json();
            
            if (!response.ok) {
                throw new Error(data.error || 'Erro ao processar requisição');
            }
            
            if (data.success) {
                addMessage(data.response);
            } else {
                addMessage('Desculpe, ocorreu um erro. Tente novamente mais tarde.');
            }
            
        } catch (error) {
            console.error('Erro:', error);
            addMessage('Erro: ' + error.message);
        } finally {
            // Reabilitar input e botão
            messageInput.disabled = false;
            sendButton.disabled = false;
            loadingSpinner.classList.add('d-none');
            messageInput.focus();
            
            // Atualizar contador (simulado)
            const currentCount = parseInt(requestCountSpan.textContent.split('/')[0].split(':')[1].trim()) + 1;
            updateRequestCount(currentCount);
        }
    });

    // Permitir envio com Ctrl+Enter
    messageInput.addEventListener('keydown', function(e) {
        if (e.ctrlKey && e.key === 'Enter') {
            chatForm.dispatchEvent(new Event('submit'));
        }
    });
});