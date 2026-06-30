<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('impacts', function (Blueprint $table) {
            $table->id();
            $table->string('value'); // e.g. "7.311", "200+", etc.
            $table->string('label_id'); // e.g. "Dana Hibah Dikelola"
            $table->string('label_en');
            $table->string('sublabel_id')->nullable(); // e.g. "Pemerintah, NGO, Seniman & Sekolah"
            $table->string('sublabel_en')->nullable();
            $table->string('icon'); // icon class or inline svg name
            $table->integer('order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('impacts');
    }
};
