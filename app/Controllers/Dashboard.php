<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        $data = [
            'title'      => 'Dashboard',
            'page_title' => 'Dashboard Sistem Informasi',
            'stats'      => [
                ['label' => 'Mahasiswa Terdaftar', 'value' => '128', 'icon' => 'fas fa-user-graduate', 'bg' => 'bg-info'],
                ['label' => 'Mata Kuliah Aktif',    'value' => '6',   'icon' => 'fas fa-book',          'bg' => 'bg-success'],
                ['label' => 'Tugas Selesai',       'value' => '14',  'icon' => 'fas fa-check-circle',  'bg' => 'bg-warning'],
                ['label' => 'IPK Sementara',       'value' => '3.85','icon' => 'fas fa-chart-line',    'bg' => 'bg-danger'],
            ],
        ];

        return view('dashboard', $data);
    }

    public function profil()
    {
        $data = [
            'title'      => 'Profil Mahasiswa',
            'page_title' => 'Profil Mahasiswa',
            'mahasiswa'  => [
                'nama'     => 'Aula Nailatul Khasna',
                'nim'      => '25.230.0056',
                'prodi'    => 'Sistem Informasi',
                'angkatan' => '2025',
                'status'   => 'Mahasiswa Aktif',
                'email'    => 'aula.25230056@student.ac.id',
            ],
        ];

        return view('profil', $data);
    }
}