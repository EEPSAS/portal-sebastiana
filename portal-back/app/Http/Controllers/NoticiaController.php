<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNoticiaRequest;
use App\Http\Requests\UpdateNoticiaRequest;
use App\Http\Resources\NoticiaResource;
use App\Models\Midia;
use App\Models\Noticia;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * NoticiaController - Gerenciamento de Notícias Escolares
 *
 * Papel Didático:
 * Controlador RESTful responsável pelas operações do Módulo 2 (Notícias).
 * Utiliza Form Requests para blindagem de entrada, Eloquent API Resources
 * para blindagem de saída, e transações de banco para garantir consistência
 * ao definir notícias em destaque e persistir uploads de capas e miniaturas.
 */
class NoticiaController extends Controller
{
    /**
     * Lista as notícias cadastradas no portal.
     * Suporta paginação declarativa quando informados os parâmetros 'page' ou 'per_page'.
     * Retorna array direto de itens quando consultado sem parâmetros (compatibilidade com Home).
     * Rota pública: GET /api/noticias
     */
    public function index(Request $request): JsonResponse
    {
        $query = Noticia::query()
            ->with('autor:id,name,nickname')
            ->orderByDesc('destaque')
            // Usa o nome real da coluna na migration; 'data_publicacao' é apenas alias do Model
            ->orderByDesc('dataPublicacao')
            ->orderByDesc('created_at')
            ->orderByDesc('id');

        // Se houver parâmetro de paginação explícito, retorna a estrutura paginada da API
        if ($request->has('page') || $request->has('per_page')) {
            $perPage = (int) $request->query('per_page', 10);
            $noticiasPaginadas = $query->paginate($perPage);

            return NoticiaResource::collection($noticiasPaginadas)->response();
        }

        // Se explicitamente solicitado ?all=true, retorna todas as notícias
        if ($request->boolean('all')) {
            $noticias = $query->get();

            return response()->json(NoticiaResource::collection($noticias), 200);
        }

        // Caso padrão para a Home pública: Retorna as 5 principais notícias
        $noticias = $query->limit(5)->get();

        return response()->json(NoticiaResource::collection($noticias), 200);
    }

    /**
     * Salva uma nova notícia escolar no banco de dados.
     * Rota protegida: POST /api/noticias (Especialista, Administrador e usuários com permissão)
     */
    public function store(StoreNoticiaRequest $request): JsonResponse
    {
        $noticia = DB::transaction(function () use ($request): Noticia {
            $data = $request->validated();

            // Vincula automaticamente o usuário logado como autor da matéria
            $data['autor_id'] = $request->user()->id;
            $data['categoria'] = ! empty($data['categoria']) ? $data['categoria'] : 'Geral';
            $data['descricao'] = ! empty($data['descricao'])
                ? $data['descricao']
                : substr(strip_tags($data['conteudo'] ?? ''), 0, 160);

            // Processamento do upload da Imagem de Capa (persistida no banco na tabela `midias`)
            if ($request->hasFile('foto')) {
                $arquivoCapa = $request->file('foto');
                if ($arquivoCapa instanceof UploadedFile) {
                    $data['imagem'] = $this->salvarMidia($arquivoCapa);
                }
            } elseif (! empty($data['url_foto'])) {
                $data['imagem'] = $data['url_foto'];
            }

            // Processamento do upload da Imagem Miniatura (persistida no banco na tabela `midias`)
            if ($request->hasFile('miniatura_arquivo')) {
                $arquivoMiniatura = $request->file('miniatura_arquivo');
                if ($arquivoMiniatura instanceof UploadedFile) {
                    $data['miniatura'] = $this->salvarMidia($arquivoMiniatura);
                }
            } elseif (! empty($data['url_miniatura'])) {
                $data['miniatura'] = $data['url_miniatura'];
            } elseif (! empty($data['imagem'])) {
                // Fallback pedagógico: Se a miniatura não for enviada, herda a própria capa
                $data['miniatura'] = $data['imagem'];
            }

            // Limpa chaves auxiliares de arquivos do payload antes do create
            unset($data['foto'], $data['miniatura_arquivo'], $data['url_foto'], $data['url_miniatura']);

            // Regra pedagógica: Se a nova notícia é destaque, desmarca o destaque anterior
            if (! empty($data['destaque'])) {
                Noticia::where('destaque', true)->update(['destaque' => false]);
            }

            return Noticia::create($data);
        });

        // Eager loading do autor para compor o payload do Resource
        $noticia->load('autor:id,name,nickname');

        return response()->json(new NoticiaResource($noticia), 201);
    }

    /**
     * Exibe os detalhes de uma notícia específica.
     * Rota pública: GET /api/noticias/{noticia}
     */
    public function show(Noticia $noticia): JsonResponse
    {
        $noticia->load('autor:id,name,nickname');

        return response()->json(new NoticiaResource($noticia), 200);
    }

