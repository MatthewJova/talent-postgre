<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('task_assignments', function (Blueprint $table) {
            $table->index(['student_id', 'status'], 'task_assignments_student_status_idx');
        });

        Schema::table('student_exp_transactions', function (Blueprint $table) {
            $table->index('student_id', 'student_exp_transactions_student_id_idx');
        });
    }

    public function down(): void
    {
        Schema::table('task_assignments', function (Blueprint $table) {
            $table->dropIndex('task_assignments_student_status_idx');
        });

        Schema::table('student_exp_transactions', function (Blueprint $table) {
            $table->dropIndex('student_exp_transactions_student_id_idx');
        });
    }
};
