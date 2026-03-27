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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->string('image')->nullable(); // Project ke screenshot ke liye
            $table->string('tech_stack'); // JSON ya comma separated string e.g., "Laravel, Vue, MySQL"
            $table->string('live_link')->nullable();
            $table->string('github_link')->nullable();
            $table->integer('sort_order')->default(0); // Projects ko order karne ke liye
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
