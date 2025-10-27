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
        Schema::create('animals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cage_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('strain');
            $table->integer('total_count');
            $table->integer('male_count');
            $table->integer('female_count');
            $table->string('genotype');
            $table->date('dob');
            $table->string('manager');
            $table->string('type')->default('basic');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('animals');
    }
};
