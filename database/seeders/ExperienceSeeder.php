<?php

namespace Database\Seeders;

use App\Models\Experience;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExperienceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::transaction(function (): void {
            Experience::whereIn('title', ['Pengembangan Web', 'Desain Grafis', 'Proyek Animasi', 'Proyek Video Editing', 'Proyek TekWeb'])->delete();

            $experiences = [
                ['Head of RnD — Mobile Development | Google Developer Groups on Campus PENS, Surabaya', 'Nov 2026 – Sekarang', [
                    'Memimpin riset dan pengembangan divisi mobile sebagai bagian dari Core Team Organizers 2026, dengan fokus pada Flutter dan Material You.',
                ]],
                ['Software Engineer | EigenCourse, Surabaya, Indonesia', 'Sekarang', [
                    'Membangun fitur inti platform pembelajaran dan mentoring multi-tenant: pengelolaan kursus, pemesanan mentor, pesan, autentikasi, RBAC, dan pemrosesan pembayaran Midtrans.',
                    'Merancang modular monolith yang terinspirasi DDD menggunakan Laravel 13, Vue 3, dan React; menerapkan lingkungan mentor yang terisolasi antar-tenant dengan perutean TLS per mentor menggunakan Caddy.',
                    'Mengemas materi kursus dalam image Docker yang tidak berubah; membangun pipeline CI/CD dengan pengujian otomatis dan deployment berbasis container di Azure menggunakan PostgreSQL.',
                    'Mengembangkan mesin markup penulisan bersama untuk penyajian konten yang konsisten, mengoptimalkan kinerja, dan menerapkan praktik keamanan produksi.',
                ]],
                ['Backend Developer Intern | FlyRank AI, Surabaya, Indonesia', 'Sekarang', [
                    'Mengembangkan dan mengintegrasikan RESTful API serta layanan eksternal; membangun antarmuka React yang menggunakan API backend dengan pengambilan data asinkron dan penanganan kesalahan.',
                    'Menguji dan memperbaiki endpoint API untuk memastikan pertukaran data yang andal antara frontend dan backend.',
                ]],
                ['Coordinator of Hipster & UI/UX Mentor | Software Development Community, PENS, Surabaya', 'Sekarang', [
                    'Mengoordinasikan divisi Hipster di Software Development Community; menyusun kurikulum UI/UX yang mencakup riset, wireframing, prototyping, dan pengujian kegunaan, serta membimbing anggota melalui praktik langsung.',
                ]],
                ['Creative & Design Staff | Google Developer Groups on Campus PENS, Surabaya', 'Nov 2025 – Nov 2026', [
                    'Mengembangkan konten visual dan materi promosi, serta mendukung publikasi dan dokumentasi acara teknologi, lokakarya, dan kegiatan komunitas.',
                ]],
                ['Project-Based Virtual Intern, Mobile Apps Developer | Bank Mandiri x Rakamin Academy', 'Des 2025 – Mar 2026', [
                    'Membangun aplikasi mobile dengan Material Design 3, mengintegrasikan REST API, menguji endpoint menggunakan Postman, dan menulis pengujian unit dalam alur kerja CI/CD menggunakan Git.',
                ]],
                ['Front End Developer | Tabligh Muhammadiyah, Yogyakarta, Indonesia', 'Mei 2025 – Jul 2025', [
                    'Membangun aplikasi Next.js modular dengan komponen antarmuka yang dapat digunakan kembali, mengintegrasikan REST dan GraphQL API, serta berkolaborasi melalui percabangan Git, pull request, dan peninjauan kode.',
                ]],
                ['UI/UX Mentor | Information Systems Student Association (HIMASI), Universitas Ahmad Dahlan', 'Okt 2024 – Des 2024', [
                    'Membimbing mahasiswa dalam dasar-dasar UI/UX, termasuk desain berpusat pada pengguna, wireframing, dan prototyping; meninjau proyek serta mengadakan lokakarya untuk meningkatkan kegunaan, alur interaksi, dan hierarki visual.',
                ]],
            ];

            foreach ($experiences as [$title, $year, $bullets]) {
                Experience::updateOrCreate(['title' => $title], ['year' => $year, 'description' => implode("\n", $bullets)]);
            }
        });
    }
}
