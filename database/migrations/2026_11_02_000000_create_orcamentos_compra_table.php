<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orcamentos_compra', function (Blueprint $table) {
            $table->id();
            $table->string('documento');
            $table->foreignId('fornecedor_id')->constrained('usuarios')->cascadeOnDelete();
            $table->date('data');
            // em_analise | aprovado | recusado
            $table->string('estado')->default('em_analise');
            $table->timestamps();
        });

        Schema::create('itens_orcamento_compra', function (Blueprint $table) {
            $table->id();
            $table->foreignId('orcamento_compra_id')->constrained('orcamentos_compra')->cascadeOnDelete();
            $table->foreignId('produto_id')->constrained('produtos');
            $table->unsignedInteger('quantidade');
            // Preenchido pelo fornecedor ao responder; nulo enquanto aguarda proposta.
            $table->decimal('valor', 12, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('itens_orcamento_compra');
        Schema::dropIfExists('orcamentos_compra');
    }
};
