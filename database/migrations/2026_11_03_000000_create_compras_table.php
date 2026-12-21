<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('compras', function (Blueprint $table) {
            $table->id();
            $table->string('documento');
            $table->foreignId('fornecedor_id')->constrained('usuarios');
            $table->foreignId('forma_pagamento_id')->constrained('formas_pagamento');
            $table->foreignId('orcamento_compra_id')->nullable()->constrained('orcamentos_compra')->nullOnDelete();
            $table->date('data');
            $table->decimal('valor', 12, 2);
            $table->timestamps();
        });

        Schema::create('itens_compra', function (Blueprint $table) {
            $table->id();
            $table->foreignId('compra_id')->constrained('compras')->cascadeOnDelete();
            $table->foreignId('produto_id')->constrained('produtos');
            $table->unsignedInteger('quantidade');
            $table->decimal('valor_unitario', 12, 2);
            $table->decimal('valor_total', 12, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('itens_compra');
        Schema::dropIfExists('compras');
    }
};
