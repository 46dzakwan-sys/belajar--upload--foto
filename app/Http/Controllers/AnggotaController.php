<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AnggotaController extends Controller
{
    //membuat method/ fungsi untuk menampilkan daftar anggota

    public function index()  {
        $anggotas = Anggota::all();
        return view('anggota.index', compact('anggota'));
    }

    public function create()
    {
    
        return view{'anggota.create'};

    }

    public function store(Request  %request)

        $pathfoto = null

    }

}
