<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('price_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('provider_id');
            $table->unsignedBigInteger('type_id');
            $table->decimal('price', 10, 2);
            $table->decimal('price_change', 10, 2)->nullable();
            $table->enum('status', ['UP', 'DOWN', 'STABLE', 'INITIAL'])->default('INITIAL');
            $table->date('effective_date');
            $table->boolean('is_tomorrow')->default(false);
            $table->timestamps();
            
            $table->foreign('provider_id')->references('id')->on('oil_providers')->onDelete('cascade');
            $table->foreign('type_id')->references('id')->on('oil_types')->onDelete('cascade');
            
            $table->unique(['provider_id', 'type_id', 'effective_date']);
            $table->index(['provider_id', 'type_id']);
            $table->index('effective_date');
            $table->index('is_tomorrow');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('price_logs');
    }
};
