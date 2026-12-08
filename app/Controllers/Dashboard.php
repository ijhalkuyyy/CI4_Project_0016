<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $data = [
            'title'     => 'Dashboard',
            'menu'      => 'dashboard',
            'total_mhs' => 1250,
            'total_mk'  => 48,
            'rata_ipk'  => 3.42,
            'aktif'     => 87,
            'jadwal'    => [
                ['mk' => 'Pemrograman Web Lanjut', 'dosen' => 'Dr. Budi Santoso', 'hari' => 'Senin',  'jam' => '08.00 - 10.30', 'ruang' => 'Lab 1'],
                ['mk' => 'Basis Data',             'dosen' => 'Ir. Sari Wulandari', 'hari' => 'Selasa', 'jam' => '10.30 - 12.10', 'ruang' => 'R. 203'],
                ['mk' => 'Rekayasa Perangkat Lunak','dosen' => 'Ahmad Fauzi, M.Kom', 'hari' => 'Rabu',   'jam' => '13.00 - 15.30', 'ruang' => 'R. 305'],
                ['mk' => 'Jaringan Komputer',      'dosen' => 'Rina Marlina, M.T.', 'hari' => 'Kamis',  'jam' => '08.00 - 09.40', 'ruang' => 'Lab 2'],
            ],
        ];

        return view('dashboard/index', $data);
    }
}
