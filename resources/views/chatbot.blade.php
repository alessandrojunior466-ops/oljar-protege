<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ChatBot - Olhar que Protege</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: #c0c9ee;
            font-family: 'Montserrat', sans-serif;
            color: #1e1b4b;
            overflow-x: hidden;
            min-height: 100vh;
        }

        body.menu-open {
            overflow: hidden;
        }

        /* --- CABEÇALHO FIXO (MENU ESQ + LOGO CENTRO + BUSCA DIR) --- */
        .cabecalho {
            display: flex;
            position: fixed;
            top: clamp(12px, 2.2vw, 24px);
            left: 50%;
            transform: translateX(-50%);
            width: min(94%, 1400px);
            min-height: clamp(92px, 10.5vw, 134px);
            z-index: 1000;
            align-items: center;
            justify-content: space-between;
            background-color: #fff3e4;
            border-radius: 14px;
            padding: clamp(14px, 2vw, 22px) clamp(18px, 3vw, 34px);
            box-shadow: 0px 10px 25px rgba(0, 0, 0, 0.1);
            gap: 12px;
        }

        .logo-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            flex-shrink: 0;
        }

        .logo-img {
            width: clamp(125px, 16vw, 185px);
            height: auto;
            display: block;
        }

        .menu-toggle,
        .search-toggle {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            border: none;
            border-radius: 10px;
            background-color: rgba(137, 138, 196, 0.16);
            color: #2d2f55;
            font-size: 20px;
            cursor: pointer;
            transition: background-color 0.25s ease, transform 0.2s ease, color 0.25s ease;
            -webkit-tap-highlight-color: transparent;
            flex-shrink: 0;
        }

        .menu-toggle:hover,
        .search-toggle:hover {
            background-color: #898AC4;
            color: #ffffff;
        }

        .menu-toggle:active,
        .search-toggle:active {
            transform: scale(0.95);
        }

        /* Menu Gaveta / Dropdown ao clicar no Sanduíche */
        .cabecalho nav.main-nav {
            position: fixed;
            top: calc(100% + 10px);
            left: 0;
            width: min(340px, 92vw);
            display: flex;
            flex-direction: column;
            align-items: stretch;
            gap: 6px;
            background-color: #fff3e4;
            border-radius: 16px;
            padding: 16px;
            box-shadow: 0px 18px 35px rgba(25, 28, 58, 0.22);
            opacity: 0;
            visibility: hidden;
            transform: translateY(-12px) scale(0.98);
            transform-origin: top left;
            transition: opacity 0.28s ease, transform 0.28s ease, visibility 0.28s ease;
            max-height: calc(100vh - 150px);
            overflow-y: auto;
            z-index: 1001;
        }

        .cabecalho nav.main-nav.open {
            opacity: 1;
            visibility: visible;
            transform: translateY(0) scale(1);
        }

        .cabecalho nav.main-nav a {
            text-decoration: none;
            color: #000000 !important;
            font-weight: 700 !important;
            font-size: 16px !important;
            transition: background-color 0.2s ease, color 0.2s ease;
            padding: 11px 14px;
            border-radius: 10px;
            white-space: normal;
        }

        .cabecalho nav.main-nav a:hover,
        .cabecalho nav.main-nav a.active {
            background-color: rgba(137, 138, 196, 0.22);
            color: #2d2f55 !important;
        }

        /* Barra de Pesquisa Expansível ao clicar na Lupa */
        .search-bar {
            position: fixed;
            top: calc(100% + 10px);
            right: 0;
            width: min(390px, 100%);
            display: flex;
            align-items: center;
            gap: 8px;
            background-color: #fff3e4;
            border-radius: 14px;
            padding: 10px 12px;
            box-shadow: 0px 18px 35px rgba(25, 28, 58, 0.22);
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px) scale(0.98);
            transform-origin: top right;
            transition: opacity 0.25s ease, transform 0.25s ease, visibility 0.25s ease;
            z-index: 1001;
        }

        .search-bar.open {
            opacity: 1;
            visibility: visible;
            transform: translateY(0) scale(1);
        }

        .search-input {
            flex: 1;
            border: 1.5px solid rgba(74, 75, 124, 0.25);
            background-color: #ffffff;
            border-radius: 10px;
            padding: 10px 14px;
            font-family: inherit;
            font-size: 14px;
            color: #2d2f55;
            outline: none;
        }

        .search-input:focus {
            border-color: #898AC4;
        }

        .search-submit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border: none;
            border-radius: 10px;
            background-color: #898AC4;
            color: #ffffff;
            font-size: 15px;
            cursor: pointer;
            transition: background-color 0.2s ease, transform 0.2s ease;
            flex-shrink: 0;
        }

        .search-submit:hover {
            background-color: #4a4b7c;
        }

        .search-submit:active {
            transform: scale(0.95);
        }

        /* Backdrop escuro */
        .nav-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(25, 28, 58, 0.45);
            backdrop-filter: blur(3px);
            -webkit-backdrop-filter: blur(3px);
            z-index: 990;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .nav-backdrop.active {
            display: block;
            opacity: 1;
        }

        /* --- ÁREA PRINCIPAL --- */
        .container {
            width: 100%;
            max-width: 1020px;
            margin: 0 auto;
            padding: 0 clamp(14px, 3vw, 24px) 64px;
        }

        .container-chatbot {
            width: 100%;
            padding-top: clamp(146px, 16.5vw, 184px);
        }

        .chatbot-topo {
            position: relative;
            z-index: 5;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            margin-top: clamp(14px, 2vw, 24px);
            margin-bottom: clamp(24px, 3.2vw, 32px);
            text-align: center;
        }

        .titulo-chatbot {
            font-size: clamp(26px, 3.2vw, 36px);
            font-weight: 800;
            color: #1e1b4b;
            letter-spacing: 0.04em;
            line-height: 1.2;
            text-align: center;
            text-transform: uppercase;
            margin: 0 auto;
        }

        /* --- CARTÃO DO CHATBOT --- */
        .card-chatbot {
            background-color: #fff3e4;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 14px 28px rgba(30, 27, 75, 0.1);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .chatbot-header-bar {
            padding: clamp(16px, 2.4vw, 22px) clamp(18px, 3vw, 28px);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            border-bottom: 1px solid rgba(30, 27, 75, 0.08);
        }

        .chatbot-status-label {
            font-size: clamp(11.5px, 1.15vw, 13px);
            color: #6b7280;
            font-weight: 600;
            display: block;
            margin-bottom: 4px;
        }

        .chatbot-subtitulo {
            font-size: clamp(16px, 1.7vw, 20px);
            font-weight: 800;
            color: #1e1b4b;
            line-height: 1.25;
        }

        .btn-nova-conversa {
            border: none;
            background-color: #898AC4;
            color: #ffffff;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.04em;
            padding: 8px 16px;
            border-radius: 999px;
            cursor: pointer;
            transition: background-color 0.2s ease, transform 0.2s ease;
        }

        .btn-nova-conversa:hover {
            background-color: #4a4b7c;
            transform: translateY(-1px);
        }

        /* --- PALAVRAS-CHAVE / CATEGORIAS --- */
        .chatbot-keywords {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px clamp(18px, 3vw, 28px);
            overflow-x: auto;
            background-color: rgba(255, 255, 255, 0.35);
            border-bottom: 1px solid rgba(30, 27, 75, 0.08);
            scrollbar-width: thin;
        }

        .keyword-chip {
            border: 1.5px solid rgba(74, 75, 124, 0.28);
            background-color: #ffffff;
            color: #1e1b4b;
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 700;
            padding: 7px 14px;
            border-radius: 999px;
            cursor: pointer;
            white-space: nowrap;
            transition: background-color 0.2s ease, color 0.2s ease, border-color 0.2s ease, transform 0.15s ease;
            flex-shrink: 0;
        }

        .keyword-chip:hover:not(:disabled) {
            background-color: rgba(137, 138, 196, 0.2);
            border-color: #898AC4;
            transform: translateY(-1px);
        }

        .keyword-chip.active {
            background-color: #898AC4;
            color: #ffffff;
            border-color: #898AC4;
        }

        .keyword-chip:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        #chat-box {
            height: 410px;
            overflow-y: auto;
            padding: clamp(18px, 2.5vw, 24px);
            display: flex;
            flex-direction: column;
            gap: 12px;
            background-color: rgba(255, 255, 255, 0.55);
        }

        .msg {
            max-width: 78%;
            padding: 12px 16px;
            border-radius: 16px;
            font-size: clamp(13.5px, 1.25vw, 14.5px);
            line-height: 1.55;
            white-space: pre-line;
            word-wrap: break-word;
            box-shadow: 0 6px 16px rgba(30, 27, 75, 0.06);
        }

        .msg.user {
            align-self: flex-end;
            background-color: #1e1b4b;
            color: #ffffff;
            border-bottom-right-radius: 4px;
        }

        .msg.bot {
            align-self: flex-start;
            background-color: #fff3e4;
            color: #1e1b4b;
            border: 1px solid rgba(137, 138, 196, 0.28);
            border-bottom-left-radius: 4px;
        }

        .msg-intent {
            display: block;
            width: fit-content;
            margin-top: 8px;
            background-color: #898AC4;
            color: #ffffff;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.04em;
            padding: 4px 11px;
            border-radius: 999px;
        }

        .chatbot-form {
            display: flex;
            gap: 10px;
            padding: clamp(14px, 2vw, 20px) clamp(18px, 3vw, 28px);
            background-color: #fff3e4;
            border-top: 1px solid rgba(30, 27, 75, 0.08);
        }

        #message-input {
            flex: 1;
            border: 1.5px solid rgba(74, 75, 124, 0.25);
            background-color: #ffffff;
            border-radius: 12px;
            padding: 12px 16px;
            font-family: inherit;
            font-size: 14px;
            color: #1e1b4b;
            outline: none;
            transition: border-color 0.2s ease;
        }

        #message-input:focus {
            border-color: #898AC4;
        }

        #send-btn {
            border: none;
            border-radius: 12px;
            background-color: #898AC4;
            color: #ffffff;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            padding: 12px 22px;
            cursor: pointer;
            transition: background-color 0.2s ease, transform 0.2s ease;
            flex-shrink: 0;
        }

        #send-btn:hover:not(:disabled) {
            background-color: #4a4b7c;
            transform: translateY(-1px);
        }

        #send-btn:disabled,
        #message-input:disabled {
            opacity: 0.65;
            cursor: not-allowed;
        }

        @media (max-width: 600px) {
            .msg {
                max-width: 90%;
            }

            #chat-box {
                height: 350px;
            }
        }
    </style>
