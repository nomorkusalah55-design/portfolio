<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('funded_accounts', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('fase');
            $table->decimal('ukuran', 12, 2);
            $table->string('status')->default('aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('funded_accounts');
    }
};