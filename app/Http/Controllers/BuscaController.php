<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class BuscaController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string)$request->query('q', ''));
        $termo = Str::lower(Str::ascii($q));

        $posts = collect();$videos = collect();
        $paginasEncontradas = collect();$chatbotEncontrados = collect();

        if ($termo !== '') {
            if (Schema::hasTable('posts')) {
                $posts = DB::table('posts')
                    ->where(function ($query) use ($q) {
                        $query->where('titulo', 'like', "\%{$q}%")
                            ->orWhere('conteudo', 'like', "%{$q}%");
                    })
                    ->orderByDesc('id')
                    ->get();
            }

            if (Schema::hasTable('videos')) {
                $videos = DB::table('videos')
                    ->where(function ($query) use ($q) {
                        $query->where('titulo', 'like', "\%{$q}%")
                            ->orWhere('descricao', 'like', "%{$q}%");
                    })
                    ->orderByDesc('id')
                    ->get();
            }

            // Páginas estáticas do sistema
            $paginas = [
                [
                    'titulo' => 'Home',
                    'rota' => route('home'),
                    'resumo' => 'Monitorar é cuidar, segurança e cuidado digital, acompanhamento consciente, orientação e diálogo.',
                ],
                [
                    'titulo' => 'Sobre',
                    'rota' => route('sobre'),
                    'resumo' => 'Monitoramento digital, proteção essencial, perigos, riscos virtuais, cyberbullying, assédio online, círculo familiar, ODS 5.2, equipe Olhar Que Protege.',
                ],
                [
                    'titulo' => 'Vídeos',
                    'rota' => route('videos.index'),
                    'resumo' => 'Vídeos educativos sobre segurança digital, prevenção, perigos da internet, controle parental e orientação para pais e responsáveis.',
                ],
                [
                    'titulo' => 'Blog',
                    'rota' => route('blog.index'),
                    'resumo' => 'Artigos, notícias e orientações sobre proteção infantil, perigos do celular e adolescente na internet.',
                ],
                [
                    'titulo' => 'ChatBot (Assistente Virtual)',
                    'rota' => route('chatbot'),
                    'resumo' => 'Tire dúvidas ao vivo sobre perigos na internet, controle parental, dicas seguras e configuração de privacidade.',
                ],
                [
                    'titulo' => 'Cadastrar-me',
                    'rota' => route('extras.register'),
                    'resumo' => 'Cadastro de usuário comum para acessar recursos da plataforma.',
                ],
                [
                    'titulo' => 'Entrar',
                    'rota' => route('extras.login'),
                    'resumo' => 'Login de usuário comum na plataforma Olhar Que Protege.',
                ],
                [
                    'titulo' => 'Extras',
                    'rota' => route('extras'),
                    'resumo' => 'Conteúdos extras e ferramentas complementares para responsáveis.',
                ],
                [
                    'titulo' => 'Equipe',
                    'rota' => route('admin.login'),
                    'resumo' => 'Acesso restrito para equipe e administração do sistema.',
                ],
            ];

            $paginasEncontradas = collect($paginas)->filter(function ($pagina) use ($termo) {$texto = Str::lower(Str::ascii($pagina['titulo'] . ' ' .$pagina['resumo']));
                return Str::contains($texto,$termo);
            });

            // Perguntas frequentes / Tópicos diretos do ChatBot
            $topicosChatbot = [
                [
                    'titulo' => 'Perigos na Internet',
                    'pergunta' => 'Quais são os perigos da internet para crianças?',
                    'resumo' => 'Riscos virtuais, exposição a conteúdos impróprios, contato com estranhos, jogos online sem supervisão e cyberbullying.',
                    'rota' => url('/chatbot?pergunta=' . urlencode('Quais são os perigos da internet para crianças?')),
                ],
                [
                    'titulo' => 'Controle Parental',
                    'pergunta' => 'Como usar o controle parental?',
                    'resumo' => 'Ferramentas de supervisão, limitação de tempo de tela, bloqueio de conteúdos impróprios e monitoramento de apps.',
                    'rota' => url('/chatbot?pergunta=' . urlencode('Como usar o controle parental?')),
                ],
                [
                    'titulo' => 'Dicas Seguras',
                    'pergunta' => 'Como deixar a internet mais segura para crianças?',
                    'resumo' => 'Boas práticas, diálogo aberto com os filhos, navegação protegida e orientação familiar.',
                    'rota' => url('/chatbot?pergunta=' . urlencode('Como deixar a internet mais segura para crianças?')),
                ],
                [
                    'titulo' => 'Privacidade',
                    'pergunta' => 'Como configurar a privacidade das redes sociais dos meus filhos?',
                    'resumo' => 'Ajustes de visibilidade em perfis, proteção de dados pessoais e prevenção contra assédio virtual.',
                    'rota' => url('/chatbot?pergunta=' . urlencode('Como configurar a privacidade das redes sociais dos meus filhos?')),
                ],
            ];

            $chatbotEncontrados = collect($topicosChatbot)->filter(function ($item) use ($termo) {
                $texto = Str::lower(Str::ascii($item['titulo'] . ' ' . $item['pergunta'] . ' ' .$item['resumo']));
                return Str::contains($texto,$termo);
            });
        }

        return view('busca', [
            'q' => $q,
            'posts' => $posts,
            'videos' => $videos,
            'paginas' => $paginasEncontradas,
            'chatbotItens' => $chatbotEncontrados,
        ]);
    }
}