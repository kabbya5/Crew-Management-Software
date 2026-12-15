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
        Schema::create('cadet_attendances', function (Blueprint $table) {
            $table->id();

            $table->foreignId('enrollment_id')
                ->constrained('cadet_program_enrollments')
                ->cascadeOnDelete();

            $table->date('training_date');
            $table->string('subject')->nullable();
            $table->decimal('hours', 5, 2)->default(0);

            $table->enum('status', [
                'Present',
                'Absent',
                'Excused',
            ])->default('Present');

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->unique(['enrollment_id', 'training_date', 'subject']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cadet_attendances');
    }
};
