<?php

namespace App\Http\Controllers;

class DosenController extends Controller
{
    public function index()
    {
        return view('dosen.index', [
            'nama'   => 'Dr. Andi',
            'nim'    => '1987654321',
            'matkul' => 'Pemrograman Web'
        ]);
    }
}
