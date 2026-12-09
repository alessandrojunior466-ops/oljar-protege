<x-app-layout>
    @push('styles')
        <link rel="stylesheet" href="{{ asset('assets/css/extras.css') }}">
    @endpush

    <div class="extras-wrapper">
        <div class="extras-card-modern">

            <span class="badge-restricted">
                🔒 Área Restrita &bull; Membros
            </span>

            <h1 class="extras-title-modern">
                Bem-vindo aos Conteúdos Exclusivos!
            </h1>

            <p class="extras-desc-modern">
                Esta área é dedicada aos usuários cadastrados da plataforma <strong>Olhar Que Protege</strong>. Aqui você tem acesso antecipado a materiais de apoio, guias avançados de segurança digital e recursos educacionais exclusivos para a sua proteção.
            </p>

             <div class="extras-playlist-section">
                <h2 class="extras-playlist-title">
                    Curso gratuito: proteja seu filho na internet
                </h2>

                <div class="extras-video-modern">
                    <iframe
                        src="https://www.youtube.com/embed/videoseries?list=PL2DsJWN4HN8LDrVBISL55dBQnPvP7Dx6X"
                        title="Playlist do YouTube — Olhar Que Protege"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        referrerpolicy="strict-origin-when-cross-origin"
                        allowfullscreen
                    ></iframe>
                </div>
            </div>

            <div class="extras-video-modern">
                <x-you-tube-embed url="https://www.youtube.com/watch?v=MHOtZNkhIlg" />
            </div>


            <div class="extras-actions-modern">
                <a href="{{ route('blog.index') }}" class="btn-primary-modern">
                    Explorar nossos Artigos do Blog
                </a>

                <a href="{{ route('home') }}" class="btn-secondary-modern">
                    Voltar à página inicial
                </a>

                <div class="extras-actions-modern">
                <a href="{{ route('videos.index') }}" class="btn-primary-modern">
                    Explorar nossos Vídeos
                </a>
            </div>

        </div>
    </div>
</x-app-layout>