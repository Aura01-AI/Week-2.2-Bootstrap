<?php
include "koneksi.php";

// Jumlah data per halaman
$batas = 2;

// Ambil halaman sekarang
$halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$halaman_awal = ($halaman - 1) * $batas;

// Hitung total data
$data = mysqli_query($conn, "SELECT * FROM mahasiswa");
$total_data = mysqli_num_rows($data);
$total_halaman = ceil($total_data / $batas);

// Ambil data sesuai limit
$query = mysqli_query($conn, 
    "SELECT * FROM mahasiswa LIMIT $halaman_awal, $batas");
?>

<h2>Data Mahasiswa</h2>

<table border="1" cellpadding="8">
<tr>
    <th>Nama</th>
    <th>Email</th>
    <th>Kota</th>
</tr>

<?php while($row = mysqli_fetch_assoc($query)) { ?>
<tr>
    <td><?= $row['nama']; ?></td>
    <td><?= $row['email']; ?></td>
    <td><?= $row['kota']; ?></td>
</tr>
<?php } ?>
</table>

<br>

<!-- Pagination -->
<?php for($i = 1; $i <= $total_halaman; $i++) { ?>
    <a href="?halaman=<?= $i; ?>">
        <?= $i; ?>
    </a>
<?php } ?>

