<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
public function run(): void
{
    // Seed Skills
    $skills = [
        ['name'=>'HTML & CSS','level'=>'Cukup baik','description'=>'Cukup memahami styling website dengan desain sederhana.'],
        ['name'=>'JavaScript','level'=>'Lumayan mengerti','description'=>'Memahami dasar JavaScript untuk fitur yang tidak terlalu kompleks.'],
        ['name'=>'PHP','level'=>'Lumayan mengerti','description'=>'Cukup memahami penggunaan PHP dalam pengembangan website.'],
        ['name'=>'Migration & Seed','level'=>'Lumayan mengerti','description'=>'Memahami fungsi dasar migration dan seeder pada database.'],
        ['name'=>'Laravel','level'=>'Cukup baik','description'=>'Cukup memahami struktur dan alur kerja Laravel.'],
        ['name'=>'GitHub','level'=>'Dasar','description'=>'Masih dalam proses mempelajari penggunaan GitHub.'],
        ['name'=>'Auth & Middleware','level'=>'Dasar','description'=>'Masih dalam proses mempelajari implementasi authentication dan middleware.'],
        ['name'=>'CRUD','level'=>'Lumayan mengerti','description'=>'Cukup memahami konsep dasar CRUD (Create, Read, Update, Delete).'],
        ['name'=>'Hosting','level'=>'Dasar','description'=>'Masih dalam proses memahami dasar hosting website dan cara deployment agar website dapat diakses secara online.'],
    ];

    foreach ($skills as $skill) {
        Skill::create($skill);
    }

    // Seed Projects
    $projects = [
        [
            'title' => 'Website Pergudangan (PETAYU)',
            'description' => 'Membantu tim dalam styling beberapa bagian website. klik untuk lihat. PETAYU.pdf',
            'technology' => 'Laravel, Vue.js, Tailwind',
            'demo_link' => '#',
            'image' => 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&q=80&w=600&h=400',
            'is_published' => true,
        ],
         [
            'title' => 'Mini game',
            'description' => 'membuat game sederhana berbasis Python.',
            'technology' => 'Python, Pygame',
            'demo_link' => '#',
            'image' => 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&q=80&w=600&h=400',
            'is_published' => true,
        ],
    ];

    foreach ($projects as $project) {
        Project::create($project);
    }
}
}
