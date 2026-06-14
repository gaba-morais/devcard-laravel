<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crachas', function (Blueprint $table) {
            $table->id();
            $table->string('numero', 20);
            $table->date('data_validade');
            $table->foreignId('funcionario_id')->unique()->constrained('funcionarios')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crachas');
    }
};
