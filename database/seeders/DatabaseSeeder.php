<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\Guardian;
use App\Models\Classroom;
use App\Models\Teacher;
use App\Models\MenuSubject;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // Student::factory(15)->create();
        Guardian::factory(15)->create();
        Classroom::factory(4) // buat 4 classroom
        ->hasStudents(5) //setiap classroom punya 5 student
        ->create(); 

        MenuSubject::factory(5) //buat 5 subject
        ->hasTeachers(1) //setiap subject punya 3 teacher
        ->create();


        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
