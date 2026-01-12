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
        Schema::create('assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_detail_id')->constrained('class_details');
            $table->foreignId('subject_id')->constrained('subject');
            $table->foreignId('assigned_by')->constrained('teacher');
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('type', ['homework', 'project', 'exam', 'quiz']);
            $table->date('assigned_date');
            $table->date('due_date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assignments');
    }
};
