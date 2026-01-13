<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     * 
     * How to run:
     * php artisan db:seed
     */
    public function run(): void
    {
        // // Disable foreign key constraints
        // Schema::disableForeignKeyConstraints();

        // Call your seeders here
        $this->call([
            StudentSeeder::class,
            ParentSeeder::class,
            TeacherSeeder::class,
            SubjectSeeder::class,
            ClassSeeder::class,
            AcademicDetailSeeder::class,
            ParentChildSeeder::class,
            ClassDetailSeeder::class,
            ClassStudentSeeder::class,
            ClassScheduleSeeder::class,
            AssignmentSeeder::class,
            AttendanceSeeder::class,
            StudentGradeSeeder::class,
        ]);

        // // Re-enable foreign key constraints
        // Schema::enableForeignKeyConstraints();
    }
}
