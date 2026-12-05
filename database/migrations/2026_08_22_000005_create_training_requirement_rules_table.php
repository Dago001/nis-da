<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('training_requirement_rules', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('title', 255);
            $table->foreignId('rank_id')->nullable()->constrained('ranks')->nullOnDelete();
            $table->foreignId('department_id')->nullable()->constrained('organizational_units')->nullOnDelete();
            $table->foreignId('formation_id')->nullable()->constrained('organizational_units')->nullOnDelete();
            $table->foreignId('command_id')->nullable()->constrained('organizational_units')->nullOnDelete();
            $table->foreignId('course_id')->constrained('courses')->onDelete('cascade');
            $table->string('requirement_type', 32)->default('mandatory'); // mandatory, optional, recommended
            $table->integer('due_days_after_assignment')->default(30);
            $table->integer('validity_months')->default(12);
            $table->string('status', 32)->default('active')->index();
            $table->foreignId('created_by_user_id')->constrained('users')->onDelete('restrict');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('training_requirement_rules');
    }
};
