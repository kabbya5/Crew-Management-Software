<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('crew_activity_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('crew_id')->index();

            $table->foreignId('user_id')
                ->nullable()
                ->index();

            $table->string('module');
            $table->unsignedBigInteger('record_id')->nullable();

            $table->string('action');
            $table->string('description')->nullable();

            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();

            $table->timestamps();

            $table->index(['crew_id', 'created_at']);
            $table->index(['module', 'action']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crew_activity_logs');
    }
};
