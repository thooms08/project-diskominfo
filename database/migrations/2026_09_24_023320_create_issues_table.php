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
        Schema::create('issues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recomendation_id')->constrained()->cascadeOnDelete();
            $table->string('category')->nullable();
            $table->text('main_topic')->nullable();
            $table->bigInteger('number_of_complaints')->default('1');
            $table->enum('source', ['instagram','facebook','tiktok','youtube','X','linkind','threads'])->default('instagram');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('issues');
    }
};
