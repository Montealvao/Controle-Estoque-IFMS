<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('vendas', function (Blueprint $table) {
            $table->id();
            $table->string('documento');
            $table->foreignId('cliente_id')->constrained('usuarios');
            $table->foreignId('forma_pagamento_id')->constrained('formas_pagamento');
            // compra_direta | orcamento
            $table->string('tipo')->default('compra_direta');
            // pendente | aprovada | recusada
            $table->string('estado')->default('pendente');
            $table->date('data');
            $table->decimal('valor', 12, 2);
            $table->timestamps();
        });

        Schema::create('itens_venda', function (Blueprint $table) {
            $table->id();
            $table->foreignId('venda_id')->constrained('vendas')->cascadeOnDelete();
            $table->foreignId('produto_id')->constrained('produtos');
            $table->unsignedInteger('quantidade');
            $table->decimal('valor_unitario', 12, 2);
            $table->decimal('valor_total', 12, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('itens_venda');
        Schema::dropIfExists('vendas');
    }
};
