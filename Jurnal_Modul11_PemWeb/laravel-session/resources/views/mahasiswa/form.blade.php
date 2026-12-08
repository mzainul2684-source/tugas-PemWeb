
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Data Mahasiswa</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>

    <nav class="navbar">
        <span class="brand">Student Data</span>
        <span class="nav-info">Pemrograman Web | Modul 11</span>
    </nav>

    <main class="container">
        <div class="card">

            <div class="step">LANGKAH 01 / 02</div>

            <h1>Data Mahasiswa</h1>
            <p class="description">
                Silakan masukkan nama lengkap dan NIM Anda.
            </p>

            <form action="{{ route('mahasiswa.simpan') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        placeholder="Masukkan nama lengkap"
                        value="{{ old('nama') }}"
                        required
                    >

                    @error('nama')
                        <small class="error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="nim">Nomor Induk Mahasiswa</label>
                    <input
                        type="text"
                        id="nim"
                        name="nim"
                        placeholder="Masukkan NIM"
                        value="{{ old('nim') }}"
                        inputmode="numeric"
                        required
                    >

                    @error('nim')
                        <small class="error">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="btn">
                    Simpan Data &rarr;
                </button>
            </form>

            <div class="card-footer">
                Data disimpan menggunakan Session Laravel.
            </div>

        </div>
    </main>

    <footer>
        Praktikum Pemrograman Web &bull; Laravel MVC & Session
    </footer>

</body>
</html>
