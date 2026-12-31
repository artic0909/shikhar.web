<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('enquiries', 'origin_detail')) {
            Schema::table('enquiries', function (Blueprint $table) {
                $table->string('origin_detail')->nullable()->after('source');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('enquiries', 'origin_detail')) {
            Schema::table('enquiries', function (Blueprint $table) {
                $table->dropColumn('origin_detail');
            });
        }
    }
};
