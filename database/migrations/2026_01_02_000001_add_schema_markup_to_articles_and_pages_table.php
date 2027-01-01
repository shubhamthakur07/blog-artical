<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->longText('schema_markup')->nullable()->after('meta_description');
        });

        Schema::table('pages', function (Blueprint $table) {
            $table->longText('schema_markup')->nullable()->after('meta_description');
        });
    }

    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn('schema_markup');
        });

        Schema::table('pages', function (Blueprint $table) {
            $table->dropColumn('schema_markup');
        });
    }
};
