<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkOrder extends Model
{
    protected $attributes = ['cycle' => 1];

    protected $fillable = [
        'requester_id', 'requester_department', 'operating_unit', 'service_department', 'service_type',
        'work_type', 'admin_category', 'nature', 'description', 'justification', 'status', 'current_step',
        'repairability', 'execution_mode', 'assessment_remarks',
        'provisional_amount', 'confirmed_estimate_amount', 'tentative_target_date', 'actual_amount', 'target_completion_date', 'vendor_name',
        'commercial_remarks', 'execution_remarks', 'completed_on', 'acknowledgement_due_at', 'acknowledged_at',
        'acknowledgement_remarks', 'closed_at', 'cycle',
    ];

    protected $casts = [
        'provisional_amount' => 'decimal:2', 'confirmed_estimate_amount' => 'decimal:2', 'actual_amount' => 'decimal:2',
        'tentative_target_date' => 'date', 'target_completion_date' => 'date', 'completed_on' => 'date',
        'acknowledgement_due_at' => 'datetime', 'acknowledged_at' => 'datetime', 'closed_at' => 'datetime',
        'cycle' => 'integer',
    ];

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending_hod_review', 'awaiting_service_assessment' => 'Awaiting serviceability assessment',
            'pending_commercial_quote' => 'Awaiting Commercial estimate',
            'pending_commercial_final' => 'Awaiting Commercial processing',
            'awaiting_acknowledgement' => 'Awaiting requester acknowledgement',
            'not_repairable_closed' => 'Closed: not repairable / service unavailable',
            default => str_replace('_', ' ', ucfirst((string) $this->status)),
        };
    }

    public function approvals() { return $this->hasMany(WorkOrderApproval::class)->orderBy('cycle')->orderBy('sequence'); }
    public function files() { return $this->hasMany(WorkOrderFile::class); }
    public function requester() { return $this->belongsTo(User::class, 'requester_id', 'emp_code'); }
    public function serviceDepartment() { return $this->belongsTo(Department::class, 'service_department', 'dept_code'); }
    public function currentApproval() { return $this->hasOne(WorkOrderApproval::class)->where('cycle', $this->cycle)->where('status', 'pending')->orderBy('sequence'); }
}
