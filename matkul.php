<?php
/* Chalista Nabil Salsabila - 202432111 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Mata Kuliah</title>
</head>
<body>

    <h3>Informasi Mata Kuliah Laboratorium</h3>
    <p style="margin-bottom: 5px;">Nama: Chalista Nabil Salsabila</p>
    <p style="margin-top: 0;">Nim: 202432111</p>

    <form method="POST" action="">
        <label for="matkul">Nama Mata Kuliah :</label><br>
        <input type="text" id="matkul" name="matkul" placeholder="Contoh: Data Warehouse"><br><br>
        <input type="submit" name="cari" value="Cari">
    </form>

    <?php
    // Mengecek apakah tombol cari sudah ditekan
    if (isset($_POST['cari'])) {
        // Tangkap nilai input 
        $input_asli = $_POST['matkul'];
        
        // Gunakan strtolower() dan trim() agar tidak case-sensitive dan menghapus spasi berlebih 
        $matkul = strtolower(trim($input_asli));

        // Inisialisasi variabel
        $ditemukan = true;
        $lab = "";
        $nama_mk = "";
        $kode = "";
        $sks = "3 SKS";
        $deskripsi = "";

        // Struktur percabangan IF / ELSEIF / ELSE untuk 8 mata kuliah 
        
        // --- KELOMPOK Information Retrieval Laboratory [cite: 59] ---
        if ($matkul == "data warehouse") {
            $lab = "Information Retrieval Laboratory";
            $nama_mk = "Data Warehouse";
            $kode = "IRL-101";
            $deskripsi = "Mempelajari arsitektur dan sistem pengelolaan data skala besar untuk analisis.";
        } 
        elseif ($matkul == "data mining") {
            $lab = "Information Retrieval Laboratory";
            $nama_mk = "Data Mining";
            $kode = "IRL-102";
            $deskripsi = "Mempelajari teknik ekstraksi pola dan pengetahuan dari dataset berukuran besar.";
        } 
        elseif ($matkul == "pengantar big data") {
            $lab = "Information Retrieval Laboratory";
            $nama_mk = "Pengantar Big Data";
            $kode = "IRL-103";
            $deskripsi = "Pengenalan konsep, teknologi, dan ekosistem pemrosesan big data.";
        } 
        elseif ($matkul == "pemrograman mobile") {
            $lab = "Information Retrieval Laboratory";
            $nama_mk = "Pemrograman Mobile";
            $kode = "IRL-104";
            $deskripsi = "Pengembangan perangkat lunak untuk sistem operasi pada perangkat bergerak (Android/iOS).";
        } 
        
        // --- KELOMPOK Software Engineering Laboratory [cite: 60] ---
        elseif ($matkul == "pemrograman visual") {
            $lab = "Software Engineering Laboratory";
            $nama_mk = "Pemrograman Visual";
            $kode = "SEL-101";
            $deskripsi = "Mempelajari konsep dan pembuatan aplikasi desktop menggunakan antarmuka GUI.";
        } 
        elseif ($matkul == "rekayasa perangkat lunak") {
            $lab = "Software Engineering Laboratory";
            $nama_mk = "Rekayasa Perangkat Lunak";
            $kode = "SEL-102";
            $deskripsi = "Mempelajari metodologi pengembangan sistem informasi dan daur hidup perangkat lunak.";
        } 
        elseif ($matkul == "pemrograman web") {
            $lab = "Software Engineering Laboratory";
            $nama_mk = "Pemrograman Web";
            $kode = "SEL-103";
            // Deskripsi ini disamakan persis dengan contoh output di gambar referensi
            $deskripsi = "Mempelajari pengembangan aplikasi berbasis web. Mencakup HTML, CSS, PHP, dan koneksi ke database.";
        } 
        elseif ($matkul == "basis data") {
            $lab = "Software Engineering Laboratory";
            $nama_mk = "Basis Data";
            $kode = "SEL-104";
            $deskripsi = "Mempelajari perancangan, pembuatan, dan pengelolaan sistem basis data relasional.";
        } 
        
        // --- JIKA TIDAK DITEMUKAN [cite: 68] ---
        else {
            $ditemukan = false;
        }

        echo "<br>";
        
        // Menampilkan output menggunakan fieldset jika ditemukan 
        if ($ditemukan == true && $matkul != "") {
            echo "<fieldset>";
            echo "<legend>Hasil Pencarian</legend>";
            echo "Laboratorium : $lab<br>";
            echo "Nama Mata Kuliah : $nama_mk<br>";
            echo "Kode : $kode<br>";
            echo "SKS : $sks<br>";
            echo "Deskripsi : $deskripsi";
            echo "</fieldset>";
        } 
        // Jika input tidak dikenali, tampilkan pesan error [cite: 76]
        elseif ($matkul != "") {
            // Gunakan htmlspecialchars agar aman dari input iseng (XSS)
            $input_aman = htmlspecialchars($input_asli);
            echo "<p style='font-size: 18px;'>Mata kuliah \"$input_aman\" tidak ditemukan.</p>";
        }
    }
    ?>

</body>
</html>