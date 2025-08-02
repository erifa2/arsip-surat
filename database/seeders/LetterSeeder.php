<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Letter;
use App\Models\Category;
use App\Models\User;
use Carbon\Carbon;

class LetterSeeder extends Seeder
{
    public function run()
    {
        $categories = Category::all();
        $users = User::all();

        $letters = [
            [
                'letter_number' => '001/SM/2024',
                'type' => 'incoming',
                'subject' => 'Undangan Rapat Koordinasi Bulanan',
                'sender' => 'Dinas Pendidikan Kota',
                'recipient' => null,
                'letter_date' => Carbon::now()->subDays(5),
                'received_date' => Carbon::now()->subDays(4),
                'priority' => 'high',
                'status' => 'received',
                'content' => 'Dengan hormat, kami mengundang Bapak/Ibu untuk menghadiri rapat koordinasi bulanan yang akan dilaksanakan pada tanggal 15 Januari 2024.',
                'notes' => 'Sudah dikonfirmasi kehadiran'
            ],
            [
                'letter_number' => '002/SK/2024',
                'type' => 'outgoing',
                'subject' => 'Permohonan Izin Kegiatan Ekstrakurikuler',
                'sender' => null,
                'recipient' => 'Kepala Dinas Pendidikan',
                'letter_date' => Carbon::now()->subDays(3),
                'received_date' => null,
                'priority' => 'normal',
                'status' => 'sent',
                'content' => 'Dengan hormat, kami bermaksud mengajukan permohonan izin untuk pelaksanaan kegiatan ekstrakurikuler.',
                'notes' => 'Menunggu persetujuan'
            ],
            [
                'letter_number' => '003/SM/2024',
                'type' => 'incoming',
                'subject' => 'Pemberitahuan Perubahan Jadwal Ujian',
                'sender' => 'Dinas Pendidikan Provinsi',
                'recipient' => null,
                'letter_date' => Carbon::now()->subDays(2),
                'received_date' => Carbon::now()->subDays(1),
                'priority' => 'urgent',
                'status' => 'received',
                'content' => 'Diberitahukan bahwa jadwal ujian nasional mengalami perubahan sesuai dengan ketentuan yang berlaku.',
                'notes' => 'Segera sosialisasikan ke guru dan siswa'
            ],
            [
                'letter_number' => '004/SK/2024',
                'type' => 'outgoing',
                'subject' => 'Laporan Kegiatan Semester Ganjil',
                'sender' => null,
                'recipient' => 'Kepala Dinas Pendidikan',
                'letter_date' => Carbon::now()->subDay(),
                'received_date' => null,
                'priority' => 'normal',
                'status' => 'draft',
                'content' => 'Dengan hormat, kami menyampaikan laporan kegiatan semester ganjil tahun pelajaran 2023/2024.',
                'notes' => 'Masih dalam tahap review'
            ],
            [
                'letter_number' => '005/SM/2024',
                'type' => 'incoming',
                'subject' => 'Undangan Workshop Kurikulum Merdeka',
                'sender' => 'LPMP Jawa Tengah',
                'recipient' => null,
                'letter_date' => Carbon::now(),
                'received_date' => Carbon::now(),
                'priority' => 'high',
                'status' => 'received',
                'content' => 'Kami mengundang Bapak/Ibu untuk mengikuti workshop implementasi Kurikulum Merdeka.',
                'notes' => 'Delegasikan ke guru senior'
            ]
        ];

        foreach ($letters as $index => $letterData) {
            $letterData['category_id'] = $categories->random()->id;
            $letterData['created_by'] = $users->random()->id;
            
            Letter::create($letterData);
        }

        // Generate more sample data
        for ($i = 6; $i <= 50; $i++) {
            $type = fake()->randomElement(['incoming', 'outgoing']);
            
            Letter::create([
                'letter_number' => sprintf('%03d/%s/2024', $i, $type == 'incoming' ? 'SM' : 'SK'),
                'type' => $type,
                'subject' => fake()->sentence(),
                'sender' => $type == 'incoming' ? fake()->company() : null,
                'recipient' => $type == 'outgoing' ? fake()->company() : null,
                'letter_date' => fake()->dateTimeBetween('-3 months', 'now'),
                'received_date' => $type == 'incoming' ? fake()->dateTimeBetween('-3 months', 'now') : null,
                'category_id' => $categories->random()->id,
                'priority' => fake()->randomElement(['low', 'normal', 'high', 'urgent']),
                'status' => fake()->randomElement(['draft', 'sent', 'received', 'archived']),
                'content' => fake()->paragraphs(3, true),
                'notes' => fake()->optional()->sentence(),
                'created_by' => $users->random()->id,
            ]);
        }
    }
}