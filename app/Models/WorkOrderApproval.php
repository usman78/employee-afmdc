<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkOrderApproval extends Model
{
    /**
     * Yajra's Oracle processor reads this property as the database sequence name.
     * Keep it null so the business `sequence` column remains a regular attribute
     * and Oracle's table trigger supplies the approval row ID.
     */
    public $sequence = null;

    protected $fillable = ['work_order_id', 'cycle', 'sequence', 'role', 'approval_type', 'status', 'approver_id', 'decided_by', 'remarks', 'evidence_path', 'decided_at'];
    protected $casts = ['decided_at' => 'datetime'];
    public function workOrder() { return $this->belongsTo(WorkOrder::class); }
}
