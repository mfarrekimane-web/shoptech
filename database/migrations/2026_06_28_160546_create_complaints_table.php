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
    Schema::create('complaints', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->foreignId('product_id')->constrained()->onDelete('cascade');
        $table->string('subject');
        $table->text('message');
        $table->enum('status', ['nouveau', 'en_traitement', 'résolu'])->default('nouveau');
        $table->enum('priority', ['faible', 'moyenne', 'haute'])->default('moyenne');
        $table->boolean('from_review')->default(false);
        $table->integer('review_rating')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('complaints');
    }
};
