<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('buyer_request_property', function (Blueprint $table) {
            $table->foreignId('buyer_request_id')->constrained()->cascadeOnDelete();
            $table->foreignId('property_id')->constrained()->cascadeOnDelete();
            $table->timestamp('notified_at')->nullable();
            $table->primary(['buyer_request_id', 'property_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('buyer_request_property');
    }
};
