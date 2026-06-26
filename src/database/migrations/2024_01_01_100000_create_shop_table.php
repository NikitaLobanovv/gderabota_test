<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shop', function (Blueprint $table) {
            $table->integer('id')->autoIncrement();
            $table->char('article', 10);
            $table->char('dealer', 10);
            $table->float('price');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shop');
    }
};
