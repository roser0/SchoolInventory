<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nombre_completo')->nullable();
            $table->string('telefono')->nullable();
            // Si quieres guardar el aula principal del profesor (opcional)
            $table->foreignId('aula_id')->nullable()->constrained('aulas')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['aula_id']);
            $table->dropColumn(['nombre_completo', 'telefono', 'aula_id']);
        });
    }
};
