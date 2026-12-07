<?php
// Memulai session supaya data siswa tersimpan sementara
session_start();

// Cek apakah data siswa belum ada
if (!isset($_SESSION['siswa'])) {
    // Membuat data awal siswa (nama, matematika, bahasa, ipa)
    $_SESSION['siswa'] = array(
        array('nama' => 'Aldi',  'mtk' => 75, 'bhs' => 89, 'ipa' => 90), // data siswa 1
        array('nama' => 'Citra', 'mtk' => 90, 'bhs' => 78, 'ipa' => 80), // data siswa 2
        array('nama' => 'Ari',   'mtk' => 70, 'bhs' => 68, 'ipa' => 65), // data siswa 3
        array('nama' => 'Radja', 'mtk' => 70, 'bhs' => 65, 'ipa' => 65), // data siswa 4
        array('nama' => 'Anang', 'mtk' => 70, 'bhs' => 89, 'ipa' => 90)  // data siswa 5
    );
}

// Fungsi untuk menghitung total nilai
function hitungTotal($s) {
    return $s['mtk'] + $s['bhs'] + $s['ipa']; // jumlahkan 3 nilai
}

// Fungsi untuk menghitung rata-rata
function hitungRata($s) {
    return hitungTotal($s) / 3; // total dibagi 3
}

// Fungsi untuk menentukan lulus atau tidak lulus
function cekLulus($rata) {
    if ($rata >= 70) {       // jika rata-rata 70 atau lebih
        return "Lulus";      // hasilnya Lulus
    } else {                 // jika kurang dari 70
        return "Tidak Lulus"; // hasilnya Tidak Lulus
    }
}
?>