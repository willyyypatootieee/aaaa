<?php

return [
    'name' => 'ACHMAD WILDAN ADILA EL HAKIM',
    'role' => 'Software Engineer | Pengembangan Backend & Aplikasi Mobile',
    'location' => 'Surabaya, Jawa Timur, Indonesia',
    'bio' => 'Software Engineer dan mahasiswa Teknologi Rekayasa Multimedia di Politeknik Elektronika Negeri Surabaya (PENS), berfokus pada sistem backend, REST API, basis data, dan arsitektur aplikasi, serta mendalami machine learning dan pengembangan aplikasi mobile. Berpengalaman membangun platform multi-tenant menggunakan Laravel, Docker, dan PostgreSQL, serta memimpin riset dan pengembangan mobile dengan Flutter dan Material Design 3.',
    'photo' => env('PORTFOLIO_PHOTO'),
    'email' => env('PORTFOLIO_EMAIL', 'wldnworks@gmail.com'),
    'phone' => '+62 815 7022 210',
    'linkedin' => 'https://linkedin.com/in/achmadwildanadila',
    'website' => 'https://willyworks.my.id',
    'education_history' => [
        ['degree' => 'D4 Teknologi Rekayasa Multimedia', 'school' => 'Politeknik Elektronika Negeri Surabaya (PENS)', 'period' => '2025 – Sekarang'],
        ['degree' => 'S1 Sistem Informasi', 'school' => 'Universitas Ahmad Dahlan, Yogyakarta', 'period' => 'Jul 2023 – 2025'],
    ],
    'projects' => [
        ['name' => 'ACost — Aplikasi Layanan Servis AC', 'stack' => 'Flutter, Go, REST API', 'period' => 'Mar 2026 – Sekarang', 'description' => 'Mengembangkan aplikasi layanan dengan konsep pemesanan seperti transportasi daring, mencakup penjadwalan, pemesanan, dan pelacakan teknisi secara real-time. Menggunakan backend Go untuk API berkinerja tinggi.'],
        ['name' => 'PENS Face Attendance (Prototipe)', 'stack' => 'Python, FastAPI, Next.js, SQLite, Docker', 'period' => 'Apr 2026 – Jul 2026', 'description' => 'Membangun sistem presensi pengenalan wajah dengan deteksi real-time, pendaftaran biometrik, pemeriksaan kualitas wajah (ketajaman, pencahayaan, dan ukuran), REST API FastAPI, serta dasbor pemantauan admin.'],
        ['name' => 'Laplace — Aplikasi Pendidikan Matematika', 'stack' => 'Flutter, Laravel, PostgreSQL, Astro', 'period' => 'Mar 2026 – Jul 2026', 'description' => 'Membangun platform penjadwalan tutor dengan aplikasi mobile Flutter, backend REST Laravel, basis data PostgreSQL, dan halaman web Astro.'],
        ['name' => 'Beling Games — FIPEX #6', 'stack' => 'Flutter, NestJS, Go, Python', 'period' => 'Feb 2025 – Jul 2025', 'description' => 'Mengembangkan gim multiplatform dengan sistem AI eksperimental dan arsitektur modular yang memisahkan antarmuka, backend NestJS, serta pemrosesan AI Python.'],
    ],
    'achievements' => [
        'Mahasiswa Berprestasi, Sistem Informasi UAD (Nov 2024)',
        'Produk Terbaik — Mobile Technology (FIPEX)',
        'Prototipe Interaksi UI/UX Mobile Terbaik (CreateIn)',
        'Juara 3 Kompetisi UI/UX, INSYFEST 2024',
    ],
    'certifications' => [
        'DataCamp — Data Engineer, AI Engineer for Developers Associate, Machine Learning Engineer, Python Developer Associate, Java Developer',
        'HackerRank Software Engineer',
        'AWS re/Start Graduate',
        'Cisco Introduction to Cybersecurity',
        'Dicoding — Back-End, SOLID, Machine Learning',
    ],
];
