<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('booking_items', 'received_by_id')) {
            Schema::table('booking_items', function (Blueprint $table) {
                // Place before received_by_name if present
                $table->foreignId('received_by_id')
                    ->nullable()
                    ->after('job_order_no')
                    ->constrained('users')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('booking_items', 'received_by_id')) {
            Schema::table('booking_items', function (Blueprint $table) {
                // Drop FK if it exists, then column
                try {
                    $table->dropConstrainedForeignId('received_by_id');
                } catch (\Throwable $e) {
                    // Fallback for environments where helper isn't available
                    try { $table->dropForeign(['received_by_id']); } catch (\Throwable $e2) {}
                    $table->dropColumn('received_by_id');
                    return;
                }
                // Ensure column is dropped if dropConstrainedForeignId didn't already drop it
                if (Schema::hasColumn('booking_items', 'received_by_id')) {
                    $table->dropColumn('received_by_id');
                }
            });
        }
    }
};
