<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('work_orders', function (Blueprint $table) {
            $table->id();
            $table->string('requester_id', 20)->index('wo_requester_idx');
            $table->string('requester_department', 20)->index('wo_req_dept_idx');
            $table->string('operating_unit', 10)->index('wo_unit_idx');
            $table->string('service_department', 20)->index('wo_service_dept_idx');
            $table->string('service_type', 120)->nullable();
            $table->string('work_type', 30)->default('outsourced');
            $table->string('admin_category', 80)->nullable();
            $table->string('nature', 15)->default('normal');
            $table->text('description');
            $table->text('justification');
            $table->string('status', 50)->index('wo_status_idx');
            $table->string('current_step', 60)->nullable()->index('wo_step_idx');
            $table->decimal('provisional_amount', 12, 2)->nullable();
            $table->decimal('confirmed_estimate_amount', 12, 2)->nullable();
            $table->date('tentative_target_date')->nullable();
            $table->decimal('actual_amount', 12, 2)->nullable();
            $table->date('target_completion_date')->nullable();
            $table->string('vendor_name', 255)->nullable();
            $table->text('commercial_remarks')->nullable();
            $table->text('execution_remarks')->nullable();
            $table->date('completed_on')->nullable();
            $table->timestamp('acknowledgement_due_at')->nullable();
            $table->timestamp('acknowledged_at')->nullable();
            $table->text('acknowledgement_remarks')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->unsignedInteger('cycle')->default(1);
            $table->timestamps();
        });

        Schema::create('work_order_approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('work_order_id')->constrained('work_orders', 'id', 'woa_order_fk')->cascadeOnDelete();
            $table->unsignedInteger('cycle')->default(1);
            $table->unsignedInteger('sequence');
            $table->string('role', 60);
            $table->string('approval_type', 20)->default('portal');
            $table->string('status', 20)->default('pending');
            $table->string('approver_id', 20)->nullable()->index('woa_approver_idx');
            $table->string('decided_by', 20)->nullable();
            $table->text('remarks')->nullable();
            $table->string('evidence_path')->nullable();
            $table->timestamp('decided_at')->nullable();
            $table->timestamps();
            $table->index(['work_order_id', 'cycle', 'sequence'], 'woa_order_cycle_seq_idx');
        });

        Schema::create('work_order_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('work_order_id')->constrained('work_orders', 'id', 'wof_order_fk')->cascadeOnDelete();
            $table->foreignId('approval_id')->nullable()->constrained('work_order_approvals', 'id', 'wof_approval_fk')->nullOnDelete();
            $table->string('uploaded_by', 20);
            $table->string('kind', 40);
            $table->string('path');
            $table->string('original_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_order_files');
        Schema::dropIfExists('work_order_approvals');
        Schema::dropIfExists('work_orders');
    }
};
