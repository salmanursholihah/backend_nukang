<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */

    public function up(): void
    {
        DB::statement("ALTER TABLE survey_requests MODIFY status ENUM(
            'requested',
            'accepted',
            'rejected',
            'on_survey',
            'survey_priced',
            'approved',
            'cancelled',
            'pending',
            'confirmed',
            'schedule',
            'done',
            'estimation_rejected'
        ) DEFAULT 'requested'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE survey_requests MODIFY status ENUM(
            'requested',
            'accepted',
            'rejected',
            'on_survey',
            'survey_priced',
            'approved',
            'cancelled',
            'pending',
            'confirmed',
            'schedule',
            'done'
        ) DEFAULT 'requested'");
    }
};