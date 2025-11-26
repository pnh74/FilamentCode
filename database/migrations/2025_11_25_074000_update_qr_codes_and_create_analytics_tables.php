<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('qr_codes', function (Blueprint $table) {
            $table->string('code')->unique()->nullable()->after('id'); // The short code for the URL
            $table->renameColumn('content', 'target_url'); // Rename content to target_url
        });

        Schema::create('qr_code_scans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('qr_code_id')->constrained()->cascadeOnDelete();
            $table->string('ip_address')->nullable();
            $table->string('user_agent')->nullable();
            $table->string('device_type')->nullable(); // mobile, desktop, tablet
            $table->string('os')->nullable(); // iOS, Android, Windows
            $table->string('browser')->nullable();
            $table->string('city')->nullable();
            $table->string('country')->nullable();
            $table->timestamp('scanned_at');
        });

        Schema::create('qr_code_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('qr_code_id')->constrained()->cascadeOnDelete();
            $table->string('type'); // time, language, device
            $table->string('value'); // '08:00-11:00', 'vi', 'iOS'
            $table->string('redirect_url');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('qr_code_rules');
        Schema::dropIfExists('qr_code_scans');
        Schema::table('qr_codes', function (Blueprint $table) {
            $table->renameColumn('target_url', 'content');
            $table->dropColumn('code');
        });
    }
};
