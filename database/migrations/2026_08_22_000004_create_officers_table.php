<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('officers', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique()->index();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('service_number', 32)->unique()->index(); // Strict numeric string e.g. "001234"
            $table->string('first_name', 100);
            $table->string('middle_name', 100)->nullable();
            $table->string('surname', 100);
            $table->foreignId('rank_id')->constrained('ranks')->onDelete('restrict');
            $table->foreignId('zone_id')->nullable()->constrained('organizational_units')->nullOnDelete();
            $table->foreignId('command_id')->nullable()->constrained('organizational_units')->nullOnDelete();
            $table->foreignId('formation_id')->nullable()->constrained('organizational_units')->nullOnDelete();
            $table->foreignId('department_id')->nullable()->constrained('organizational_units')->nullOnDelete();
            $table->foreignId('unit_id')->nullable()->constrained('organizational_units')->nullOnDelete();
            $table->string('photograph_path')->nullable();
            $table->string('onboarding_source', 32)->default('manual_admin'); // manual_admin, nis_api_integration
            $table->string('compliance_status', 32)->default('compliant')->index(); // compliant, partially_compliant, non_compliant, overdue
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('officer_rank_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('officer_id')->constrained('officers')->onDelete('cascade');
            $table->foreignId('rank_id')->constrained('ranks')->onDelete('restrict');
            $table->date('promoted_at');
            $table->foreignId('authorized_by_user_id')->constrained('users')->onDelete('restrict');
            $table->text('remarks')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('officer_rank_history');
        Schema::dropIfExists('officers');
    }
};
