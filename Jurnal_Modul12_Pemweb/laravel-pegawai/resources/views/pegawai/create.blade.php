@extends('layout')

@section('title', 'Tambah Pegawai')

@section('content')

<div class="form-container">

    <a href="{{ route('pegawai.index') }}" class="back-link">
        &larr; Kembali ke Daftar Pegawai
    </a>

    <div class="card form-card">

        <div class="eyebrow">NEW EMPLOYEE</div>

        <h1>Tambah Pegawai</h1>

        <p class="description">
            Lengkapi informasi pegawai baru di bawah ini.
        </p>

        <form action="{{ route('pegawai.store') }}" method="POST">

            @csrf

            <div class="form-group">
                <label for="nama">Nama Lengkap</label>

                <input
                    type="text"
                    id="nama"
                    name="nama"
                    placeholder="Masukkan nama pegawai"
                    value="{{ old('nama') }}"
                    required
                >

                @error('nama')
                    <small class="error">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="posisi">Posisi / Jabatan</label>

                <input
                    type="text"
                    id="posisi"
                    name="posisi"
                    placeholder="Contoh: Web Developer"
                    value="{{ old('posisi') }}"
                    required
                >

                @error('posisi')
                    <small class="error">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="gaji">Gaji (Rp)</label>

                <input
                    type="number"
                    id="gaji"
                    name="gaji"
                    placeholder="Contoh: 5000000"
                    min="0"
                    step="0.01"
                    value="{{ old('gaji') }}"
                    required
                >

                @error('gaji')
                    <small class="error">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-actions">

                <a href="{{ route('pegawai.index') }}" class="btn-secondary">
                    Batal
                </a>

                <button type="submit" class="btn">
                    Simpan Data
                </button>

            </div>

        </form>

        <div class="card-footer">
            Data pegawai akan disimpan ke database MySQL.
        </div>

    </div>

</div>

@endsection