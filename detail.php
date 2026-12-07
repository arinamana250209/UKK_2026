<?php
// Memanggil file data dan fungsi
include 'data.php';

// Mengambil nomor siswa dari alamat URL
$index = $_GET['index'];

// Mengambil data siswa sesuai nomor
$s = $_SESSION['siswa'][$index];

// Menghitung rata-rata dan keterangan
$rata = hitungRata($s);  // rata-rata siswa
$ket  = cekLulus($rata); // lulus atau tidak lulus
?>
<!DOCTYPE html>
<html>
<head>
    <title>Detail Nilai Siswa</title> <!-- judul tab browser -->
    <link rel="stylesheet" href="style.css"> <!-- memanggil file CSS -->
</head>
<body>

    <h3>Detail Nilai Siswa</h3> <!-- judul halaman -->

    <!-- Tabel detail satu siswa -->
    <table class="kecil">
        <tr>
            <th>Nama</th>
            <th>Matematika</th>
            <th>Bahasa</th>
            <th>IPA</th>
            <th>Rata-rata</th>
            <th>Keterangan</th>
        </tr>
        <tr>
            <td><?php echo $s['nama']; ?></td> <!-- nama siswa -->
            <td><?php echo $s['mtk']; ?></td> <!-- nilai matematika -->
            <td><?php echo $s['bhs']; ?></td> <!-- nilai bahasa -->
            <td><?php echo $s['ipa']; ?></td> <!-- nilai IPA -->
            <td><?php echo number_format($rata, 2); ?></td> <!-- rata-rata -->
            <?php if ($ket == "Lulus") { ?> <!-- jika lulus -->
                <td class="hijau"><?php echo $ket; ?></td> <!-- tulisan hijau -->
            <?php } else { ?> <!-- jika tidak lulus -->
                <td class="merah"><?php echo $ket; ?></td> <!-- tulisan merah -->
            <?php } ?>
        </tr>
    </table>

    <br>
    <a href="index.php">Kembali</a> <!-- link kembali ke halaman utama -->

</body>
</html>