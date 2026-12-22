<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('formas_pagamento', function (Blueprint $table) {
            $table->id();
            $table->string('descricao');
            $table->unsignedTinyInteger('numero_parcelas');
            $table->timestamps();
        });

        Schema::create('itens_forma_pagamento', function (Blueprint $table) {
            $table->id();
            $table->foreignId('forma_pagamento_id')->constrained('formas_pagamento')->cascadeOnDelete();
            $table->unsignedTinyInteger('porcentagem');
            $table->unsignedSmallInteger('dia');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('itens_forma_pagamento');
        Schema::dropIfExists('formas_pagamento');
    }
};
