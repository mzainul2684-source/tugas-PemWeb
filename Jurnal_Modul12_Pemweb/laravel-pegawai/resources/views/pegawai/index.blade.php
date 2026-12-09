@extends('layout')

@section('title', 'Daftar Pegawai')

@section('content')

<div class="page-header">
    <div>
        <div class="eyebrow">EMPLOYEE MANAGEMENT SYSTEM</div>
        <h1>Daftar Pegawai</h1>
        <p class="description">
            Kelola dan lihat informasi pegawai perusahaan.
        </p>
    </div>

    <a href="{{ route('pegawai.create') }}" class="btn">
        + Tambah Pegawai
    </a>
</div>

@if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="stats-grid">
    <div class="stat-card">
        <span>Total Pegawai</span>
        <h2>{{ $pegawais->count() }}</h2>
        <small>Pegawai terdaftar</small>
    </div>

    <div class="stat-card">
        <span>Total Gaji Pegawai</span>
        <h2>Rp{{ number_format($pegawais->sum('gaji'), 0, ',', '.') }}</h2>
        <small>Total seluruh gaji</small>
    </div>
</div>

<div class="card">

    <div class="card-header">
        <h2>Data Pegawai</h2>
        <p>Daftar pegawai yang tersimpan dalam database.</p>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Pegawai</th>
                    <th>Posisi</th>
                    <th>Gaji</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pegawais as $pegawai)
                    <tr>
                        <td>{{ $pegawai->id }}</td>
                        <td class="employee-name">
                            {{ $pegawai->nama }}
                        </td>
                        <td>
                            <span class="position">
                                {{ $pegawai->posisi }}
                            </span>
                        </td>
                        <td>
                            Rp{{ number_format($pegawai->gaji, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="empty-state">
                            Belum ada data pegawai.
                            Silakan tambahkan pegawai baru.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-footer">
        Data tersimpan dalam database MySQL.
    </div>

</div>

@endsection