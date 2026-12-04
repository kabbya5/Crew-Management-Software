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
        Schema::create('crew_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('crew_id')
                ->constrained('crews')
                ->cascadeOnDelete();

            $table->foreignId('vacancy_id')
                ->nullable()
                ->constrained('vacancies')
                ->nullOnDelete();

            // Interview
            $table->string('interview_result')->default('Pending');
            $table->date('interview_date')->nullable();

            // Approval
            $table->string('principal_approval')->default('Pending');

            // Visa and travel
            $table->string('visa_status')->default('Pending');
            $table->string('travel_status')->default('Pending');

            // Contract
            $table->boolean('contract_signed')->default(false);

            // Salary and joining
            $table->decimal('salary', 10, 2)->nullable();
            $table->date('expected_joining')->nullable();

            // Follow-up
            $table->string('next_action')->nullable();
            $table->date('follow_up_date')->nullable();
            $table->string('responsible_staff')->nullable();

            // Notes
            $table->text('notes')->nullable();

            // Pipeline
            $table->string('status')->default('applied');

            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index(['crew_id', 'vacancy_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crew_applications');
    }
};
