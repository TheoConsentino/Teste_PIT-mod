<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('presencas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chamada_id')->constrained('chamadas');
            $table->foreignId('aluno_id')->constrained('users');
            $table->enum('status', ['presente', 'ausente', 'suspeito'])->default('ausente');
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->timestamps();
            
            $table->unique(['chamada_id', 'aluno_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('presencas');
    }
};