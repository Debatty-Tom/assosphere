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
        Schema::table('project_editions', function (Blueprint $table) {
            $table->foreign('project_id')->references('id')->on('projects');
        });

        Schema::table('notes', function (Blueprint $table) {
            $table->foreign('author_id')->references('id')->on('users');
            $table->foreign('project_id')->references('id')->on('projects');
            $table->foreign('project_edition_id')->references('id')->on('project_editions');
        });

        Schema::table('stock_items', function (Blueprint $table) {
            $table->foreign('stock_category_id')->references('id')->on('stock_categories');
        });

        Schema::table('stock_lots', function (Blueprint $table) {
            $table->foreign('stock_item_id')->references('id')->on('stock_items');
            $table->foreign('stock_location_id')->references('id')->on('stock_locations');
        });

        Schema::table('stock_assignments', function (Blueprint $table) {
            $table->foreign('stock_lot_id')->references('id')->on('stock_lots');
            $table->foreign('project_edition_id')->references('id')->on('project_editions');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
