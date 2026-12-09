<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Olhar Que Protege</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">

    @vite(['resources/js/app.js'])
</head>

<body>
    <div class="container">
        <header>
            <div class="cabecalho">
                <!-- Esquerda: Botão Menu Sanduíche -->
                <button type="button" class="menu-toggle" id="menuToggle" aria-label="Abrir menu" aria-expanded="false" aria-controls="mainNav">
                    <i class="fa-solid fa-bars" id="menuIcon"></i>
                </button>

                <!-- Centro: Logo -->
                <a href="{{ route('home') }}" class="logo-link" aria-label="Página inicial Olhar Que Protege">
                    <img src="{{ asset('assets/img/olhar_que_protege_transparente.svg') }}" class="logo-img" alt="Logo Olhar Que Protege" />
                </a>

                <!-- Direita: Botão de Pesquisar -->
                <button type="button" class="search-toggle" id="searchToggle" aria-label="Abrir pesquisa" aria-expanded="false" aria-controls="searchBar">
                    <i class="fa-solid fa-magnifying-glass" id="searchIcon"></i>
                </button>

                <!-- Navegação (Menu Sanduíche) -->
                <nav id="mainNav" class="main-nav">
                    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Início</a>
                    <a href="{{ route('sobre') }}" class="{{ request()->routeIs('sobre') ? 'active' : '' }}">Sobre</a>
                    <a href="{{ route('videos.index') }}" class="{{ request()->routeIs('videos.*') ? 'active' : '' }}">Vídeos</a>
                    <a href="{{ route('blog.index') }}" class="{{ request()->routeIs('blog.*') ? 'active' : '' }}">Blog</a>
                    <a href="{{ route('chatbot') }}" class="{{ request()->routeIs('chatbot') ? 'active' : '' }}">ChatBot</a>
                    <!-- Cadastrar-me (Usuário Comum) -->
                    <a href="{{ route('extras.register') }}" class="{{ request()->routeIs('extras.register') ? 'active' : '' }}">
                        Cadastrar-me
                    </a>

                    <!-- Entrar (Usuário Comum) -->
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

                <!-- Barra de Pesquisa Expansível -->
                <form action="{{ route('busca') }}" method="GET" class="search-bar" id="searchBar" role="search">
                    <input type="search" name="q" id="searchInput" class="search-input" value="{{ request('q') }}" placeholder="Buscar no site..." aria-label="Buscar no site" autocomplete="off" />
                    <button type="submit" class="search-submit" aria-label="Confirmar busca">
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </form>
            </div>
        </header>

        <!-- Fundo escuro ao abrir o menu ou a busca -->
        <div class="nav-backdrop" id="navBackdrop"></div>

        <!-- PALAVRAS-CHAVE CENTRALIZADAS (MESMO VISUAL DO CHATBOT.BLADE.PHP) -->
        <div class="home-chatbot-keywords" id="homeChatbotKeywords" role="group" aria-label="Palavras-chave do ChatBot">
            <a href="http://127.0.0.1:8000/chatbot?pergunta={{ urlencode('Quais são os perigos da internet para crianças?') }}" class="home-keyword-chip">
                Perigos na Internet
            </a>
            <a href="http://127.0.0.1:8000/chatbot?pergunta={{ urlencode('Como usar o controle parental?') }}" class="home-keyword-chip">
                Controle Parental
            </a>
            <a href="http://127.0.0.1:8000/chatbot?pergunta={{ urlencode('Como deixar a internet mais segura para crianças?') }}" class="home-keyword-chip">
                Dicas Seguras
            </a>
            <a href="http://127.0.0.1:8000/chatbot?pergunta={{ urlencode('Como configurar a privacidade das redes sociais dos meus filhos?') }}" class="home-keyword-chip">
                Privacidade
            </a>
        </div>

        <section>
            <a href="http://127.0.0.1:8000/chatbot" class="monitorar-link" aria-label="Redirecionar para o ChatBot - Monitorar é Cuidar">
                <div class="cabecalho2">
                    <div class="titulo-destaque">
                        <img src="{{ asset('assets/img/image 5.png') }}" class="icone-destaque" alt="Ícone" />
                        <img src="{{ asset('assets/img/MONITORAR = CUIDAR..png') }}" class="texto-destaque" alt="Monitorar é Cuidar" />
                    </div>
                    <img src="{{ asset('assets/img/Rectangle 7.png') }}" id="retangulo" alt="Destaque" />
                </div>
            </a>
        </section>

        <!-- SEÇÃO DO CARROSSEL MODERNO -->
        <section class="carousel-section">
            <div class="carousel-container" id="mainCarousel">

                <!-- Banners do Carrossel -->
                <div class="carousel-track">
                    <div class="carousel-slide active">
                        @if(!empty($postDiscord))
                            <a href="{{ route('blog.show', $postDiscord->id) }}" class="carousel-link" aria-label="{{ $postDiscord->titulo }}">
                                <img src="{{ asset('assets/img/banner1_.png') }}" alt="{{ $postDiscord->titulo }}" class="carousel-img" />
                            </a>
                        @else
                            <img src="{{ asset('assets/img/banner1_.png') }}" alt="Banner 1" class="carousel-img" />
                        @endif
                    </div>

                    <div class="carousel-slide">
                        @if(!empty($postFantastico))
                            <a href="{{ route('blog.show', $postFantastico->id) }}" class="carousel-link" aria-label="{{ $postFantastico->titulo }}">
                                <img src="{{ asset('assets/img/banner3_.png') }}" alt="{{ $postFantastico->titulo }}" class="carousel-img" />
                            </a>
                        @else
                            <img src="{{ asset('assets/img/banner3_.png') }}" alt="Banner 2" class="carousel-img" />
                        @endif
                    </div>

                    <div class="carousel-slide">
                        @if(!empty($postPais))
                            <a href="{{ route('blog.show', $postPais->id) }}" class="carousel-link" aria-label="{{ $postPais->titulo }}">
                                <img src="{{ asset('assets/img/banner2_.png') }}" alt="{{ $postPais->titulo }}" class="carousel-img" />
                            </a>
                        @else
                            <img src="{{ asset('assets/img/banner2_.png') }}" alt="Banner 3" class="carousel-img" />
                        @endif
                    </div>
                </div>

                <!-- Botões de Navegação com Ícones Modernos -->
                <button type="button" class="carousel-btn prev" id="prevBtn" aria-label="Anterior">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>
                <button type="button" class="carousel-btn next" id="nextBtn" aria-label="Próximo">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>

                <!-- Indicadores (Dots) e Progress Bar -->
                <div class="carousel-indicators">
                    <span class="dot active" data-slide="0"></span>
                    <span class="dot" data-slide="1"></span>
                    <span class="dot" data-slide="2"></span>
                </div>

                <!-- Barra de Progresso do Autoplay -->
                <div class="carousel-progress-bar">
                    <div class="carousel-progress" id="carouselProgress"></div>
                </div>
            </div>
        </section>

        <div class="abaixo">
            <a href="{{ route('videos.index') }}" class="link-videos" aria-label="Ir para Vídeos">
                <p>
                    Muitas meninas estão expostas a riscos na internet. É de extrema
                    importância que os responsáveis estejam atentos ao comportamento online,
                    orientando e oferecendo diálogo aberto para garantir a segurança digital
                    delas.
                </p>
            </a>
        </div>

        <section>
            <div class="quadrado">
                <a href="{{ route('blog.index') }}" class="link-blog" aria-label="Ir para o Blog">
                    <img src="{{ asset('assets/img/SUA_IMAGEM_AQUI.jpg') }}" class="imagem-quadrado" alt="Descrição da imagem" />
                </a>
            </div>
        </section>

        <section>
            <div class="final">
                <a href="{{ route('blog.index') }}" class="link-blog" aria-label="Ir para o Blog">
                    <img src="{{ asset('assets/img/meninas-assistindo-laptop-adolescentes-modernos-em-casa-surpresa-e-emocoes 1.png') }}"
                        class="meninas" alt="meninas assistindo laptop" />
                </a>
                <a href="{{ route('videos.index') }}" class="caixa link-videos" aria-label="Ir para Vídeos">
                    <p class="textinFinal">CUIDAR E AMAR, PODE</p>
                    <p class="textinFinal">SALVAR E POUPAR.</p>
                </a>
            </div>
        </section>
    </div>
</body>

</html>