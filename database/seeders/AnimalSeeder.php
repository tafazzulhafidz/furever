<?php

namespace Database\Seeders;

use App\Models\Animal;
use Illuminate\Database\Seeder;

class AnimalSeeder extends Seeder
{
    public function run(): void
    {
        $animals = [
            [
                'name'        => 'Michael J.',
                'species'     => 'anjing',
                'breed'       => 'German Shepherd',
                'gender'      => 'jantan',
                'age'         => 2,
                'age_unit'    => 'tahun',
                'description' => 'Michael J. adalah anjing German Shepherd yang setia, cerdas, dan terlatih dengan baik. Cocok untuk keluarga yang aktif dan suka beraktivitas di luar ruangan.',
                'traits'      => ['Baik', 'Manja', 'Terlatih'],
                'status'      => 'available',
                'photo'       => 'animals/gooddawg.jpg',
            ],
            [
                'name'        => 'Mr. P',
                'species'     => 'kucing',
                'breed'       => 'Tabby',
                'gender'      => 'jantan',
                'age'         => 3,
                'age_unit'    => 'tahun',
                'description' => 'Mr. P adalah kucing Tabby yang tenang dan manja, sangat cocok untuk kamu yang tinggal di apartemen dan butuh teman bersantai di rumah.',
                'traits'      => ['Tenang', 'Indoor', 'Manja'],
                'status'      => 'available',
                'photo'       => 'animals/penar.jpg',
            ],
            [
                'name'        => 'Poppy',
                'species'     => 'kelinci',
                'breed'       => 'Kelinci Mini',
                'gender'      => 'betina',
                'age'         => 1,
                'age_unit'    => 'tahun',
                'description' => 'Poppy adalah kelinci mini yang jinak dan lucu. Perawatannya mudah, cocok untuk pemula yang baru pertama kali memelihara kelinci.',
                'traits'      => ['Jinak', 'Lucu', 'Low Maintenance'],
                'status'      => 'available',
                'photo'       => 'animals/minirabbit.jpg',
            ],
            [
                'name'        => 'Brownie',
                'species'     => 'anjing',
                'breed'       => 'Poodle',
                'gender'      => 'jantan',
                'age'         => 4,
                'age_unit'    => 'tahun',
                'description' => 'Brownie si Poodle yang ceria dan pintar. Sangat suka bermain dan akan jadi teman bermain yang menyenangkan untuk anak-anak.',
                'traits'      => ['Ceria', 'Pintar', 'Suka Bermain'],
                'status'      => 'available',
                'photo'       => 'animals/poodle.jpg',
            ],
            [
                'name'        => 'Naoya',
                'species'     => 'kucing',
                'breed'       => 'Domestic Shorthair',
                'gender'      => 'jantan',
                'age'         => 2,
                'age_unit'    => 'tahun',
                'description' => 'Naoya adalah kucing Domestic Shorthair yang gesit dan aktif. Sudah terlatih menggunakan litter box dan senang dielus.',
                'traits'      => ['Gesit', 'Aktif', 'Terlatih'],
                'status'      => 'available',
                'photo'       => 'animals/naoya.jpg',
            ],
            [
                'name'        => 'Tweetie',
                'species'     => 'burung',
                'breed'       => 'Lovebird',
                'gender'      => 'jantan',
                'age'         => 1,
                'age_unit'    => 'tahun',
                'description' => 'Tweetie adalah burung Lovebird yang jinak dan pintar. Suaranya merdu dan senang berinteraksi dengan pemiliknya setiap hari.',
                'traits'      => ['Jinak', 'Pintar'],
                'status'      => 'available',
                'photo'       => 'animals/lovebirds.jpg',
            ],
        ];

        foreach ($animals as $animal) {
            Animal::create($animal);
        }
    }
}