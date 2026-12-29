<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('memos', function (Blueprint $table) {
            $table->dropUnique('memos_running_number_unique');
            $table->unique(['year', 'department', 'running_number'], 'memos_year_dept_running_unique');
        });
    }

    public function down(): void
    {
        Schema::table('memos', function (Blueprint $table) {
            $table->dropUnique('memos_year_dept_running_unique');
            $table->unique('running_number', 'memos_running_number_unique');
        });
    }
};