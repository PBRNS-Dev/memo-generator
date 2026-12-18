<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('memos', function (Blueprint $table) {
            $table->string('status', 20)->default('pending')->after('title'); //pending | approve |rejected
            $table->foreignId('approved_by')->nullable()->after('status')->constrained('user')->nullOnDelete();
            $table->timestamp('approved_at')->nullable()->after('approved_by');
            $table->text('rejection_reason')->nullable()->after('approved_at');

            $table->index('year', 'running_number');
            $table->index('department', 'status');
        });
    }

    public function down(): void
    {
        Schema::table('memos', function (Blueprint $table) {
            $table->dropForeign(['approved_by']);
            $table->dropIndex(['year', 'running_number']);
            $table->dropIndex(['department', 'status']);
            $table->dropColumn(['status', 'approved_by', 'approved_at', 'rejection_reason']);
        });
    }
};
