<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Add finance acknowledgment fields to the library database table.
     * Run this migration using the Oracle connection that owns MIS.LIB_BOOK_RETURN.
     */
    public function up(): void
    {
        DB::statement('ALTER TABLE MIS.LIB_BOOK_RETURN ADD (ACKNOWLEDGED_BY VARCHAR2(20 CHAR), ACKNOWLEDGED_AT TIMESTAMP NULL)');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE MIS.LIB_BOOK_RETURN DROP (ACKNOWLEDGED_BY, ACKNOWLEDGED_AT)');
    }
};
