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
        Schema::table('users', function (Blueprint $table) {
            $table->foreign('current_organization_id')->references('id')->on('organizations');
            $table->foreign('default_organization_id')->references('id')->on('organizations');
        });

        Schema::table('roles', function (Blueprint $table) {
            $table->foreign('organization_id')->references('id')->on('organizations');
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->foreign('organization_id')->references('id')->on('organizations');
        });

        Schema::table('notes', function (Blueprint $table) {
            $table->foreign('organization_id')->references('id')->on('organizations');
        });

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
            $table->foreign('organization_id')->references('id')->on('organizations');
        });

        Schema::table('stock_lots', function (Blueprint $table) {
            $table->foreign('stock_item_id')->references('id')->on('stock_items');
            $table->foreign('stock_location_id')->references('id')->on('stock_locations');
            $table->foreign('organization_id')->references('id')->on('organizations');
        });

        Schema::table('stock_assignments', function (Blueprint $table) {
            $table->foreign('stock_lot_id')->references('id')->on('stock_lots');
            $table->foreign('project_edition_id')->references('id')->on('project_editions');
            $table->foreign('organization_id')->references('id')->on('organizations');
        });

        Schema::table('stock_categories', function (Blueprint $table) {
            $table->foreign('organization_id')->references('id')->on('organizations');
        });

        Schema::table('stock_locations', function (Blueprint $table) {
            $table->foreign('organization_id')->references('id')->on('organizations');
        });

        Schema::table('file_categories', function (Blueprint $table) {
            $table->foreign('organization_id')->references('id')->on('organizations');
        });

        Schema::table('files', function (Blueprint $table) {
            $table->foreign('organization_id')->references('id')->on('organizations');
            $table->foreign('file_category_id')->references('id')->on('file_categories');
        });

        Schema::table('organization_user', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('organization_id')->references('id')->on('organizations');
            $table->foreign('role_id')->references('id')->on('roles');
        });

        Schema::table('assignments', function (Blueprint $table) {
            $table->foreign('task_id')->references('id')->on('tasks');
            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('assigned_by')->references('id')->on('users');
            $table->foreign('project_id')->references('id')->on('projects');
            $table->foreign('project_edition_id')->references('id')->on('project_editions');
            $table->foreign('stock_lot_id')->references('id')->on('stock_lots');
        });

        Schema::table('tasks', function (Blueprint $table) {
            $table->foreign('organization_id')->references('id')->on('organizations');
        });

        Schema::table('stock_alerts', function (Blueprint $table) {
            $table->foreign('stock_lot_id')->references('id')->on('stock_lots');
            $table->foreign('stock_item_id')->references('id')->on('stock_items');
            $table->foreign('project_edition_id')->references('id')->on('project_editions');
            $table->foreign('organization_id')->references('id')->on('organizations');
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
