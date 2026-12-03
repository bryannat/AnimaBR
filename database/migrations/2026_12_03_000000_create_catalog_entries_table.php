<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('catalog_entries', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('type');
            $table->text('summary');
            $table->longText('description')->nullable();
            $table->string('image')->nullable();
            $table->string('accent', 7)->default('#ffb52e');
            $table->unsignedSmallInteger('year')->nullable();
            $table->string('status')->nullable();
            $table->string('genre')->nullable();
            $table->string('technique')->nullable();
            $table->string('platform')->nullable();
            $table->string('studio')->nullable();
            $table->string('creator')->nullable();
            $table->string('featured_video')->nullable();
            $table->string('official_url')->nullable();
            $table->json('sources')->nullable();
            $table->json('metadata')->nullable();
            $table->boolean('verified')->default(false);
            $table->boolean('featured')->default(false);
            $table->timestamps();

            $table->index(['type', 'year']);
            $table->index(['featured', 'verified']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('catalog_entries');
    }
};
