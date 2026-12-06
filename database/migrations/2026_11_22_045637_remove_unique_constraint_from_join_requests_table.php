<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // First create a separate index for the project foreign key.
        Schema::table('join_requests', function (Blueprint $table) {
            $table->index('project_id', 'join_requests_project_id_index');
        });

        // Now safely remove the composite unique constraint.
        Schema::table('join_requests', function (Blueprint $table) {
            $table->dropUnique('join_requests_project_id_student_id_unique');
        });
    }

    public function down(): void
    {
        Schema::table('join_requests', function (Blueprint $table) {
            $table->unique(['project_id', 'student_id']);
        });

        Schema::table('join_requests', function (Blueprint $table) {
            $table->dropIndex('join_requests_project_id_index');
        });
    }
};
