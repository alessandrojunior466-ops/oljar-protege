<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Chatbot - Olhar que Protege</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            color: #111827;
            margin: 0;
            padding: 24px 16px;
        }

        .chat-container {
            max-width: 680px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
        }

        .chat-header {
            background: #111827;
            color: #ffffff;
            padding: 16px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .chat-header h1 {
            font-size: 18px;
            margin: 0;
        }

        .chat-header small {
            color: #9ca3af;
            font-size: 12px;
        }

        .btn-new-session {
            background: #374151;
            color: #ffffff;
            border: none;
            border-radius: 6px;
            padding: 8px 12px;
            font-size: 13px;
            cursor: pointer;
        }

        .btn-new-session:hover {
            background: #4b5563;
        }

        #chat-box {
            height: 400px;
            overflow-y: auto;
            padding: 18px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            background: #f9fafb;
        }

        .msg {
            max-width: 82%;
            padding: 10px 14px;
            border-radius: 10px;
            line-height: 1.45;
            font-size: 14px;
            word-wrap: break-word;
            white-space: pre-line;
        }

        .msg.user {
            align-self: flex-end;
            background: #2563eb;
            color: #ffffff;
            border-bottom-right-radius: 2px;
        }

        .msg.bot {
            align-self: flex-start;
            background: #e5e7eb;
            color: #111827;
            border-bottom-left-radius: 2px;
        }

        .msg-meta {
            display: block;
            margin-top: 4px;
            font-size: 11px;
            opacity: 0.72;
        }

        #chat-form {
            display: flex;
            gap: 10px;
            padding: 14px 16px;
            border-top: 1px solid #e5e7eb;
            background: #ffffff;
        }

        #message-input {
            flex: 1;
            padding: 11px 14px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
        }

        #message-input:focus {
            border-color: #2563eb;
        }

        #send-btn {
            padding: 11px 18px;
            background: #2563eb;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
        }

        #send-btn:hover:not(:disabled) {
            background: #1d4ed8;
        }

        #send-btn:disabled,
        #message-input:disabled {
            opacity: 0.65;
            cursor: not-allowed;
        }
    </style>
</head>
<body>
    <div class="chat-container">
        <div class="chat-header">
            <div>
                <h1>Chatbot</h1>
                <small id="session-label">Sessão: nova</small>
            </div>
            <button type="button" class="btn-new-session" id="new-session-btn">Nova conversa</button>
        </div>

        <div id="chat-box">
            <div class="msg bot">
                Olá! Digite uma mensagem abaixo para começar a conversar.
            </div>
        </div>

        <form id="chat-form">
            <input
                type="text"
                id="message-input"
                placeholder="Digite sua mensagem..."
                autocomplete="off"
                required
            >
            <button type="submit" id="send-btn">Enviar</button>
        </form>
    </div>

    <script>
        const chatBox = document.getElementById('chat-box');
        const form = document.getElementById('chat-form');
        const input = document.getElementById('message-input');
        const sendBtn = document.getElementById('send-btn');
        const newSessionBtn = document.getElementById('new-session-btn');
        const sessionLabel = document.getElementById('session-label');

        const apiUrl = @json(url('/api/v1/chatbot/message'));
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

        let sessionId = localStorage.getItem('chatbot_session_id') || null;
        updateSessionLabel();

        function updateSessionLabel() {
            sessionLabel.textContent = sessionId
                ? `Sessão: ${sessionId.slice(0, 8)}...`
                : 'Sessão: nova';
        }

        function appendMessage(text, sender, intent = null) {
            const div = document.createElement('div');
            div.className = `msg ${sender}`;
            div.textContent = text;

            if (sender === 'bot' && intent) {
                const meta = document.createElement('span');
                meta.className = 'msg-meta';
                meta.textContent = `intent: ${intent}`;
                div.appendChild(meta);
            }

            chatBox.appendChild(div);
            chatBox.scrollTop = chatBox.scrollHeight;
        }

        newSessionBtn.addEventListener('click', () => {
            sessionId = null;
            localStorage.removeItem('chatbot_session_id');
            updateSessionLabel();
            chatBox.innerHTML = '<div class="msg bot">Nova conversa iniciada. Como posso ajudar?</div>';
            input.focus();
        });

        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            const message = input.value.trim();
            if (!message) return;

            appendMessage(message, 'user');
            input.value = '';
            input.disabled = true;
            sendBtn.disabled = true;

            try {
                const response = await fetch(apiUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        ...(csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {}),
                    },
                    body: JSON.stringify({
                        message,
                        session_id: sessionId,
                    }),
                });

                const data = await response.json();

                if (!response.ok) {
                    appendMessage(data.message || 'Não foi possível obter resposta do servidor.', 'bot', 'erro');
                    return;
                }

                if (data.session_id) {
                    sessionId = data.session_id;
                    localStorage.setItem('chatbot_session_id', sessionId);
                    updateSessionLabel();
                }

                appendMessage(data.reply ?? 'Sem resposta.', 'bot', data.intent ?? null);
            } catch (error) {
                appendMessage('Erro de conexão ao tentar falar com o chatbot.', 'bot', 'rede');
            } finally {
                input.disabled = false;
                sendBtn.disabled = false;
                input.focus();
            }
        });
    </script>
</body>
</html>