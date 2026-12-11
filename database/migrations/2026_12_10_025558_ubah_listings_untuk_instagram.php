<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('listings', function (Blueprint $table) {
            $table->dropColumn(['judul', 'platform', 'harga']);
        });

        Schema::table('listings', function (Blueprint $table) {
            $table->string('username')->default('');
            $table->string('niche')->nullable();
            $table->unsignedInteger('pengikut')->default(0);
            $table->unsignedInteger('mengikuti')->default(0);
            $table->unsignedInteger('postingan')->default(0);
            $table->decimal('harga_usd', 10, 2)->default(0);
            $table->string('avatar')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('listings', function (Blueprint $table) {
            $table->dropColumn(['username', 'niche', 'pengikut', 'mengikuti', 'postingan', 'harga_usd', 'avatar']);
        });

        Schema::table('listings', function (Blueprint $table) {
            $table->string('judul')->default('');
            $table->string('platform')->default('');
            $table->unsignedBigInteger('harga')->default(0);
        });
    }
};