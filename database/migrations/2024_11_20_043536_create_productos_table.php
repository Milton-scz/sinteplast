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
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->decimal('precio', 8, 2);
            $table->string('imagen_url');
            $table->integer('cantidad');
            $table->string('descripcion');
            $table->foreignId('presentacion_id')->nullable()
                ->constrained('presentacions')
                ->nullOnDelete();
            $table->foreignId('tipo_de_producto_id')->nullable()
                ->constrained('tipo_de_productos')
                ->nullOnDelete();
            $table->foreignId('categoria_id')->nullable()
                ->constrained('categorias')
                ->nullOnDelete();
            $table->boolean('disponible')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
