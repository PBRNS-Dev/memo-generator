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
            if (! Schema::hasColumn('memos', 'target')) {
                $table->string('target')->nullable()->after('department');
            }

            if (! Schema::hasColumn('memos', 'body')) {
                $table->longText('body')->nullable()->after('title');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('memos', function (Blueprint $table) {
            $table->dropColumn(['target', 'body']);
        });
    }
};
