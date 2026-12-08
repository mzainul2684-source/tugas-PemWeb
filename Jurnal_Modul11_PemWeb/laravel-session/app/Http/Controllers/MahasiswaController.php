<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;

class MahasiswaController extends Controller
{
    public function index()
    {
        return view('mahasiswa.form');
    }

    public function simpan(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'nim' => 'required|digits_between:1,20'
        ]);

        $mahasiswa = new Mahasiswa();
        $mahasiswa->simpan($data);

        return redirect()->route('mahasiswa.hasil');
    }

    public function hasil()
    {
        $mahasiswa = new Mahasiswa();
        $data = $mahasiswa->ambil();

        if ($data === null) {
            return redirect()->route('mahasiswa.form');
        }

        return view('mahasiswa.hasil', compact('data'));
    }
}
