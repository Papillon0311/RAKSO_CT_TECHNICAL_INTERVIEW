<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_requests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id');
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('assigned_to')->nullable(); 
            $table->string('service_type');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->date('requested_date');
            $table->text('reason')->nullable();        
            $table->unsignedBigInteger('reviewed_by')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->unsignedInteger('version')->default(0); 
            $table->timestamps();
            $table->softDeletes();
            $table->unique(
                ['tenant_id', 'student_id', 'service_type', 'requested_date', 'status'],
                'unique_pending_request'
            );

            $table->index(['tenant_id', 'status']);
            $table->index(['tenant_id', 'created_at']);
            $table->index(['tenant_id', 'assigned_to']);
            $table->foreign('tenant_id')->references('id')->on('tenants');
            $table->foreign('student_id')->references('id')->on('students');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_requests');
    }
};
