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
        Schema::create('vacancies', function (Blueprint $table) {
            $table->id();
            $table->string('vacancy_code')->unique();

            $table->string('title');
            $table->string('client');
            $table->string('vessel');
            $table->string('imo', 7)->nullable();

            $table->foreignId('rank_id')->constrained('ranks')->onDelete('cascade');
            $table->string('type')->nullable();
            $table->string('nationality')->default('Any');

            $table->decimal('min_months', 8, 2)->nullable();
            $table->decimal('salary', 12, 2)->nullable();

            $table->unsignedInteger('slots');
            $table->unsignedInteger('joined')->default(0);

            $table->date('joining')->nullable();
            $table->unsignedInteger('contract_months')->nullable();

            $table->string('port')->nullable();

            $table->string('status')->default('Open');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vacancies');
    }
};
