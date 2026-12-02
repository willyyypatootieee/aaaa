<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SkillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::transaction(function (): void {
            Skill::whereIn('name', ['HTML', 'CSS', 'JavaScript', 'Makan', 'Kopi', 'Cibun', 'Tidur', 'Ngoding', 'Hina Wowok'])->delete();

            $skills = [
                'Bahasa Pemrograman' => 'PHP, Python, Go (Golang), Dart, JavaScript, Java, SQL',
                'Backend' => 'Laravel, FastAPI, NestJS, REST API, GraphQL, Domain-Driven Design, RBAC, Autentikasi, Pembayaran Midtrans',
                'Frontend & Mobile' => 'Flutter, Material Design 3 (Material You), React, Vue 3, Next.js, Astro, Figma',
                'Data & Infrastruktur' => 'PostgreSQL, SQLite, Docker, Caddy, Azure, CI/CD, Git, Postman, Swagger',
                'Machine Learning' => 'Python, Pengenalan Wajah, Dasar-Dasar Machine Learning',
            ];

            foreach ($skills as $name => $description) {
                $previousName = match ($name) {
                    'Bahasa Pemrograman' => 'Languages',
                    'Data & Infrastruktur' => 'Data & Infrastructure',
                    default => $name,
                };
                Skill::where('name', $previousName)->update(['name' => $name]);
                Skill::updateOrCreate(['name' => $name], ['description' => $description, 'level' => 'Menengah']);
            }
        });
    }
}
