<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('catalog_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('catalog_category_id')->nullable()->constrained('catalog_categories')->nullOnDelete();
            $table->foreignId('service_id')->nullable()->constrained('services')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('summary');
            $table->longText('description')->nullable();
            $table->json('features')->nullable();
            $table->json('tech_stack')->nullable();
            $table->unsignedBigInteger('starting_price')->nullable();
            $table->string('demo_url')->nullable();
            $table->string('thumbnail_path')->nullable();
            $table->string('preview_key')->nullable();
            $table->string('status')->default('draft');
            $table->boolean('is_featured')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['status', 'catalog_category_id', 'sort_order'], 'catalog_items_public_category_idx');
            $table->index(['status', 'is_featured', 'sort_order'], 'catalog_items_public_featured_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('catalog_items');
    }
};
