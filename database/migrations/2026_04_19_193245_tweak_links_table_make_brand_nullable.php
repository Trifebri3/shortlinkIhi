<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
{
    // Pastikan menggunakan 'short_links'
    Schema::table('short_links', function (Blueprint $table) {
        $table->string('brand_prefix')->nullable()->change();
    });
}

public function down(): void
{
    Schema::table('short_links', function (Blueprint $table) {
        $table->string('brand_prefix')->nullable(false)->change();
    });
}
};
