<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Temporarily expand ENUM to include both old and new values to prevent truncation errors
        DB::statement("ALTER TABLE tickets MODIFY COLUMN status ENUM(
            'Submitted',
            'Open',
            'Assigned',
            'In Progress',
            'On Hold',
            'Pending User',
            'Pending User Input',
            'Pending Vendor',
            'Pending Vendor Input',
            'Resolved',
            'Closed',
            'Cancelled'
        ) NOT NULL DEFAULT 'Open'");

        // 2. Update existing records from old status values to new status values
        DB::table('tickets')->where('status', 'Submitted')->update(['status' => 'On Hold']);
        DB::table('tickets')->where('status', 'Pending User')->update(['status' => 'Pending User Input']);
        DB::table('tickets')->where('status', 'Pending Vendor')->update(['status' => 'Pending Vendor Input']);

        // 3. Restrict ENUM to strictly the new canonical status values with default 'Open'
        DB::statement("ALTER TABLE tickets MODIFY COLUMN status ENUM(
            'Open',
            'Assigned',
            'In Progress',
            'On Hold',
            'Pending User Input',
            'Pending Vendor Input',
            'Resolved',
            'Closed',
            'Cancelled'
        ) NOT NULL DEFAULT 'Open'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 1. Temporarily expand ENUM to include both old and new values
        DB::statement("ALTER TABLE tickets MODIFY COLUMN status ENUM(
            'Submitted',
            'Open',
            'Assigned',
            'In Progress',
            'On Hold',
            'Pending User',
            'Pending User Input',
            'Pending Vendor',
            'Pending Vendor Input',
            'Resolved',
            'Closed',
            'Cancelled'
        ) NOT NULL DEFAULT 'Submitted'");

        // 2. Revert records back to old status values
        DB::table('tickets')->where('status', 'On Hold')->update(['status' => 'Submitted']);
        DB::table('tickets')->where('status', 'Pending User Input')->update(['status' => 'Pending User']);
        DB::table('tickets')->where('status', 'Pending Vendor Input')->update(['status' => 'Pending Vendor']);

        // 3. Restrict ENUM back to original status values with default 'Submitted'
        DB::statement("ALTER TABLE tickets MODIFY COLUMN status ENUM(
            'Submitted',
            'Open',
            'Assigned',
            'In Progress',
            'Pending User',
            'Pending Vendor',
            'Resolved',
            'Closed',
            'Cancelled'
        ) NOT NULL DEFAULT 'Submitted'");
    }
};
