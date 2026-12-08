<?php

namespace App\Controllers;

class Profil extends BaseController
{
    public function index(): string
    {
        // Ganti data di bawah ini dengan data diri Anda sendiri.
        $data = [
            'title' => 'Profil Mahasiswa',
            'menu'  => 'profil',
            'mhs'   => [
                'nama'     => 'Muhammad Afrizal',
                'nim'      => '25.230.0016',
                'prodi'    => 'Sistem informasi',
                'fakultas' => 'Fakultas Teknologi Informasi',
                'angkatan' => '2025',
                'semester' => 3,
                'ipk'      => '4.00',
                'sks'      => 98,
                'email'    => '252300016.iwima.ac.id',
                'telepon'  => '0812-3456-7890',
                'alamat'   => 'Jl. Petani warulor wiradesa, Pekalongan, Jawa Tengah',
                'foto'     => 'assets/img/WhatsApp Image 2026-12-08 at 14.00.37.jpeg',
            ],
            'skills' => ['PHP', 'CodeIgniter 4', 'MySQL', 'Bootstrap', 'Git'],
        ];

        return view('profil/index', $data);
    }
}
