<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Mandatory Institutional Course Assignments
        Schema::create('course_assignments', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique()->index();
            $table->foreignId('officer_id')->constrained('officers')->onDelete('cascade');
            $table->foreignId('course_id')->constrained('courses')->onDelete('cascade');
            $table->foreignId('training_requirement_rule_id')->nullable()->constrained('training_requirement_rules')->nullOnDelete();
            $table->string('assignment_source', 32); // rank_rule, department_rule, manual_admin, promotion_trigger
            $table->string('requirement_type', 32)->default('mandatory'); // mandatory, optional, recommended
            $table->timestamp('assigned_at')->useCurrent();
            $table->date('due_date')->nullable()->index();
            $table->string('status', 32)->default('not_started')->index(); // not_started, in_progress, completed, overdue, exempted
            $table->timestamp('completed_at')->nullable();
            $table->decimal('score', 5, 2)->nullable();
            $table->timestamps();

            $table->unique(['officer_id', 'course_id']);
        });

        // Learner-Initiated Voluntary Enrollments
        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique()->index();
            $table->foreignId('officer_id')->constrained('officers')->onDelete('cascade');
            $table->foreignId('course_id')->constrained('courses')->onDelete('cascade');
            $table->timestamp('enrolled_at')->useCurrent();
            $table->string('status', 32)->default('active'); // active, completed, dropped
            $table->decimal('progress_percentage', 5, 2)->default(0.00);
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->unique(['officer_id', 'course_id']);
        });

        // Lesson Level Completion Tracker
        Schema::create('lesson_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('officer_id')->constrained('officers')->onDelete('cascade');
            $table->foreignId('lesson_id')->constrained('lessons')->onDelete('cascade');
            $table->boolean('is_completed')->default(false);
            $table->integer('video_watch_seconds')->default(0);
            $table->integer('last_position_seconds')->default(0);
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->unique(['officer_id', 'lesson_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lesson_progress');
        Schema::dropIfExists('enrollments');
        Schema::dropIfExists('course_assignments');
    }
};
