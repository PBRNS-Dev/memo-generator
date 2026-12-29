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
        Schema::table('memos', function (Blueprint $table) {
            if (!schema::hasColumn('memos', 'approved_by')) {
                $table->foreignId('approved_by')->nullable()->constrained('users')->nullonDelete();
            }

            if(!schema::hasColumn('memos', 'approved_at')) {
                $table->timestamp('approved_at')->nullable();
            }

            if(!schema::hasColumn('memos', 'rejection_reason')) {
                $table->text('rejection_reason')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('memos', function (Blueprint $table) {
            //
        });
    }
};
