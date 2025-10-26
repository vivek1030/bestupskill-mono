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
        Schema::create('course_bundle_map', function (Blueprint $table) {
            $table->id(); // AUTO_INCREMENT primary key

            $table->string('title', 255);
            $table->unsignedBigInteger('bundle_id');
            $table->unsignedBigInteger('course_id');
            $table->integer('order');
            $table->boolean('is_active')->default(true);

            $table->timestamps(6); // created_at & updated_at with microsecond precision

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_bundle_map');
    }
};
