/* Chalista Nabil Salsabila - 202432111 */

window.onload = function() {
    var boxPesan = document.getElementById('welcomeBox');
    // Kalimat di bawah disamakan persis dengan teks hijau di gambar
    boxPesan.textContent = "✓ Halaman siap. Masukkan nilai untuk memulai perhitungan.";
    boxPesan.classList.remove('sembunyi');
};

// Fungsi perhitungan nilai akhir
function hitungNilaiAkhir(tugas, uts, uas) {
    return (tugas * 0.3) + (uts * 0.3) + (uas * 0.4);
}

// Fungsi penentuan grade huruf kelulusan
function tentukanGrade(nilai) {
    if (nilai >= 80) return 'A';
    if (nilai >= 70) return 'B';
    if (nilai >= 60) return 'C';
    if (nilai >= 50) return 'D';
    return 'E';
}

// Fungsi validasi input form
function validasiInput(angkaStr, namaField) {
    if (angkaStr.trim() === '') {
        return "Nilai " + namaField + " tidak boleh kosong.";
    }
    var angka = Number(angkaStr);
    if (isNaN(angka)) {
        return "Nilai " + namaField + " harus format angka.";
    }
    if (angka < 0 || angka > 100) {
        return "Nilai " + namaField + " harus berada di rentang 0 sampai 100.";
    }
    return null;
}

// Daftarkan event listener tombol hitung
document.getElementById('btnHitung').addEventListener('click', function() {
    var strTugas = document.getElementById('tugas').value;
    var strUts = document.getElementById('uts').value;
    var strUas = document.getElementById('uas').value;

    var errorBox = document.getElementById('errorBox');
    var hasilBox = document.getElementById('hasilBox');

    // Sembunyikan box lama
    errorBox.classList.add('sembunyi');
    hasilBox.classList.add('sembunyi');

    // Proses validasi beruntun
    var cek_error = validasiInput(strTugas, 'Tugas');
    if (!cek_error) cek_error = validasiInput(strUts, 'UTS');
    if (!cek_error) cek_error = validasiInput(strUas, 'UAS');

    // Jika error ditemukan, tampilkan pesannya
    if (cek_error) {
        errorBox.textContent = cek_error;
        errorBox.classList.remove('sembunyi');
        return;
    }

    var n_tugas = parseFloat(strTugas);
    var n_uts = parseFloat(strUts);
    var n_uas = parseFloat(strUas);

    // Kirim data mentah ke console log browser (wajib)
    console.log("Input mentah user -> Tugas: " + n_tugas + ", UTS: " + n_uts + ", UAS: " + n_uas);

    var skorAkhir = hitungNilaiAkhir(n_tugas, n_uts, n_uas);
    var gradeHuruf = tentukanGrade(skorAkhir);

    // Kirim hasil akhir ke console log browser
    console.log("Hasil kalkulasi -> Total Skor: " + skorAkhir.toFixed(2) + ", Grade: " + gradeHuruf);

    // Update elemen DOM text hasil akhir
    document.getElementById('txtNilai').textContent = skorAkhir.toFixed(2);
    document.getElementById('txtGrade').textContent = gradeHuruf;

    // Tambahkan class background dinamis mengikuti huruf grade
    hasilBox.className = 'box-hasil';
    hasilBox.classList.add('grade-' + gradeHuruf);
    
    hasilBox.classList.remove('sembunyi');
});