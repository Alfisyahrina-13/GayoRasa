<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('culinary', function (Blueprint $t) {
            $t->id();
            $t->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $t->string('name', 150);
            $t->string('slug')->unique();
            $t->string('image')->nullable();
            $t->text('description');
            $t->text('history')->nullable();
            $t->text('ingredients')->nullable();
            $t->text('instructions')->nullable();
            $t->text('extra_info')->nullable();
            $t->boolean('is_featured')->default(false);
            $t->timestamps();
        });

        Schema::create('cultures', function (Blueprint $t) {
            $t->id();
            $t->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $t->string('name', 150);
            $t->string('slug')->unique();
            $t->string('image')->nullable();
            $t->text('description');
            $t->text('history')->nullable();
            $t->boolean('is_featured')->default(false);
            $t->timestamps();
        });

        Schema::create('destinations', function (Blueprint $t) {
            $t->id();
            $t->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $t->string('name', 150);
            $t->string('slug')->unique();
            $t->string('image')->nullable();
            $t->string('location', 200);
            $t->text('description');
            $t->text('visit_info')->nullable();
            $t->boolean('is_featured')->default(false);
            $t->timestamps();
        });

        Schema::create('crafts', function (Blueprint $t) {
            $t->id();
            $t->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $t->string('name', 150);
            $t->string('slug')->unique();
            $t->string('image')->nullable();
            $t->string('artisan_name', 150)->nullable();
            $t->string('price_info', 100)->nullable();
            $t->string('contact', 100)->nullable();
            $t->text('description');
            $t->boolean('is_featured')->default(false);
            $t->timestamps();
        });

        Schema::create('articles', function (Blueprint $t) {
            $t->id();
            $t->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('title', 200);
            $t->string('slug')->unique();
            $t->string('image')->nullable();
            $t->string('excerpt', 300);
            $t->longText('content');
            $t->date('published_at');
            $t->timestamps();
        });

        Schema::create('events', function (Blueprint $t) {
            $t->id();
            $t->string('name', 150);
            $t->string('slug')->unique();
            $t->string('image')->nullable();
            $t->date('start_date');
            $t->date('end_date')->nullable();
            $t->string('location', 200);
            $t->text('description');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['events', 'articles', 'crafts', 'destinations', 'cultures', 'culinary'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
