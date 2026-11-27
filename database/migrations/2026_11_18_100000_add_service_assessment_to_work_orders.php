<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('work_orders', function (Blueprint $table) {
            if (! Schema::hasColumn('work_orders', 'repairability')) {
                $table->string('repairability', 20)->nullable();
            }
            if (! Schema::hasColumn('work_orders', 'execution_mode')) {
                $table->string('execution_mode', 20)->nullable();
            }
            if (! Schema::hasColumn('work_orders', 'assessment_remarks')) {
                $table->text('assessment_remarks')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('work_orders', function (Blueprint $table) {
            foreach (['repairability', 'execution_mode', 'assessment_remarks'] as $column) {
                if (Schema::hasColumn('work_orders', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
