<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('buyer_requests', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone');
            $table->string('type');
            $table->foreignId('area_id')->nullable()->constrained()->restrictOnDelete();
            $table->unsignedInteger('min_size_m2')->nullable();
            $table->unsignedInteger('max_price')->nullable();
            $table->string('language', 5)->default('en');
            $table->string('status')->default('active');
            $table->string('telegram_token')->unique();
            $table->bigInteger('telegram_chat_id')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('buyer_requests');
    }
};
