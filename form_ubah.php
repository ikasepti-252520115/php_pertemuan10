<?php
include 'koneksi.php';

$id = $_GET['id'];

$query = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data mahasiswa tidak ditemukan!");
}

$daftar = [
    "Informatika",
    "Sistem Informasi",
    "Teknik Komputer"
];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ubah Data Mahasiswa</title>
</head>
<body>

<h2>Form Ubah Data Mahasiswa</h2>

<form action="proses_ubah.php" method="POST">

    <input type="hidden" name="id"
    value="<?php echo htmlspecialchars($data['id']); ?>">

    <p>
        NIM:
        <input type="text" name="nim" maxlength="15"
        required
        value="<?php echo htmlspecialchars($data['nim']); ?>">
    </p>

    <p>
        Nama:
        <input type="text" name="nama" maxlength="50"
        required
        value="<?php echo htmlspecialchars($data['nama']); ?>">
    </p>

    <p>
        Jurusan:
        <select name="jurusan" required>
            <?php foreach ($daftar as $jurusan) {
                $sel = ($jurusan == $data['jurusan']) ? "selected" : "";
                echo "<option $sel>" . htmlspecialchars($jurusan) . "</option>";
            } ?>
        </select>
    </p>

    <p>
        Email:
        <input type="email" name="email" maxlength="100"
        required
        value="<?php echo htmlspecialchars($data['email'] ?? ''); ?>">
    </p>

    <p>
        Tanggal Lahir:
        <input type="date" name="tanggal_lahir"
        required
        value="<?php echo htmlspecialchars($data['tanggal_lahir'] ?? ''); ?>">
    </p>

    <p>
        Angkatan:
        <input type="number" name="angkatan"
        min="2000" max="2099" required
        value="<?php echo htmlspecialchars($data['angkatan']); ?>">
    </p>

    <button type="submit">Simpan Perubahan</button>
    <a href="tampil.php">Batal</a>

</form>

</body>
</html>