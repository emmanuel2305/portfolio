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
        Schema::create('service_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Service Details
            $table->enum('service_type', ['student_project', 'startup_coding'])->default('student_project');
            $table->string('project_name');
            $table->text('project_description');
            
            // Technical Requirements
            $table->json('tech_stack')->nullable(); // Array of technologies needed
            $table->enum('complexity', ['simple', 'moderate', 'complex'])->default('moderate');
            
            // Timeline
            $table->enum('timeline', ['1-2_weeks', '2-4_weeks', '1-2_months', '2-3_months', '3+_months'])->default('1-2_months');
            $table->date('preferred_start_date')->nullable();
            $table->date('deadline')->nullable();
            
            // Budget & Contact
            $table->enum('budget_range', ['under_10k', '10k-25k', '25k-50k', '50k-100k', '100k+'])->nullable();
            $table->string('contact_phone', 15);
            $table->string('contact_email');
            $table->text('additional_info')->nullable();
            
            // File attachments (store file paths)
            $table->json('attachments')->nullable();
            
            // Status Management
            $table->enum('status', ['pending', 'reviewing', 'quoted', 'accepted', 'in_progress', 'completed', 'cancelled'])
                  ->default('pending');
            $table->decimal('quoted_price', 10, 2)->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('quoted_at')->nullable();
            $table->timestamp('accepted_at')->nullable();
            
            // IP and User Agent for security
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            
            $table->timestamps();
            
            // Indexes for better performance
            $table->index('user_id');
            $table->index('status');
            $table->index('service_type');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_requests');
    }
};