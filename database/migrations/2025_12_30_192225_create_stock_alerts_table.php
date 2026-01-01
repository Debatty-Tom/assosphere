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
        Schema::create('stock_alerts', function (Blueprint $table) {
            $table->id();
            $table->string('type');
            $table->unsignedBigInteger('stock_lot_id')->nullable();
            $table->unsignedBigInteger('stock_item_id')->nullable();
            $table->unsignedBigInteger('project_edition_id')->nullable();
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
        Schema::dropIfExists('stock_alerts');
    }
};
