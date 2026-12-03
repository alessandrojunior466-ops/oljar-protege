<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Buscar: {{ $q }} — Olhar Que Protege</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
</head>
<body>
    <div class="container">
        <main style="padding: 24px 0 60px;">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:24px;">
                <h1>Resultados para: "{{ $q }}"</h1>
                <a href="{{ route('home') }}" style="color:#2d2f55; font-weight:700; text-decoration:none;">← Voltar para a Home</a>
            </div>

            @if($q === '')
                <p>Digite uma palavra ou frase na lupinha para pesquisar no site.</p>
            @else
                <h2>Páginas ({{ $paginas->count() }})</h2>
                @forelse($paginas as $pagina)
                    <div style="background:#fff3e4; padding:16px; border-radius:12px; margin-bottom:12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
                        <a href="{{ $pagina['rota'] }}" style="color:#1e1b4b; font-size:18px;"><strong>{{ $pagina['titulo'] }}</strong></a>
                        <p style="margin-top:6px; color:#4a4b7c;">{{ $pagina['resumo'] }}</p>
                    </div>
                @empty
                    <p style="margin-bottom:18px;">Nenhuma página encontrada.</p>
                @endforelse

                <h2 style="margin-top:28px;">ChatBot & Respostas ({{ $chatbotItens->count() }})</h2>
                @forelse($chatbotItens as $item)
                    <div style="background:#fff3e4; padding:16px; border-radius:12px; margin-bottom:12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
                        <a href="{{ $item['rota'] }}" style="color:#1e1b4b; font-size:18px;"><strong>{{ $item['titulo'] }}</strong> — <em>{{ $item['pergunta'] }}</em></a>
                        <p style="margin-top:6px; color:#4a4b7c;">{{ $item['resumo'] }}</p>
                    </div>
                @empty
                    <p style="margin-bottom:18px;">Nenhum tópico do ChatBot encontrado.</p>
                @endforelse

                <h2 style="margin-top:28px;">Posts do Blog ({{ $posts->count() }})</h2>
                @forelse($posts as $post)
                    <div style="background:#fff3e4; padding:16px; border-radius:12px; margin-bottom:12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
                        <a href="{{ route('blog.show', $post->id) }}" style="color:#1e1b4b; font-size:18px;"><strong>{{ $post->titulo }}</strong></a>
                        <p style="margin-top:6px; color:#4a4b7c;">{{ Str::limit(strip_tags($post->conteudo ?? ''), 160) }}</p>
                    </div>
                @empty
                    <p style="margin-bottom:18px;">Nenhum post encontrado no blog.</p>
                @endforelse

                <h2 style="margin-top:28px;">Vídeos ({{ $videos->count() }})</h2>
                @forelse($videos as $video)
                    <div style="background:#fff3e4; padding:16px; border-radius:12px; margin-bottom:12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
                        <a href="{{ route('videos.show', $video->id) }}" style="color:#1e1b4b; font-size:18px;"><strong>{{ $video->titulo }}</strong></a>
                        <p style="margin-top:6px; color:#4a4b7c;">{{ Str::limit(strip_tags($video->descricao ?? ''), 160) }}</p>
                    </div>
                @empty
                    <p>Nenhum vídeo encontrado.</p>
                @endforelse
            @endif
        </main>
    </div>
</body>
</html>