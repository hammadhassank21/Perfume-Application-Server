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
        Schema::create('scents_meta', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('scent_id');
            $table->foreign('scent_id')->references('id')->on('scents')->onDelete('cascade');

            $table->string('parent');
            $table->string('key');
            $table->string('value');
            $table->string('value2')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scents_meta');
    }
};
