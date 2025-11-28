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
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            // INPUT TEXT
            $table->string('title');

            // TEXTAREA
            $table->text('description')->nullable();

            // NUMBER
            $table->integer('view_count')->default(0);

            // RADIO (contoh: status: draft/published)
            $table->enum('status', ['draft', 'published'])->default('draft');

            // CHECKBOX (boleh banyak → simpan sebagai JSON)
            $table->json('options')->nullable();
            // contoh isi JSON: ["option_a", "option_b"]

            // SELECT (single)
            $table->string('category')->nullable();
            // contoh: "Technology", "Sport"

            // SELECT MULTIPLE
            $table->json('tags')->nullable();
            // contoh: ["laravel","vue","php"]

            // COLOR INPUT
            $table->string('color', 20)->nullable();

            // INPUT DATE
            $table->date('publish_date')->nullable();

            // DATETIME
            $table->dateTime('event_time')->nullable();

            // IMAGE UPLOAD (simpan nama/path)
            $table->string('image')->nullable();

            // MAP (Leaflet) → simpan latitude & longitude
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
