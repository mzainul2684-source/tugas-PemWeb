<?php

namespace App\Models;

class Mahasiswa
{
    public function simpan(array $data): void
    {
        session()->put('mahasiswa', $data);
    }

    public function ambil(): ?array
    {
        return session()->get('mahasiswa');
    }
}
