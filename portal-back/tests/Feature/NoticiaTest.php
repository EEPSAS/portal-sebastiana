<?php

use App\Models\Midia;
use App\Models\Noticia;
use App\Models\User;
use Illuminate\Http\UploadedFile;

test('qualquer visitante pode listar notícias com paginação ou coleção completa via all=true', function () {
    $autor = User::factory()->adm()->create();
    Noticia::factory()->count(15)->create(['autor_id' => $autor->id]);

    $response = $this->getJson('/api/noticias?per_page=10');

    $response->assertOk()
        ->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'categoria',
                    'titulo',
                    'descricao',
                    'conteudo',
                    'url_foto',
                    'url_miniatura',
                    'data_publicacao',
                    'destaque',
                    'autor',
                ],
            ],
            'meta' => [
                'current_page',
                'total',
                'per_page',
            ],
        ]);

    expect(count($response->json('data')))->toBe(10);

    // Quando all=true é enviado, retorna array direto com todos os 15 registros
    $resAll = $this->getJson('/api/noticias?all=true')->assertOk();
    expect(count($resAll->json()))->toBe(15);
});

test('qualquer visitante pode visualizar detalhes de uma notícia existente', function () {
    $autor = User::factory()->adm()->create();
    $noticia = Noticia::factory()->create([
        'autor_id' => $autor->id,
        'titulo' => 'Feira de Ciências 2026',
    ]);

    $response = $this->getJson("/api/noticias/{$noticia->id}");

    $response->assertOk()
        ->assertJsonPath('titulo', 'Feira de Ciências 2026')
        ->assertJsonPath('autor.name', $autor->name);
});

test('especialista pode cadastrar nova notícia com sucesso', function () {
    $especialista = User::factory()->especialista()->create();

    $payload = [
        'titulo' => 'Semana de Orientação Pedagógica',
        'categoria' => 'Pedagógico',
        'descricao' => 'Resumo da semana pedagógica para o corpo docente e discente.',
        'conteudo' => 'Texto detalhado com orientações, horários e cronograma.',
        'url_foto' => 'https://exemplo.com/foto.jpg',
        'destaque' => true,
    ];

    $response = $this->actingAs($especialista, 'sanctum')
        ->postJson('/api/noticias', $payload);

    $response->assertCreated()
        ->assertJsonPath('titulo', 'Semana de Orientação Pedagógica')
        ->assertJsonPath('destaque', true)
        ->assertJsonPath('autor.id', $especialista->id);

    $this->assertDatabaseHas('noticias', [
        'titulo' => 'Semana de Orientação Pedagógica',
        'autor_id' => $especialista->id,
        'destaque' => true,
    ]);
});

test('administrador pode cadastrar nova notícia com sucesso', function () {
    $adm = User::factory()->adm()->create();

    $payload = [
        'titulo' => 'Reforma na Biblioteca Concluída',
        'conteudo' => 'O espaço de leitura foi ampliado com novos computadores e mesas.',
    ];

    $response = $this->actingAs($adm, 'sanctum')
        ->postJson('/api/noticias', $payload);

    $response->assertCreated()
        ->assertJsonPath('titulo', 'Reforma na Biblioteca Concluída');
});

test('visitante deslogado não pode cadastrar notícia', function () {
    $payload = [
        'titulo' => 'Tentativa Não Autorizada',
        'conteudo' => 'Conteúdo de teste.',
    ];

    $this->postJson('/api/noticias', $payload)->assertUnauthorized();
});

test('aluno não pode excluir notícias', function () {
    $aluno = User::factory()->aluno()->create();
    $adm = User::factory()->adm()->create();
    $noticia = Noticia::factory()->create(['autor_id' => $adm->id]);

    $this->actingAs($aluno, 'sanctum')
        ->deleteJson("/api/noticias/{$noticia->id}")
        ->assertForbidden();
});

test('especialista ou administrador pode atualizar notícia', function () {
    $adm = User::factory()->adm()->create();
    $noticia = Noticia::factory()->create([
        'autor_id' => $adm->id,
        'titulo' => 'Título Inicial',
    ]);

    $response = $this->actingAs($adm, 'sanctum')
        ->putJson("/api/noticias/{$noticia->id}", [
            'titulo' => 'Título Atualizado Com Sucesso',
            'conteudo' => 'Novo conteúdo da matéria.',
        ]);

    $response->assertOk()
        ->assertJsonPath('titulo', 'Título Atualizado Com Sucesso');

    $this->assertDatabaseHas('noticias', [
        'id' => $noticia->id,
        'titulo' => 'Título Atualizado Com Sucesso',
    ]);
});

test('especialista ou administrador pode excluir notícia', function () {
    $adm = User::factory()->adm()->create();
    $noticia = Noticia::factory()->create(['autor_id' => $adm->id]);

    $response = $this->actingAs($adm, 'sanctum')
        ->deleteJson("/api/noticias/{$noticia->id}");

    $response->assertOk();

    $this->assertDatabaseMissing('noticias', [
        'id' => $noticia->id,
    ]);
});

test('marcar nova notícia como destaque desmarca a notícia anterior', function () {
    $adm = User::factory()->adm()->create();
    $noticiaAntiga = Noticia::factory()->create([
        'autor_id' => $adm->id,
        'destaque' => true,
    ]);

    $novaNoticiaPayload = [
        'titulo' => 'Novo Destaque Principal',
        'conteudo' => 'Esta agora é a notícia principal do portal.',
        'destaque' => true,
    ];

    $response = $this->actingAs($adm, 'sanctum')
        ->postJson('/api/noticias', $novaNoticiaPayload);

    $response->assertCreated()
        ->assertJsonPath('destaque', true);

    expect($noticiaAntiga->fresh()->destaque)->toBeFalse();
});

