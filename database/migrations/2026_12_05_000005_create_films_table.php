<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('films', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('country_id')->nullable()
                ->constrained('countries')->nullOnDelete();
            $table->unsignedSmallInteger('duration');      // длительность, мин
            $table->year('year_of_issue');             // год выпуска
            $table->unsignedTinyInteger('age')->default(0); // возрастное ограничение, 0/6/12/16/18
            $table->string('link_img')->nullable();
            $table->string('link_kinopoisk')->nullable();
            $table->string('link_video');
            $table->timestamps();
            $table->softDeletes();
        });

        // Связь «многие ко многим»: фильм ↔ категории
        Schema::create('categories_films', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('film_id')->constrained()->cascadeOnDelete();
            $table->unique(['category_id', 'film_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories_films');
        Schema::dropIfExists('films');
    }
};
