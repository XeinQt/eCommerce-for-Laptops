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
        Schema::table('products', function (Blueprint $table) {
            $table->renameColumn('location', 'brand');
            $table->renameColumn('bedrooms', 'processor');
            $table->renameColumn('bathrooms', 'ram');
            $table->renameColumn('area', 'storage');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->renameColumn('brand', 'location');
            $table->renameColumn('processor', 'bedrooms');
            $table->renameColumn('ram', 'bathrooms');
            $table->renameColumn('storage', 'area');
        });
    }
};