    /**
     * Atualiza os dados de uma notícia existente.
     * Rota protegida: PUT /api/noticias/{noticia}
     */
    public function update(UpdateNoticiaRequest $request, Noticia $noticia): JsonResponse
    {
        DB::transaction(function () use ($request, $noticia): void {
            $data = $request->validated();

            // Guarda os valores originais antes da atualização para limpar mídias substituídas
            $imagemAnterior = $noticia->getRawOriginal('imagem');
            $miniaturaAnterior = $noticia->getRawOriginal('miniatura');
            $urlFotoAtual = $noticia->url_foto;
            $urlMiniaturaAtual = $noticia->url_miniatura;

            // Processamento do upload da nova Capa (se enviada)
            if ($request->hasFile('foto')) {
                $arquivoCapa = $request->file('foto');
                if ($arquivoCapa instanceof UploadedFile) {
                    $data['imagem'] = $this->salvarMidia($arquivoCapa);
                }
            } elseif (array_key_exists('url_foto', $data)) {
                // Evita sobrescrever a referência interna `midias/{id}` quando o front reenvia a mesma URL atual
                if ($data['url_foto'] !== $urlFotoAtual) {
                    $data['imagem'] = $data['url_foto'];
                }
            }

            // Processamento do upload da nova Miniatura (se enviada)
            if ($request->hasFile('miniatura_arquivo')) {
                $arquivoMiniatura = $request->file('miniatura_arquivo');
                if ($arquivoMiniatura instanceof UploadedFile) {
                    $data['miniatura'] = $this->salvarMidia($arquivoMiniatura);
                }
            } elseif (array_key_exists('url_miniatura', $data)) {
                // Evita sobrescrever a referência interna `midias/{id}` quando o front reenvia a mesma URL atual
                if ($data['url_miniatura'] !== $urlMiniaturaAtual) {
                    $data['miniatura'] = $data['url_miniatura'];
                }
            }

            // Limpa chaves auxiliares de arquivos do payload antes do update
            unset($data['foto'], $data['miniatura_arquivo'], $data['url_foto'], $data['url_miniatura']);

            // Se alterou para destaque, desmarca destaque das demais notícias
            if (isset($data['destaque']) && (bool) $data['destaque'] === true) {
                Noticia::where('id', '!=', $noticia->id)
                    ->where('destaque', true)
                    ->update(['destaque' => false]);
            }

            $noticia->update($data);

            // Remove mídias antigas que não estão mais referenciadas nem na capa nem na miniatura
            $imagemAtual = $noticia->getRawOriginal('imagem');
            $miniaturaAtual = $noticia->getRawOriginal('miniatura');

            if (is_string($imagemAnterior) && $imagemAnterior !== $imagemAtual && $imagemAnterior !== $miniaturaAtual) {
                $this->removerMidia($imagemAnterior);
            }

            if (is_string($miniaturaAnterior) && $miniaturaAnterior !== $imagemAnterior && $miniaturaAnterior !== $miniaturaAtual && $miniaturaAnterior !== $imagemAtual) {
                $this->removerMidia($miniaturaAnterior);
            }
        });

        $noticia->load('autor:id,name,nickname');

        return response()->json(new NoticiaResource($noticia), 200);
    }

    /**
     * Remove uma notícia do portal escolar.
     * Rota protegida: DELETE /api/noticias/{noticia} (Especialista e Administrador)
     */
    public function destroy(Request $request, Noticia $noticia): JsonResponse
    {
        $user = $request->user();

        // Checagem semântica: Apenas Administrador e Especialista podem excluir notícias
        if (! $user || (! $user->isAdm() && ! $user->isEspecialista() && ! $user->hasPermissionTo('gerenciar_noticias'))) {
            return response()->json(['message' => 'Não autorizado a remover notícias escolares.'], 403);
        }

        DB::transaction(function () use ($noticia): void {
            $imagem = $noticia->getRawOriginal('imagem');
            $miniatura = $noticia->getRawOriginal('miniatura');

            $noticia->delete();

            // Remove as mídias vinculadas à notícia excluída para não deixar registros órfãos no banco
            if (is_string($imagem)) {
                $this->removerMidia($imagem);
            }

            if (is_string($miniatura) && $miniatura !== $imagem) {
                $this->removerMidia($miniatura);
            }
        });

        return response()->json([
            'message' => 'Notícia removida com sucesso.',
        ], 200);
    }

    /**
     * Persiste um arquivo de imagem na tabela `midias` em Base64 e retorna sua referência interna.
     */
    private function salvarMidia(UploadedFile $arquivo): string
    {
        $conteudo = $arquivo->get();

        if ($conteudo === false) {
            throw new \RuntimeException('Não foi possível ler o conteúdo da imagem enviada.');
        }

        $midia = Midia::create([
            'nome_original' => $arquivo->getClientOriginalName(),
            'mime_type' => $arquivo->getMimeType() ?? $arquivo->getClientMimeType(),
            'conteudo_base64' => base64_encode($conteudo),
            'tamanho' => strlen($conteudo),
        ]);

        return 'midias/'.$midia->id;
    }

    /**
     * Remove uma mídia do banco de dados (ou do disco local legado, caso exista).
     */
    private function removerMidia(string $referencia): void
    {
        if (empty($referencia) || str_starts_with($referencia, 'http://') || str_starts_with($referencia, 'https://')) {
            return;
        }

        if (str_starts_with($referencia, 'midias/')) {
            $midiaId = (int) substr($referencia, 7);
            if ($midiaId > 0) {
                Midia::whereKey($midiaId)->delete();
            }

            return;
        }

        if (Storage::disk('public')->exists($referencia)) {
            Storage::disk('public')->delete($referencia);
        }
    }
}
