<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contas_receber', function (Blueprint $table) {
            $table->id();
            $table->string('documento');
            $table->foreignId('cliente_id')->constrained('usuarios');
            $table->foreignId('venda_id')->nullable()->constrained('vendas')->nullOnDelete();
            $table->date('data_vencimento');
            $table->decimal('valor', 12, 2);
            $table->date('data_pagamento')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contas_receber');
    }
};
