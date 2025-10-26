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
        Schema::create('course_bundles', function (Blueprint $table) {
            $table->id(); // AUTO_INCREMENT primary key

            $table->string('title', 255);
            $table->text('description')->nullable();
            $table->text('image_url')->nullable();
            $table->integer('price')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedBigInteger('added_by')->nullable();

            $table->timestamps(6); // created_at & updated_at with microsecond precision
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_bundles');
    }
};
