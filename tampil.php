<?php
include "koneksi.php";

$keyword = "";

if (isset($_GET["cari"])) {
    $keyword = trim($_GET["keyword"]);
}

if ($keyword != "") {
    $sql = "SELECT * FROM mahasiswa
            WHERE nama LIKE ?
            ORDER BY id ASC";

    $stmt = mysqli_prepare($koneksi, $sql);
    $cari = "%" . $keyword . "%";

    mysqli_stmt_bind_param($stmt, "s", $cari);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

} else {
    $result = mysqli_query(
        $koneksi,
        "SELECT * FROM mahasiswa ORDER BY id ASC"
    );
}

if (!$result) {
    die("Query gagal: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>

    <style>
        table {
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #333;
            padding: 6px;
        }

        .btn-edit {
            background-color: #3498db;
            color: white;
            padding: 5px 12px;
            text-decoration: none;
            border-radius: 5px;
        }

        .btn-edit:hover {
            background-color: #217dbb;
        }

        .btn-cari {
            background-color: #28a745;
            color: white;
            padding: 5px 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .btn-reset {
            background-color: #777;
            color: white;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 4px;
        }
    </style>
</head>

<body>

<h2>Daftar Mahasiswa</h2>

<?php
if (isset($_GET["status"])) {
    if ($_GET["status"] == "diubah") {
        echo "<p>Data berhasil diubah.</p>";
    }
}
?>

<!-- Form Pencarian -->
<form method="GET" action="tampil.php">
    <input type="text"
           name="keyword"
           placeholder="Cari nama mahasiswa..."
           value="<?php echo htmlspecialchars($keyword); ?>">

    <button type="submit" name="cari" class="btn-cari">
        Cari
    </button>

    <a href="tampil.php" class="btn-reset">Reset</a>
</form>

<br>

<table>
    <tr>
        <th>No</th>
        <th>NIM</th>
        <th>Nama</th>
        <th>Jurusan</th>
        <th>Angkatan</th>
        <th>Email</th>
        <th>Tanggal Lahir</th>
        <th>Aksi</th>
    </tr>

    <?php
    $no = 1;

    if (mysqli_num_rows($result) > 0) {

        while ($data = mysqli_fetch_assoc($result)) {
    ?>

    <tr>
        <td><?php echo $no++; ?></td>

        <td><?php echo htmlspecialchars($data["nim"]); ?></td>

        <td><?php echo htmlspecialchars($data["nama"]); ?></td>

        <td><?php echo htmlspecialchars($data["jurusan"]); ?></td>

        <td><?php echo htmlspecialchars($data["angkatan"]); ?></td>

        <td><?php echo htmlspecialchars($data["email"] ?? ""); ?></td>

        <td><?php echo htmlspecialchars($data["tanggal_lahir"] ?? ""); ?></td>

        <td>
            <a class="btn-edit"
               href="form_ubah.php?id=<?php echo $data['id']; ?>">
               Edit
            </a>
        </td>
    </tr>

    <?php
        }

    } else {
        echo "<tr><td colspan='8'>Data mahasiswa tidak ditemukan.</td></tr>";
    }
    ?>

</table>

<p>
    <a href="form_tambah.php">Tambah Data Mahasiswa</a>
</p>

</body>
</html>