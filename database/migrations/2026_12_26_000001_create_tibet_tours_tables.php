<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trip_themes', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('image')->nullable();
            $table->text('description')->nullable();
            $table->text('intro')->nullable();
            $table->longText('moretext')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('destinations', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('subtitle')->nullable();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('tours', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trip_theme_id')->nullable()->constrained('trip_themes')->nullOnDelete();
            $table->string('code', 30)->nullable();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('short_title')->nullable();
            $table->string('tagline')->nullable();
            $table->string('duration', 80)->nullable();
            $table->unsignedSmallInteger('days_count')->default(1);
            $table->string('route', 500)->nullable();
            $table->string('best_for')->nullable();
            $table->text('highlights')->nullable();
            $table->text('travel_notice')->nullable();
            $table->longText('overview')->nullable();
            $table->string('image')->nullable();
            $table->string('tour_type', 20)->default('both');
            $table->string('featured_section', 30)->nullable();
            $table->json('included')->nullable();
            $table->json('excluded')->nullable();
            $table->json('remarks')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('tour_itineraries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_id')->constrained('tours')->cascadeOnDelete();
            $table->unsignedSmallInteger('day_number')->default(1);
            $table->string('day_title');
            $table->text('description')->nullable();
            $table->string('accommodation')->nullable();
            $table->string('meals')->nullable();
            $table->timestamps();
        });

        Schema::create('destination_tour', function (Blueprint $table) {
            $table->id();
            $table->foreignId('destination_id')->constrained('destinations')->cascadeOnDelete();
            $table->foreignId('tour_id')->constrained('tours')->cascadeOnDelete();
            $table->unique(['destination_id', 'tour_id']);
        });

        Schema::create('tour_collections', function (Blueprint $table) {
            $table->id();
            $table->string('group_type', 20)->default('private');
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('intro')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('collection_tour', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_collection_id')->constrained('tour_collections')->cascadeOnDelete();
            $table->foreignId('tour_id')->constrained('tours')->cascadeOnDelete();
            $table->unique(['tour_collection_id', 'tour_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('collection_tour');
        Schema::dropIfExists('tour_collections');
        Schema::dropIfExists('destination_tour');
        Schema::dropIfExists('tour_itineraries');
        Schema::dropIfExists('tours');
        Schema::dropIfExists('destinations');
        Schema::dropIfExists('trip_themes');
    }
};
