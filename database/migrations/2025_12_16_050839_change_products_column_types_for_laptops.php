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
            $table->string('processor')->nullable()->change();
            $table->string('ram')->nullable()->change();
            $table->string('storage')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->integer('processor')->nullable()->change();
            $table->integer('ram')->nullable()->change();
            $table->decimal('storage', 10, 2)->nullable()->change();
        });
    }
};
