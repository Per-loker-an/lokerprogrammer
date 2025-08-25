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
        Schema::table('job_postings', function (Blueprint $table) {
            // Only add if column doesn't exist
            if (!Schema::hasColumn('job_postings', 'category_id')) {
                $table->unsignedBigInteger('category_id')->nullable();
                $table->foreign('category_id')->references('id')->on('categories')->onDelete('set null');
            }

            // Add index for better performance
            if (!Schema::hasColumn('job_postings', 'is_flagged')) {
                $table->boolean('is_flagged')->default(false)->after('status');
                $table->index('is_flagged');
            }

            // Add admin notes column if not exists
            if (!Schema::hasColumn('job_postings', 'admin_notes')) {
                $table->text('admin_notes')->nullable()->after('is_flagged');
            }

            // Add indexes for better performance
            $table->index('status');
            $table->index(['status', 'is_flagged']);
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('job_postings', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropIndex(['job_postings_category_id_index']);
            $table->dropColumn(['category_id', 'is_flagged', 'admin_notes']);

            // Drop other indexes
            $table->dropIndex(['job_postings_status_index']);
            $table->dropIndex(['job_postings_status_is_flagged_index']);
            $table->dropIndex(['job_postings_created_at_index']);
            $table->dropIndex(['job_postings_is_flagged_index']);
        });
    }
};
