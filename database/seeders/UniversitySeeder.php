<?php

namespace Database\Seeders;

use App\Models\University;
use App\Models\Program;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class UniversitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $path = resource_path('views/livewire/data/universities');
        
        if (!File::exists($path)) {
            $this->command->warn('No university data folder found.');
            return;
        }

        $files = File::files($path);

        foreach ($files as $file) {
            if ($file->getExtension() !== 'php') {
                continue;
            }

            $data = require $file->getPathname();
            $slug = $data['slug'] ?? Str::slug($data['name']);
            
            $university = University::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $data['name'],
                    'location' => $data['location'] ?? null,
                    'logo' => $data['logo'] ?? null,
                    'image' => $data['image'] ?? null,
                    'description' => $data['description'] ?? null,
                    'discount_headers' => $data['discount_headers'] ?? null,
                    'discount_note' => $data['discount_note'] ?? null,
                ]
            );

            if (isset($data['programs']) && is_array($data['programs'])) {
                foreach ($data['programs'] as $degree => $programsList) {
                    // $degree is like 'Lisans', 'Ön Lisans'
                    foreach ($programsList as $prog) {
                        Program::updateOrCreate(
                            [
                                'university_id' => $university->id,
                                'degree' => $degree,
                                'name' => $prog['name'],
                            ],
                            [
                                'faculty' => $prog['faculty'] ?? null,
                                'name_en' => $prog['name_en'] ?? null,
                                'lang' => $prog['lang'] ?? null,
                                'fee' => $prog['fee'] ?? null,
                                'd10' => $prog['d10'] ?? null,
                                'd15' => $prog['d15'] ?? null,
                            ]
                        );
                    }
                }
            }
        }
    }
}
