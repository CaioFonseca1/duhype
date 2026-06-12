<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->decimal('valor_total', 10, 2);
            $table->string('status_pagamento', 50)->default('Pendente');
            $table->string('metodo_pagamento', 50)->nullable();
            $table->timestamp('data_pedido')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};
