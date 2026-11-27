<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkOrderFile extends Model
{
    protected $fillable = ['work_order_id', 'approval_id', 'uploaded_by', 'kind', 'path', 'original_name'];
    public function workOrder() { return $this->belongsTo(WorkOrder::class); }
}
