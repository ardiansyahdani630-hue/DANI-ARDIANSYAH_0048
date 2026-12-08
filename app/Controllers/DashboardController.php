<?php

namespace App\Controllers;

class DashboardController extends BaseController
{
    public function index()
    {
        $data = [
            'title'      => 'Dashboard',
            'activeMenu' => 'dashboard',
            'nama'       => 'Dani Ardiansyah',
            'nim'        => '25.230.0048',
        ];

        return view('dashboard', $data);
    }

    public function profil()
    {
        $data = [
            'title'      => 'Profil Mahasiswa',
            'activeMenu' => 'profil',
            'mahasiswa'  => [
                'nama'     => 'Dani Ardiansyah',
                'nim'      => '25.230.0048',
                'fakultas' => 'Fakultas Teknologi Informasi',
                'prodi'    => 'Sistem Informasi',
                'kelas'    => '3P51',
                'semester' => '3 (Tiga)',
                'matkul'   => 'Pemprograman Web 2',
                'kampus'   => 'Institut Widya Pratama (IWIMA)',
                'status'   => 'Aktif',
            ],
        ];

        return view('profil', $data);
    }
}