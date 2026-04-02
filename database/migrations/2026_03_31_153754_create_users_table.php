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
        Schema::create('users', function (Blueprint $table) {
            $table->id(); 
        
            $table->string('npm')->unique(); 
            $table->string('kode_jurusan');
            $table->string('angkatan');
            $table->string('urutan');
        
            $table->string('name'); 
        
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function definition()
    {
        return [
            'npm' => $this->faker->unique()->numerify('20######'),
            'name' => $this->faker->name(),
        ];
    }
};
