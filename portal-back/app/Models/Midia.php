<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model Midia
 *
 * Papel Didático:
 * Armazena imagens enviadas pelos usuários diretamente no banco de dados
 * (em Base64) para garantir persistência em ambientes de nuvem com sistema
 * de arquivos efêmero, como o Render.
 */
class Midia extends Model
{
    // Define explicitamente a tabela utilizada pelo Eloquent
    protected $table = 'midias';

    // Campos permitidos para gravação em massa ao salvar novos uploads
    protected $fillable = [
        'nome_original',
        'mime_type',
        'conteudo_base64',
        'tamanho',
    ];

    /**
     * Garante tipagem numérica para o tamanho do arquivo em bytes.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tamanho' => 'integer',
        ];
    }
}