</head>
<body>
    <div class="nav-backdrop" id="nav-backdrop"></div>

    <header class="cabecalho">
        <button type="button" class="menu-toggle" id="menu-toggle" aria-label="Abrir menu" aria-expanded="false">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
                <line x1="3" y1="6" x2="21" y2="6"></line>
                <line x1="3" y1="12" x2="21" y2="12"></line>
                <line x1="3" y1="18" x2="21" y2="18"></line>
            </svg>
        </button>

        <a href="{{ route('home') }}" class="logo-link" aria-label="Início - Olhar que Protege">
            <img
                src="{{ asset('assets/img/olhar_que_protege_transparente.svg') }}"
                alt="Olhar que Protege"
                class="logo-img"
            >
        </a>

        <button type="button" class="search-toggle" id="search-toggle" aria-label="Buscar" aria-expanded="false">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="7"></circle>
                <line x1="20" y1="20" x2="16.2" y2="16.2"></line>
            </svg>
        </button>

        <!-- Menu Sanduíche -->
        <nav id="mainNav" class="main-nav">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Início</a>
            <a href="{{ route('sobre') }}" class="{{ request()->routeIs('sobre') ? 'active' : '' }}">Sobre</a>
            <a href="{{ route('videos.index') }}" class="{{ request()->routeIs('videos.*') ? 'active' : '' }}">Vídeos</a>
            <a href="{{ route('blog.index') }}" class="{{ request()->routeIs('blog.*') ? 'active' : '' }}">Blog</a>
            <a href="{{ route('chatbot') }}" class="{{ request()->routeIs('chatbot') ? 'active' : '' }}">ChatBot</a>
            <!-- Cadastrar-me -->
            <a href="{{ route('extras.register') }}" class="{{ request()->routeIs('extras.register') ? 'active' : '' }}">
                Cadastrar-me
            </a>

            <!-- Entrar -->
            <a href="{{ route('extras.login') }}" class="{{ request()->routeIs('extras.login') ? 'active' : '' }}">
                Entrar
            </a>

            <!-- Extras (Usuário Comum) -->
            <a href="{{ route('extras') }}" class="{{ request()->routeIs('extras') ? 'active' : '' }}">
                Extras
            </a>

            <!-- Página Equipe apenas quando logado como administrador -->
            @if(auth()->check() && (auth()->user()->is_admin ?? auth()->user()->role === 'admin'))
                <a href="{{ route('admin.login') }}" class="{{ request()->routeIs('admin.register') || request()->routeIs('admin.login') ? 'active' : '' }}">
                    Equipe
                </a>
            @endif
        </nav>

        <form action="{{ route('busca') }}" method="GET" class="search-bar" id="search-bar">
            <input
                type="text"
                name="q"
                id="search-input"
                class="search-input"
                value="{{ request('q') }}"
                placeholder="Pesquisar..."
                autocomplete="off"
            >
            <button type="submit" class="search-submit" aria-label="Enviar busca">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="7"></circle>
                    <line x1="20" y1="20" x2="16.2" y2="16.2"></line>
                </svg>
            </button>
        </form>
    </header>

    <div class="container">
        <div class="container-chatbot">
            <div class="chatbot-topo">
                <h1 class="titulo-chatbot">ChatBot</h1>
            </div>

            <section class="card-chatbot" aria-label="Janela do ChatBot">
                <div class="chatbot-header-bar">
                    <div>
                        <span class="chatbot-status-label" id="session-label">Sessão: nova</span>
                        <h2 class="chatbot-subtitulo">Assistente Virtual</h2>
                    </div>
                    <button type="button" class="btn-nova-conversa" id="new-session-btn">
                        Nova conversa
                    </button>
                </div>

                <div class="chatbot-keywords" id="chatbot-keywords" role="group" aria-label="Palavras-chave do ChatBot">
                    <button type="button" class="keyword-chip" data-question="Quais são os perigos da internet para crianças?">
                        Perigos na Internet
                    </button>
                    <button type="button" class="keyword-chip" data-question="Como usar o controle parental?">
                        Controle Parental
                    </button>
                    <button type="button" class="keyword-chip" data-question="Como deixar a internet mais segura para crianças?">
                        Dicas Seguras
                    </button>
                    <button type="button" class="keyword-chip" data-question="Como configurar a privacidade das redes sociais dos meus filhos?">
                        Privacidade
                    </button>
                </div>

                <div id="chat-box">
                    <div class="msg bot">
                        Olá! Como posso ajudar você hoje?
                    </div>
                </div>

                <form id="chat-form" class="chatbot-form">
                    <input
                        type="text"
                        id="message-input"
                        placeholder="Digite sua mensagem..."
                        autocomplete="off"
                        required
                    >
                    <button type="submit" id="send-btn">Enviar</button>
                </form>
            </section>
        </div>
    </div>

    <script>
        const menuToggle = document.getElementById('menu-toggle');
        const searchToggle = document.getElementById('search-toggle');
        const mainNav = document.getElementById('mainNav');
        const searchBar = document.getElementById('search-bar');
        const searchInput = document.getElementById('search-input');
        const backdrop = document.getElementById('nav-backdrop');

        function closeAllDrawers() {
            mainNav.classList.remove('open');
            searchBar.classList.remove('open');
            backdrop.classList.remove('active');
            document.body.classList.remove('menu-open');
            menuToggle.setAttribute('aria-expanded', 'false');
            searchToggle.setAttribute('aria-expanded', 'false');
        }

        menuToggle.addEventListener('click', () => {
            const willOpen = !mainNav.classList.contains('open');
            closeAllDrawers();
            if (willOpen) {
                mainNav.classList.add('open');
                backdrop.classList.add('active');
                document.body.classList.add('menu-open');
                menuToggle.setAttribute('aria-expanded', 'true');
            }
        });

        searchToggle.addEventListener('click', () => {
            const willOpen = !searchBar.classList.contains('open');
            closeAllDrawers();
            if (willOpen) {
                searchBar.classList.add('open');
                backdrop.classList.add('active');
                document.body.classList.add('menu-open');
                searchToggle.setAttribute('aria-expanded', 'true');
                searchInput.focus();
            }
        });

        backdrop.addEventListener('click', closeAllDrawers);

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeAllDrawers();
            }
        });

        const chatBox = document.getElementById('chat-box');
        const form = document.getElementById('chat-form');
        const input = document.getElementById('message-input');
        const sendBtn = document.getElementById('send-btn');
        const newSessionBtn = document.getElementById('new-session-btn');
        const sessionLabel = document.getElementById('session-label');
        const keywordChips = document.querySelectorAll('.keyword-chip');

        const apiUrl = @json(url('/api/v1/chatbot/message'));
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

        let sessionId = localStorage.getItem('chatbot_session_id') || null;
        let isSending = false;
        updateSessionLabel();

        function updateSessionLabel() {
            sessionLabel.textContent = sessionId
                ? `Sessão: ${sessionId.slice(0, 8)}...`
                : 'Sessão: nova';
        }

        function setBusyState(busy) {
            isSending = busy;
            input.disabled = busy;
            sendBtn.disabled = busy;
            keywordChips.forEach((chip) => {
                chip.disabled = busy;
            });
        }

        function appendMessage(text, sender, intent = null) {
            const div = document.createElement('div');
            div.className = `msg ${sender}`;
            div.textContent = text;

            if (sender === 'bot' && intent) {
                const badge = document.createElement('span');
                badge.className = 'msg-intent';
                badge.textContent = intent;
                div.appendChild(badge);
            }

            chatBox.appendChild(div);
            chatBox.scrollTop = chatBox.scrollHeight;
        }

        async function sendMessageText(message, activeChip = null) {
            const trimmed = (message || '').trim();
            if (!trimmed || isSending) return;

            if (activeChip) {
                keywordChips.forEach((c) => c.classList.remove('active'));
                activeChip.classList.add('active');
            }

            appendMessage(trimmed, 'user');
            setBusyState(true);

            try {
                const response = await fetch(apiUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        ...(csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {}),
                    },
                    body: JSON.stringify({
                        message: trimmed,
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
                setBusyState(false);
                input.focus();
            }
        }

        keywordChips.forEach((chip) => {
            chip.addEventListener('click', () => {
                const question = chip.getAttribute('data-question');
                sendMessageText(question, chip);
            });
        });

        newSessionBtn.addEventListener('click', () => {
            sessionId = null;
            localStorage.removeItem('chatbot_session_id');
            keywordChips.forEach((c) => c.classList.remove('active'));
            updateSessionLabel();
            chatBox.innerHTML = '<div class="msg bot">Nova conversa iniciada. Como posso ajudar?</div>';
            input.focus();
        });

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const message = input.value.trim();
            if (!message || isSending) return;
            input.value = '';
            await sendMessageText(message);
        });

        // Envia automaticamente a pergunta vinda na URL (?pergunta=...) como ao clicar na palavra-chave
        (function initQuestionFromQuery() {
            const params = new URLSearchParams(window.location.search);
            const perguntaUrl = (params.get('pergunta') || '').trim();
            if (!perguntaUrl) return;

            let matchedChip = null;
            keywordChips.forEach((chip) => {
                const chipQuestion = (chip.getAttribute('data-question') || '').trim();
                if (chipQuestion.toLowerCase() === perguntaUrl.toLowerCase()) {
                    matchedChip = chip;
                }
            });

            sendMessageText(perguntaUrl, matchedChip);
        })();
    </script>
</body>
</html>