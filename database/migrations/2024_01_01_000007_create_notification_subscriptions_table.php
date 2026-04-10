<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notification_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->string('user_identifier', 255);
            $table->enum('channel', ['line', 'email']);
            $table->string('channel_value', 255);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->unique(['channel', 'channel_value']);
            $table->index('channel');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_subscriptions');
    }
};
