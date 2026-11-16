
<?php
// Memastikan data dikirim menggunakan metode POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: form_data_diri.html");
    exit;
}

// Mengambil nama lengkap
$nama = trim($_POST["nama"] ?? "");

// Mengambil tanggal lahir
$tanggal_lahir = $_POST["tanggal_lahir"] ?? "";

// Daftar nama bulan bahasa Indonesia
$bulan_indonesia = [
    1 => "Januari",
    2 => "Februari",
    3 => "Maret",
    4 => "April",
    5 => "Mei",
    6 => "Juni",
    7 => "Juli",
    8 => "Agustus",
    9 => "September",
    10 => "Oktober",
    11 => "November",
    12 => "Desember"
];

// Mengubah format tanggal lahir
$tanggal = DateTime::createFromFormat(
    "!Y-m-d",
    $tanggal_lahir
);

if (
    $tanggal &&
    $tanggal->format("Y-m-d") === $tanggal_lahir
) {
    $hari = $tanggal->format("j");
    $bulan = (int) $tanggal->format("n");
    $tahun = $tanggal->format("Y");

    $tanggal_format = $hari . " " .
                      $bulan_indonesia[$bulan] . " " .
                      $tahun;
} else {
    $tanggal_format = "Tanggal tidak valid";
}

// Mengambil hobi yang dipilih
$pilihan_hobi = [
    "Membaca",
    "Olahraga",
    "Musik",
    "Lainnya"
];

$hobi = $_POST["hobi"] ?? [];

if (!is_array($hobi)) {
    $hobi = [];
}

// Memastikan hobi sesuai pilihan yang disediakan
$hobi = array_intersect($pilihan_hobi, $hobi);

// Menggabungkan hobi dengan koma dan spasi
if (count($hobi) > 0) {
    $hasil_hobi = implode(", ", $hobi);
} else {
    $hasil_hobi = "Tidak ada hobi yang dipilih";
}

// Mengamankan teks sebelum ditampilkan
$nama_aman = htmlspecialchars(
    $nama,
    ENT_QUOTES,
    "UTF-8"
);

$hobi_aman = htmlspecialchars(
    $hasil_hobi,
    ENT_QUOTES,
    "UTF-8"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Data Diri</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #ffffff;
            margin: 40px;
        }

        .hasil-container {
            width: 500px;
            max-width: 100%;
            border: 1px solid #dddddd;
            border-radius: 5px;
            padding: 20px;
            box-sizing: border-box;
            box-shadow: 0 3px 3px #dddddd;
        }

        h1 {
            font-size: 24px;
            margin-top: 10px;
            margin-bottom: 12px;
        }

        hr {
            border: none;
            border-top: 1px solid #dddddd;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 12px 0;
            font-size: 16px;
            vertical-align: top;
        }

        td:first-child {
            width: 115px;
            font-weight: bold;
        }

        .kembali {
            display: inline-block;
            margin-top: 30px;
            color: #007bff;
            text-decoration: none;
            font-size: 14px;
        }

        .kembali:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="hasil-container">

        <h1>Tampilan Data Anda</h1>
        <hr>

        <table>
            <tr>
                <td>Nama Lengkap:</td>
                <td><?php echo $nama_aman; ?></td>
            </tr>

            <tr>
                <td>Tanggal Lahir:</td>
                <td><?php echo $tanggal_format; ?></td>
            </tr>

            <tr>
                <td>Hobi:</td>
                <td><?php echo $hobi_aman; ?></td>
            </tr>
        </table>

        <a href="form_data_diri.html" class="kembali">
            « Kembali ke Form
        </a>

    </div>

</body>
</html>
