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
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();

            // Related crew is optional
            $table->foreignId('crew_id')
                ->nullable()
                ->constrained('crews')
                ->nullOnDelete();

            $table->string('title');
            $table->string('owner');
            $table->string('office')->nullable();

            $table->date('due_date')->nullable();

            $table->enum('priority', [
                'normal',
                'high',
                'urgent',
            ])->default('normal');

            $table->enum('status', [
                'open',
                'in_progress',
                'done',
            ])->default('open');

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['status', 'due_date']);
            $table->index('priority');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
