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
        // Table parent
Schema::create('parents', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained('users');
    $table->string('full_name');
    $table->string('phone_number');
    $table->timestamps();
});

// Tabel Pivot (Penghubung Student & Parent)
Schema::create('parent_children', function (Blueprint $table) {
    $table->id();
    $table->foreignId('parent_id')->constrained('parents');
    $table->foreignId('student_id')->constrained('students');
});
// Untuk menghitung GPA
Schema::create('student_grades', function (Blueprint $table) {
    $table->id();
    $table->foreignId('student_id')->constrained('students');
    $table->decimal('grade', 5, 2); // Contoh: 85.50
    $table->timestamps();
});

// Untuk menghitung % Kehadiran
Schema::create('attendance', function (Blueprint $table) {
    $table->id();
    $table->foreignId('student_id')->constrained('students');
    $table->date('date');
    $table->enum('status', ['present', 'excused', 'sick', 'absent']);
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parents');
    }
};
