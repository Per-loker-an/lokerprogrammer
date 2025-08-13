<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('job_postings', function (Blueprint $table) {
            $table->boolean('is_flagged')->default(false)->after('status');
            $table->text('admin_notes')->nullable()->after('is_flagged');
            $table->timestamp('flagged_at')->nullable()->after('admin_notes');
            $table->unsignedBigInteger('flagged_by')->nullable()->after('flagged_at');

            $table->foreign('flagged_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('job_postings', function (Blueprint $table) {
            $table->dropForeign(['flagged_by']);
            $table->dropColumn(['is_flagged', 'admin_notes', 'flagged_at', 'flagged_by']);
        });
    }
};
