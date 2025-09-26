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
        Schema::create('like_dislike_sents', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('scent_id');
            $table->unsignedBigInteger('user_id');
            $table->tinyInteger('like_dislike')->comment('1 = like, 0 = dislike');            
            $table->timestamps();

            $table->foreign('scent_id')->references('id')->on('scents')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('like_dislike_sents');
    }
};
