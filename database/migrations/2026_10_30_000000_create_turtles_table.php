<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('turtles', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('latin_name');
            $table->string('type');
            $table->string('short_description');
            $table->text('full_description');
            $table->unsignedSmallInteger('size')->nullable();          // длина панциря, см
            $table->string('habitat')->nullable();
            $table->string('diet')->nullable();
            $table->unsignedSmallInteger('lifespan_min')->nullable();   // лет, от
            $table->unsignedSmallInteger('lifespan_max')->nullable();   // лет, до
            $table->date('discovered_at')->nullable();
            $table->string('image_path')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('turtles');
    }
};
