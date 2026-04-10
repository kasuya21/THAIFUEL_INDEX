<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('error_logs', function (Blueprint $table) {
            $table->id();
            $table->string('error_type', 100);
            $table->text('message');
            $table->longText('stack_trace')->nullable();
            $table->json('context')->nullable();
            $table->enum('severity', ['info', 'warning', 'error', 'critical'])->default('error');
            $table->timestamp('resolved_at')->nullable();
            $table->timestamp('created_at')->useCurrent();
            
            $table->index('severity');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('error_logs');
    }
};
