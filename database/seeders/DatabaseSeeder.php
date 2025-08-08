<?php

namespace Database\Seeders;

use App\Models\Location;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Admin',
            'email' => 'user@admin.com',
            'password' => Hash::make('password'),
            'role' => 'Admin',
        ]);

        User::factory()->create([
            'name' => 'AdminFlutter',
            'email' => 'usertest@admin.com',
            'password' => Hash::make('password'),
            'role' => 'Admin',
        ]);

        User::factory()->create([
            'name' => 'Student',
            'email' => 'user@student.com',
            'password' => Hash::make('password'),
            'role' => 'Student',
        ]);

        User::factory()->create([
            'name' => 'StudentFlutter',
            'email' => 'userflutter@student.com',
            'password' => Hash::make('password'),
            'role' => 'Student',
        ]);

        User::factory()->create([
            'name' => 'Lecture',
            'email' => 'user@lecture.com',
            'password' => Hash::make('password'),
            'role' => 'Lecture',
        ]);

        User::factory()->create([
            'name' => 'LectureFlutter',
            'email' => 'userflutter@lecture.com',
            'password' => Hash::make('password'),
            'role' => 'Lecture',
        ]);

        Location::factory()->create([
            'name_location' => 'Gedung TI - Lab.Pemrograman',
            'category' => 'Laboratorium',
            'description' => 'Fasilitas Laboratorium Gedung TI',
        ]);

        Location::factory()->create([
            'name_location' => 'Gedung TI - Parkiran',
            'category' => 'Parkiran',
            'description' => 'Fasilitas Parkiran Gedung TI',
        ]);
    }
}
