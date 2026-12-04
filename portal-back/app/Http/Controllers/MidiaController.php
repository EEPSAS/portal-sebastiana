<?php

namespace App\Http\Controllers;

use App\Models\Midia;
use Illuminate\Http\Response;

/**
 * MidiaController - Entrega Pública de Imagens Persistidas no Banco
 *
 * Papel Didático:
 * Lê a imagem armazenada em Base64 na tabela `midias`, converte de volta
 * para binário e devolve ao navegador com cabeçalhos de cache de longa
 * duração para evitar consultas repetidas ao banco de dados.
 */
class MidiaController extends Controller
{
    /**
     * Retorna o arquivo binário de uma mídia específica.
     * Rota pública: GET /api/midias/{midia}
     */
    public function show(Midia $midia): Response
    {
        // Decodifica o conteúdo Base64 de volta para os bytes originais da imagem
        $binario = base64_decode($midia->conteudo_base64, true);

        if ($binario === false) {
            abort(404, 'Mídia indisponível.');
        }

        // Retorna os bytes com Content-Type correto e cache público imutável (1 ano)
        return response($binario, 200, [
            'Content-Type' => $midia->mime_type,
            'Content-Length' => (string) strlen($binario),
            'Cache-Control' => 'public, max-age=31536000, immutable',
        ]);
    }
}