test('especialista pode cadastrar notícia enviando arquivos de capa e miniatura persistidos no banco', function () {
    $especialista = User::factory()->especialista()->create();
    // Bytes reais de uma imagem PNG 1x1 e GIF 1x1 (dispensa a extensão GD no ambiente de testes)
    $pngValido = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==', true);
    $gifValido = base64_decode('R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7', true);

    $capa = UploadedFile::fake()->createWithContent('capa.png', (string) $pngValido);
    $miniatura = UploadedFile::fake()->createWithContent('mini.gif', (string) $gifValido);

    $response = $this->actingAs($especialista, 'sanctum')
        ->post('/api/noticias', [
            'titulo' => 'Oficina de Robótica 2026',
            'categoria' => 'Projetos',
            'descricao' => 'Estudantes desenvolvem projetos com Arduino.',
            'conteudo' => 'Conteúdo detalhado sobre a oficina de tecnologia.',
            'foto' => $capa,
            'miniatura_arquivo' => $miniatura,
            'destaque' => true,
        ]);

    $response->assertCreated()
        ->assertJsonPath('titulo', 'Oficina de Robótica 2026')
        ->assertJsonPath('categoria', 'Projetos');

    $noticia = Noticia::where('titulo', 'Oficina de Robótica 2026')->first();
    expect($noticia)->not->toBeNull();
    expect($noticia->getRawOriginal('imagem'))->toStartWith('midias/');
    expect($noticia->getRawOriginal('miniatura'))->toStartWith('midias/');
    expect($response->json('url_foto'))->toContain('/api/midias/');
    expect($response->json('url_miniatura'))->toContain('/api/midias/');

    // Verifica se a rota pública /api/midias/{id} entrega a imagem com cabeçalhos corretos
    $idCapa = (int) substr((string) $noticia->getRawOriginal('imagem'), 7);
    $idMiniatura = (int) substr((string) $noticia->getRawOriginal('miniatura'), 7);

    $this->assertDatabaseHas('midias', ['id' => $idCapa]);
    $this->assertDatabaseHas('midias', ['id' => $idMiniatura]);

    $this->get("/api/midias/{$idCapa}")
        ->assertOk()
        ->assertHeader('Content-Type', 'image/png')
        ->assertHeader('Cache-Control', 'immutable, max-age=31536000, public');

    $this->get("/api/midias/{$idMiniatura}")
        ->assertOk()
        ->assertHeader('Content-Type', 'image/gif');
});

test('atualizar imagem da notícia substitui mídia antiga e excluir notícia remove mídias vinculadas', function () {
    $adm = User::factory()->adm()->create();
    $pngValido = (string) base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==', true);
    $capaOriginal = UploadedFile::fake()->createWithContent('original.png', $pngValido);

    // 1. Cria notícia enviando apenas capa (miniatura herda a mesma mídia)
    $createResponse = $this->actingAs($adm, 'sanctum')
        ->post('/api/noticias', [
            'titulo' => 'Feira Cultural',
            'conteudo' => 'Detalhes da feira cultural da escola.',
            'foto' => $capaOriginal,
        ]);

    $createResponse->assertCreated();
    $noticia = Noticia::where('titulo', 'Feira Cultural')->firstOrFail();
    $midiaOriginalId = (int) substr((string) $noticia->getRawOriginal('imagem'), 7);

    // 2. Edita apenas o texto reenviando a mesma url_foto (não deve perder a referência interna midias/{id})
    $this->actingAs($adm, 'sanctum')
        ->putJson("/api/noticias/{$noticia->id}", [
            'titulo' => 'Feira Cultural Atualizada',
            'conteudo' => 'Novo conteúdo.',
            'url_foto' => $createResponse->json('url_foto'),
            'url_miniatura' => $createResponse->json('url_miniatura'),
        ])
        ->assertOk();

    expect($noticia->fresh()->getRawOriginal('imagem'))->toBe("midias/{$midiaOriginalId}");
    expect(Midia::find($midiaOriginalId))->not->toBeNull();

    // 3. Substitui apenas a capa: a mídia antiga continua existindo pois ainda é usada pela miniatura
    $novaCapa = UploadedFile::fake()->createWithContent('nova-capa.png', $pngValido);
    $this->actingAs($adm, 'sanctum')
        ->post("/api/noticias/{$noticia->id}", [
            '_method' => 'PUT',
            'titulo' => 'Feira Cultural Atualizada',
            'conteudo' => 'Novo conteúdo.',
            'foto' => $novaCapa,
        ])
        ->assertOk();

    $noticia->refresh();
    $novaMidiaId = (int) substr((string) $noticia->getRawOriginal('imagem'), 7);
    expect($novaMidiaId)->not->toBe($midiaOriginalId);
    expect(Midia::find($midiaOriginalId))->not->toBeNull();
    expect(Midia::find($novaMidiaId))->not->toBeNull();

    // 4. Exclui a notícia e confirma que ambas as mídias foram removidas do banco
    $this->actingAs($adm, 'sanctum')
        ->deleteJson("/api/noticias/{$noticia->id}")
        ->assertOk();

    expect(Midia::find($midiaOriginalId))->toBeNull();
    expect(Midia::find($novaMidiaId))->toBeNull();
});
