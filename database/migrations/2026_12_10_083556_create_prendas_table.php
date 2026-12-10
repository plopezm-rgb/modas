<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prendas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('talla');
            $table->string('color');
            $table->decimal('precio', 8, 2);
            $table->integer('stock');
            $table->timestamps();
        });

        DB::table('prendas')->insert([
            ['nombre' => 'Camiseta básica',   'talla' => 'M',  'color' => 'Blanco', 'precio' => 9.99,  'stock' => 40, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Vaqueros slim',     'talla' => '42', 'color' => 'Azul',   'precio' => 39.95, 'stock' => 25, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Sudadera capucha',  'talla' => 'L',  'color' => 'Negro',  'precio' => 29.90, 'stock' => 18, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Chaqueta bomber',   'talla' => 'S',  'color' => 'Verde',  'precio' => 54.50, 'stock' => 10, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Vestido de verano', 'talla' => 'M',  'color' => 'Rojo',   'precio' => 34.00, 'stock' => 15, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Pantalón chino',    'talla' => '40', 'color' => 'Beige',  'precio' => 27.95, 'stock' => 30, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('prendas');
    }
};