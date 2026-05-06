<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('external_id', 100)->nullable()->unique();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete()->index();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('botanical_name')->nullable();
            $table->text('description')->nullable();
            $table->string('extraction_method', 150)->nullable();
            $table->string('country_of_origin', 150)->nullable();
            $table->decimal('volume_ml', 8, 2)->default(0);
            $table->decimal('price', 10, 2)->default(0);
            $table->unsignedInteger('stock_quantity')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamp('last_synced_at')->nullable();
            $table->timestamps();
            $table->index(['category_id', 'is_active', 'stock_quantity']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
