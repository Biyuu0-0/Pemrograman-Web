<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Cek Kategori Usia Mahasiswa</title>
</head>

<body>

    <h2>Cek Kategori Usia Mahasiswa</h2>

    <form method="POST">
        <label for="nama">Nama:</label><br>
        <input type="text" name="nama" id="nama" placeholder="Masukkan nama Anda" required><br><br>

        <label for="umur">Umur:</label><br>
        <input type="number" name="umur" id="umur" placeholder="Masukkan umur Anda" required><br><br>

        <button type="submit" name="submit">Cek Kategori</button>
    </form>

    <hr>

    <?php
    // Mengecek apakah tombol submit sudah ditekan
    if (isset($_POST['submit'])) {

        // Mengambil data dari form dan menyimpannya ke dalam variabel
        $nama = $_POST['nama'];
        $umur = (int) $_POST['umur'];
        $kategori = "";

        // Percabangan if elseif else untuk menentukan kategori berdasarkan umur
        if ($umur < 13) {
            $kategori = "Anak-anak";
        } elseif ($umur >= 13 && $umur <= 17) {
            $kategori = "Remaja";
        } elseif ($umur >= 18 && $umur <= 59) {
            $kategori = "Dewasa";
        } else {
            // Jika umur 60 atau lebih
            $kategori = "Lansia";
        }

        // Menampilkan output menggunakan echo
        echo "<h3>Hasil:</h3>";
        echo "<p>Halo, <strong>$nama</strong>!</p>";
        echo "<p>Umur Anda saat ini adalah $umur tahun. Berdasarkan kategori, Anda termasuk: <strong>$kategori</strong>.</p>";
    }
    ?>

</body>

</html>