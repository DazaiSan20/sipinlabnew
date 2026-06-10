<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ====================================================================
        // DOSEN
        // ====================================================================
        $dosens = [
            [
                'name'     => 'Dwi Cahyono, S.T., M.T.',
                'email'    => 'dwicahyono@polije.ac.id',
                'nip'      => '197805152005011002',
                'phone'    => '081234500002',
                'role'     => 'dosen',
                'is_kalab' => false,
                'lab_name' => null,
                'prodi'    => 'Teknik Informatika',
            ],
            [
                'name'     => 'Elly Antika, S.Kom., M.Kom.',
                'email'    => 'ellyantika@polije.ac.id',
                'nip'      => '198203122006042001',
                'phone'    => '081234500003',
                'role'     => 'dosen',
                'is_kalab' => false,
                'lab_name' => null,
                'prodi'    => 'Teknik Informatika',
            ],
            [
                'name'     => 'Mochamad Subianto, S.Kom., M.Kom.',
                'email'    => 'msubianto@polije.ac.id',
                'nip'      => '197912202010121001',
                'phone'    => '081234500004',
                'role'     => 'dosen',
                'is_kalab' => false,
                'lab_name' => null,
                'prodi'    => 'Teknik Informatika',
            ],
            [
                'name'     => 'Achmad Solichin, S.Kom., M.T.I.',
                'email'    => 'asolichin@polije.ac.id',
                'nip'      => '198001012005011003',
                'phone'    => '081234500005',
                'role'     => 'dosen',
                'is_kalab' => false,
                'lab_name' => null,
                'prodi'    => 'Teknik Informatika',
            ],
            [
                'name'     => 'Yuliana Rachmawati, S.T., M.T.',
                'email'    => 'yuliana@polije.ac.id',
                'nip'      => '198507172010122002',
                'phone'    => '081234500006',
                'role'     => 'dosen',
                'is_kalab' => false,
                'lab_name' => null,
                'prodi'    => 'Teknik Informatika',
            ],
            [
                'name'     => 'Hendro Wicaksono, S.T., M.Eng.',
                'email'    => 'hendrow@polije.ac.id',
                'nip'      => '197811152006041001',
                'phone'    => '081234500007',
                'role'     => 'dosen',
                'is_kalab' => false,
                'lab_name' => null,
                'prodi'    => 'Teknik Informatika',
            ],
            [
                'name'     => 'Susi Rochmawati, S.Kom., M.Kom.',
                'email'    => 'susirochmawati@polije.ac.id',
                'nip'      => '198209102008012001',
                'phone'    => '081234500008',
                'role'     => 'dosen',
                'is_kalab' => false,
                'lab_name' => null,
                'prodi'    => 'Teknik Informatika',
            ],
        ];

        foreach ($dosens as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                array_merge($data, [
                    'password'  => Hash::make('password123'),
                    'is_active' => true,
                ])
            );
        }

        // ====================================================================
        // MAHASISWA (sample)
        // ====================================================================
        $mahasiswas = [
            [
                'name'     => 'Budi Santoso',
                'email'    => 'e41231001@student.polije.ac.id',
                'nim'      => 'E41231001',
                'phone'    => '081298000001',
                'golongan' => 'A',
                'prodi'    => 'Teknik Informatika',
            ],
            [
                'name'     => 'Siti Rahayu',
                'email'    => 'e41231002@student.polije.ac.id',
                'nim'      => 'E41231002',
                'phone'    => '081298000002',
                'golongan' => 'A',
                'prodi'    => 'Teknik Informatika',
            ],
            [
                'name'     => 'Ahmad Fauzi',
                'email'    => 'e41231003@student.polije.ac.id',
                'nim'      => 'E41231003',
                'phone'    => '081298000003',
                'golongan' => 'B',
                'prodi'    => 'Teknik Informatika',
            ],
            [
                'name'     => 'Dewi Kusuma',
                'email'    => 'e41231004@student.polije.ac.id',
                'nim'      => 'E41231004',
                'phone'    => '081298000004',
                'golongan' => 'B',
                'prodi'    => 'Teknik Informatika',
            ],
            [
                'name'     => 'Rizki Pratama',
                'email'    => 'e41231605@student.polije.ac.id',
                'nim'      => 'E41231605',
                'phone'    => '081298000005',
                'golongan' => 'C',
                'prodi'    => 'Teknik Informatika',
            ],
        ];

        foreach ($mahasiswas as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                array_merge($data, [
                    'password'  => Hash::make('password123'),
                    'role'      => 'mahasiswa',
                    'is_active' => true,
                ])
            );
        }

        $this->command->info('✅ UserSeeder completed!');
        $this->command->info('   👨‍🏫 8 Dosen ditambahkan');
        $this->command->info('   🎓 5 Mahasiswa sample ditambahkan');
        $this->command->info('   🔑 Password semua: password123');
    }
}
