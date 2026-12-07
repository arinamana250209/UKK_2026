<?php
// Memanggil file data dan fungsi
include 'data.php';

// Cek apakah tombol Tambah Data ditekan
if (isset($_POST['tambah'])) {
    // Menyimpan data dari form ke dalam session
    $_SESSION['siswa'][] = array(
        'nama' => $_POST['nama'],       // nama siswa dari form
        'mtk'  => (int) $_POST['mtk'],  // nilai matematika dari form
        'bhs'  => (int) $_POST['bhs'],  // nilai bahasa dari form
        'ipa'  => (int) $_POST['ipa']   // nilai IPA dari form
    );
    header("Location: index.php"); // buka ulang halaman agar data tampil
    exit; // hentikan program
}

// Mengambil semua data siswa
$daftar = $_SESSION['siswa'];

// Anggap siswa pertama sebagai nilai tertinggi dan terendah sementara
$tertinggi = hitungRata($daftar[0]); // nilai tertinggi sementara
$namaTinggi = $daftar[0]['nama'];    // nama pemilik nilai tertinggi
$terendah = hitungRata($daftar[0]);  // nilai terendah sementara
$namaRendah = $daftar[0]['nama'];    // nama pemilik nilai terendah

// Mengulang setiap siswa untuk membandingkan nilainya
foreach ($daftar as $s) {
    $rata = hitungRata($s); // rata-rata siswa saat ini
    if ($rata > $tertinggi) {       // jika lebih besar dari tertinggi
        $tertinggi = $rata;         // ganti nilai tertinggi
        $namaTinggi = $s['nama'];   // ganti nama tertinggi
    }
    if ($rata < $terendah) {        // jika lebih kecil dari terendah
        $terendah = $rata;          // ganti nilai terendah
        $namaRendah = $s['nama'];   // ganti nama terendah
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Aplikasi Pengolahan Nilai Ujian</title> <!-- judul tab browser -->
    <link rel="stylesheet" href="style.css"> <!-- memanggil file CSS -->
</head>
<body>

    <!-- Kop halaman (di tengah) -->
    <div class="kop">
        <h2>Aplikasi Pengolahan Nilai Ujian</h2> <!-- judul aplikasi -->
        <h3>SMK Negeri 1 Tengaran</h3> <!-- nama sekolah -->
        <p>Jl. Darun'naim Desa Karangduren Kec. Tengaran Kab. Semarang</p> <!-- alamat -->
    </div>
    <hr> <!-- garis pemisah -->

    <!-- Form untuk menambah data siswa (di tengah) -->
    <form method="post" class="form">
        <label>Nama Siswa:</label> <!-- label nama -->
        <input type="text" name="nama" required> <!-- input nama -->
        <label>Nilai Matematika:</label> <!-- label matematika -->
        <input type="number" name="mtk" required> <!-- input matematika -->
        <label>Nilai Bahasa:</label> <!-- label bahasa -->
        <input type="number" name="bhs" required> <!-- input bahasa -->
        <label>Nilai IPA:</label> <!-- label IPA -->
        <input type="number" name="ipa" required> <!-- input IPA -->
        <button type="submit" name="tambah">Tambah Data</button> <!-- tombol simpan -->
    </form>

    <h3>Daftar Nilai Siswa</h3>

    <!-- Tabel daftar nilai -->
    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Matematika</th>
            <th>Bahasa</th>
            <th>IPA</th>
            <th>Total</th>
            <th>Rata-rata</th>
            <th>Keterangan</th>
            <th>Detail</th>
        </tr>

        <?php foreach ($daftar as $no => $s) { ?> <!-- ulangi untuk setiap siswa -->
            <?php
            $rata = hitungRata($s);  // hitung rata-rata siswa
            $ket  = cekLulus($rata); // cek lulus atau tidak
            ?>
            <tr>
                <td><?php echo $no + 1; ?></td> <!-- nomor urut -->
                <td><?php echo $s['nama']; ?></td> <!-- nama siswa -->
                <td><?php echo $s['mtk']; ?></td> <!-- nilai matematika -->
                <td><?php echo $s['bhs']; ?></td> <!-- nilai bahasa -->
                <td><?php echo $s['ipa']; ?></td> <!-- nilai IPA -->
                <td><?php echo hitungTotal($s); ?></td> <!-- nilai total -->
                <td><?php echo number_format($rata, 2); ?></td> <!-- rata-rata 2 desimal -->
                <?php if ($ket == "Lulus") { ?> <!-- jika lulus -->
                    <td class="hijau"><?php echo $ket; ?></td> <!-- tulisan hijau -->
                <?php } else { ?> <!-- jika tidak lulus -->
                    <td class="merah"><?php echo $ket; ?></td> <!-- tulisan merah -->
                <?php } ?>
                <td><a href="detail.php?index=<?php echo $no; ?>">Detail</a></td> <!-- link detail -->
            </tr>
        <?php } ?> <!-- akhir perulangan -->
    </table>

    <!-- Menampilkan nilai tertinggi dan terendah dalam bentuk gelembung -->
    <div class="info">
        <span class="gelembung tinggi"> <!-- gelembung nilai tertinggi (hijau) -->
            Nilai Tertinggi: <b><?php echo number_format($tertinggi, 2); ?></b> (<?php echo $namaTinggi; ?>)
        </span>
        <span class="gelembung rendah"> <!-- gelembung nilai terendah (oranye) -->
            Nilai Terendah: <b><?php echo number_format($terendah, 2); ?></b> (<?php echo $namaRendah; ?>)
        </span>
    </div>

</body>
</html>