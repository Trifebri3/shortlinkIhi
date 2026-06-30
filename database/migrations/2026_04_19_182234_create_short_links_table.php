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
    Schema::create('short_links', function (Blueprint $table) {
        $table->id();
        $table->string('brand_prefix')->index(); // ihi, civic, dll
        $table->string('slug');                  // akuauahah, pendaftaran
        $table->text('original_url');            // URL tujuan yang panjang
        $table->integer('clicks')->default(0);
        $table->timestamps();

        // Biar nggak ada duplikat untuk kombinasi brand + slug yang sama
        $table->unique(['brand_prefix', 'slug']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('short_links');
    }
};
