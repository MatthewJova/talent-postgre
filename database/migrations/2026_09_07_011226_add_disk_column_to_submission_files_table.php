<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('submission_files', function (Blueprint $table) {
            $table->string('disk')->default('local')->after('file_path');
        });

        Schema::table('messages', function (Blueprint $table) {
            $table->string('disk')->default('local')->after('attachment_path');
        });
    }

    public function down(): void
    {
        Schema::table('submission_files', function (Blueprint $table) {
            $table->dropColumn('disk');
        });

        Schema::table('messages', function (Blueprint $table) {
            $table->dropColumn('disk');
        });
    }
};
