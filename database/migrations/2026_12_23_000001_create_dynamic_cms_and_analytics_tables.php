<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('group')->default('general')->index();
            $table->string('label')->nullable();
            $table->string('type')->default('text'); // text, textarea, color, image, select, boolean, number
            $table->text('value_id')->nullable();
            $table->text('value_en')->nullable();
            $table->timestamps();
        });

        Schema::create('page_sections', function (Blueprint $table) {
            $table->id();
            $table->string('page')->default('home')->index(); // home, tentang, program, mitra, tim, kegiatan, galeri, berita, perpustakaan, kontak
            $table->string('layout_type')->default('text_image_right'); // text_image_right, text_image_left, banner_cta, rich_text, quote, image_showcase
            $table->string('badge_id')->nullable();
            $table->string('badge_en')->nullable();
            $table->string('title_id');
            $table->string('title_en')->nullable();
            $table->longText('content_id')->nullable();
            $table->longText('content_en')->nullable();
            $table->string('image')->nullable();
            $table->string('bg_color')->default('#ffffff');
            $table->string('text_color')->default('#1f2937');
            $table->string('button_text_id')->nullable();
            $table->string('button_text_en')->nullable();
            $table->string('button_url')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('page_visits', function (Blueprint $table) {
            $table->id();
            $table->string('url', 500);
            $table->string('path', 255)->index();
            $table->string('route_name', 120)->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->string('session_id', 120)->nullable()->index();
            $table->string('referrer', 500)->nullable();
            $table->string('referrer_domain', 150)->nullable()->index();
            $table->string('utm_source', 100)->nullable()->index();
            $table->string('utm_medium', 100)->nullable();
            $table->string('utm_campaign', 100)->nullable();
            $table->string('device_type', 20)->default('desktop')->index(); // desktop, mobile, tablet
            $table->string('browser', 60)->nullable();
            $table->string('os', 60)->nullable();
            $table->string('locale', 10)->default('id');
            $table->text('user_agent')->nullable();
            $table->timestamp('visited_at')->useCurrent()->index();
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('email', 150);
            $table->string('phone', 100)->nullable();
            $table->string('subject', 200);
            $table->text('message');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('page_visits');
        Schema::dropIfExists('page_sections');
        Schema::dropIfExists('site_settings');
    }
};
