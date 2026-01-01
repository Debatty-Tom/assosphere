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
        Schema::create('stock_assignments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('stock_lot_id');
            $table->unsignedBigInteger('project_edition_id');
            $table->unsignedBigInteger('organization_id');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_assignments');
    }
};
