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
        Schema::table('galleries', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('id');
            $table->string('location_id')->nullable()->after('category_en');
            $table->string('location_en')->nullable()->after('location_id');
            $table->date('event_date')->nullable()->after('location_en');
            $table->json('photos')->nullable()->after('image');
            $table->boolean('is_featured')->default(true)->after('photos');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('galleries', function (Blueprint $table) {
            $table->dropColumn(['slug', 'location_id', 'location_en', 'event_date', 'photos', 'is_featured']);
        });
    }
};
