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
        // Schema::create('parents', function (Blueprint $table) {
        //     $table->id();
        //     $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        //     $table->string('full_name');
        //     $table->string('phone_number');
        //     $table->timestamps();
        // });

        // // 2. Untuk menghitung GPA
        // Schema::create('student_grades', function (Blueprint $table) {
        //     $table->id();
        //     $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
        //     $table->decimal('grade', 5, 2);
        //     $table->timestamps();
        // });

        // // 3. Untuk menghitung % Kehadiran
        // Schema::create('attendance', function (Blueprint $table) {
        //     $table->id();
        //     $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
        //     $table->date('date');
        //     $table->enum('status', ['present', 'excused', 'sick', 'absent']);
        //     $table->timestamps();
        // });

        // // 4. Tabel Pivot (HANYA SATU SAJA)
        // Schema::create('parent_children', function (Blueprint $table) {
        //     $table->id();
        //     $table->foreignId('parent_id')->constrained('parents')->onDelete('cascade');
        //     $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
        //     $table->timestamps();
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parents');
    }
};
