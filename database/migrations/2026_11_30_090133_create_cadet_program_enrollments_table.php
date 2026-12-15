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
        Schema::create('cadet_program_enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cadet_program_id')
                ->constrained('cadet_programs')
                ->cascadeOnDelete();

            $table->foreignId('crew_id')
                ->constrained('crews')
                ->cascadeOnDelete();

            $table->enum('cadet_type', ['deck', 'engine']);

            $table->decimal('package_amount', 12, 2)->default(0);

            $table->string('status')->default('enrolled');

            $table->timestamp('enrolled_at')->useCurrent();

            $table->unique(
                ['cadet_program_id', 'crew_id'],
                'program_crew_unique'
            );

            $table->date('arrival_date')->nullable();

            $table->string('visa_status')->default('Pending');
            $table->string('admission_status')->default('Pending');
            $table->string('accommodation_status')->default('Pending');
            $table->string('food_status')->default('Pending');
            $table->string('training_status')->default('Not started');
            $table->string('interview_status')->default('Pending');

            $table->string('joining_note')->nullable();

            $table->decimal('paid_amount', 12, 2)->default(0);
            $table->boolean('policy_accepted')->default(false);

            $table->string('exception_status')->default('None');
            $table->date('extension_date')->nullable();
            $table->decimal('refund_amount', 12, 2)->nullable();
            $table->text('exception_note')->nullable();
            $table->string('medical_status')->default('Pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cadet_program_enrollments');
    }
};
