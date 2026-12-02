<?php

namespace Database\Seeders;

use App\Models\ContactMessage;
use Illuminate\Database\Seeder;

class ContactMessageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $messages = [
            [
                'name' => 'Budi Santoso (Contoh)',
                'email' => 'budi@example.com',
                'subject' => 'Diskusi proyek backend Laravel',
                'message' => 'Halo Wildan, saya tertarik berdiskusi tentang pengembangan REST API untuk platform pembelajaran. Apakah tersedia waktu untuk membahas kebutuhan proyek?',
            ],
            [
                'name' => 'Siti Rahma (Contoh)',
                'email' => 'siti@example.com',
                'subject' => 'Kolaborasi aplikasi Flutter',
                'message' => 'Halo, kami sedang merancang aplikasi mobile dengan Flutter dan membutuhkan bantuan integrasi API. Boleh berbagi informasi tentang proses kerja dan ketersediaan waktu?',
            ],
            [
                'name' => 'Dimas Pratama (Contoh)',
                'email' => 'dimas@example.com',
                'subject' => 'Undangan berbagi materi UI/UX',
                'message' => 'Halo Wildan, komunitas kami ingin mengundang Anda untuk berbagi pengalaman tentang riset pengguna dan prototyping. Apakah berkenan berdiskusi lebih lanjut?',
            ],
        ];

        foreach ($messages as $message) {
            ContactMessage::firstOrCreate(
                ['email' => $message['email'], 'subject' => $message['subject']],
                ['name' => $message['name'], 'message' => $message['message']],
            );
        }
    }
}
