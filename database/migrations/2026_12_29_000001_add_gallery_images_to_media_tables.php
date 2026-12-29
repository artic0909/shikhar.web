<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['tours', 'destinations', 'trip_themes', 'testimonials'] as $tableName) {
            if (! Schema::hasColumn($tableName, 'gallery_images')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->json('gallery_images')->nullable()->after('image');
                });
            }
        }
    }

    public function down(): void
    {
        foreach (['tours', 'destinations', 'trip_themes', 'testimonials'] as $tableName) {
            if (Schema::hasColumn($tableName, 'gallery_images')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropColumn('gallery_images');
                });
            }
        }
    }
};
