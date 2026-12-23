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

        Schema::create('salaries', function (Blueprint $table) {

            $table->id();

            $table->foreignId('user_id')
                ->nullable()->constrained('users')->nullOnDelete();

            $table->foreignId('crew_id')
                ->constrained('crews')->restrictOnDelete();

            $table->foreignId('application_id')
                ->nullable()->constrained('crew_applications')->nullOnDelete();

            $table->foreignId('vacancy_id')
                ->nullable()->constrained('vacancies')->nullOnDelete();

            $table->foreignId('vessel_id')
                ->nullable()->constrained('vessels')->nullOnDelete();

            $table->unsignedTinyInteger('month');
            $table->unsignedSmallInteger('year');

            // Contract information snapshot
            $table->decimal('contract_salary', 15, 2);
            $table->unsignedInteger('contract_months');
            $table->decimal('basic_salary', 15, 2);

            // Earnings
            $table->decimal('allowance', 15, 2)->default(0);
            $table->decimal('bonus', 15, 2)->default(0);
            $table->decimal('overtime', 15, 2)->default(0);
            $table->decimal('gross_salary', 15, 2)->default(0);

            // Deductions
            $table->decimal('deduction', 15, 2)->default(0);
            $table->decimal('advance_deduction', 15, 2)->default(0);

            // Final calculation
            $table->decimal('net_salary', 15, 2)->default(0);
            $table->decimal('paid_amount', 15, 2)->default(0);

            $table->string('currency', 3)->default('USD');

            $table->enum('status', [
                'draft',
                'approved',
                'partial',
                'paid',
                'cancelled'
            ])->default('draft');

            $table->text('notes')->nullable();

            $table->foreignId('approved_by')
                ->nullable()->constrained('users')->nullOnDelete();

            $table->timestamp('approved_at')->nullable();

            $table->timestamps();

            $table->unique(['crew_id', 'month', 'year']);

            $table->index(['vessel_id', 'month', 'year']);
            $table->index(['status', 'year', 'month']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salaries');
    }
};
