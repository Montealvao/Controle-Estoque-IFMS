<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('contas_pagar', function (Blueprint $table) {
            $table->id();
            $table->string('documento');
            $table->foreignId('fornecedor_id')->constrained('usuarios');
            $table->foreignId('compra_id')->nullable()->constrained('compras')->nullOnDelete();
            $table->date('data_vencimento');
            $table->decimal('valor', 12, 2);
            $table->date('data_pagamento')->nullable();
            $table->string('situacao')->default('em_aberto');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contas_pagar');
    }
};
