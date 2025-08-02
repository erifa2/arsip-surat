<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['name' => 'Surat Resmi', 'description' => 'Surat resmi dari instansi', 'color' => '#007bff'],
            ['name' => 'Surat Undangan', 'description' => 'Surat undangan kegiatan', 'color' => '#28a745'],
            ['name' => 'Surat Permohonan', 'description' => 'Surat permohonan berbagai hal', 'color' => '#ffc107'],
            ['name' => 'Surat Pemberitahuan', 'description' => 'Surat pemberitahuan informasi', 'color' => '#17a2b8'],
            ['name' => 'Surat Kerjasama', 'description' => 'Surat kerjasama dengan pihak lain', 'color' => '#6f42c1'],
            ['name' => 'Surat Pengaduan', 'description' => 'Surat pengaduan dan keluhan', 'color' => '#dc3545'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}