<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Cria a tabela de mídias para persistência permanente de imagens no banco de dados.
     *
     * Por quê: Em hospedagens com disco efêmero (como o Render), arquivos salvos
     * em storage/app/public são perdidos a cada deploy ou reinicialização.
     */
    public function up(): void
    {
        Schema::create('midias', function (Blueprint $table) {
            $table->id();
            // Nome original do arquivo enviado para referência administrativa
            $table->string('nome_original')->nullable();
            // Tipo MIME (ex: image/jpeg, image/png) necessário para o cabeçalho Content-Type
            $table->string('mime_type', 100);
            // Conteúdo codificado em Base64 (longText garante compatibilidade idêntica entre SQLite, MySQL e PostgreSQL)
            $table->longText('conteudo_base64');
            // Tamanho original do arquivo em bytes
            $table->unsignedBigInteger('tamanho');
            $table->timestamps();
        });
    }

    /**
     * Remove a tabela de mídias em caso de rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('midias');
    }
};
