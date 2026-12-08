
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Data Mahasiswa</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>

    <nav class="navbar">
        <span class="brand">Student Data</span>
        <span class="nav-info">Pemrograman Web | Modul 11</span>
    </nav>

    <main class="container">
        <div class="card">

            <div class="step">LANGKAH 02 / 02</div>

            <div class="success-icon">&#10003;</div>

            <h1>Data Berhasil Disimpan!</h1>

            <p class="description">
                Berikut adalah data mahasiswa yang tersimpan
                dalam session Laravel.
            </p>

            <div class="data-box">
                <div class="data-item">
                    <span>Nama Lengkap</span>
                    <strong>{{ $data['nama'] }}</strong>
                </div>

                <div class="data-item">
                    <span>Nomor Induk Mahasiswa</span>
                    <strong>{{ $data['nim'] }}</strong>
                </div>
            </div>

            <div class="success-message">
                Data berhasil diambil dari session Laravel.
            </div>

            <a href="{{ route('mahasiswa.form') }}" class="btn">
                &larr; Kembali ke Form
            </a>

            <div class="card-footer">
                Implementasi MVC dan Session Laravel.
            </div>

        </div>
    </main>

    <footer>
        Praktikum Pemrograman Web &bull; Laravel MVC & Session
    </footer>

</body>
</html>
