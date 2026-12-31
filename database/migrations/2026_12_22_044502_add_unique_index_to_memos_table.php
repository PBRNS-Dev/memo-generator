<?php

use Illuminate\Database\Migrations\Migration;

/**
 * Intentionally empty. The department, target and body columns are added by
 * later migrations. The file stays because existing databases and
 * mysql-schema.sql already record it as run.
 */
return new class extends Migration
{
    public function up(): void
    {
        //
    }

    public function down(): void
    {
        //
    }
};
