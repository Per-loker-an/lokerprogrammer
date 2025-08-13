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
        Schema::create('job_postings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_profile_id')->constrained('company_profiles')->cascadeOnDelete();
            $table->string('title');
            $table->string('salary_range');
            $table->text('requirements');
            $table->string('contact_whatsapp');
            $table->string('contact_email');
            $table->string('application_link')->nullable();
            $table->enum('status', ['open', 'closed'])->default('open');
            $table->string('location')->nullable();
            $table->enum('job_type', ['full_time','part_time','contract','internship','freelance'])->nullable();
            $table->text('description')->nullable();
            $table->enum('category', ['frontend', 'backend', 'fullstack', 'mobile', 'devops', 'other'])->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_postings');
    }
};
