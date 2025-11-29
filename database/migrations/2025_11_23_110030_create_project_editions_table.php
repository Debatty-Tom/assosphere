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
        Schema::create('project_editions', function (Blueprint $table) {
            $table->id();
            $table->string('description');
            $table->timestamp('date');
            $table->unsignedBigInteger('project_id');
            $table->unsignedBigInteger('note_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_editions');
    }
};
