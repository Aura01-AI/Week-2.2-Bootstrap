<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tabel Bootstrap</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
</head>
<body>

<?php include 'navbar.php'; ?>
<nav aria-label="breadcrumb" class="mt-3">
  <ol class="breadcrumb">
    <li class="breadcrumb-item">
      <a href="Belajar.php">Home</a>
    </li>
    <li class="breadcrumb-item active text-primary font-weight-bold">
      Tabel
    </li>
  </ol>
</nav>
<div class="container mt-5">
    <h1 class="mb-4">Data Tabel</h1>

    <!-- TAMBAHKAN id="example" -->
    <table id="example" class="table table-striped table-hover table-bordered">
        <thead class="table-info">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Kota</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>Ahmad Hidayat</td>
                <td>ahmad@email.com</td>
                <td>Jakarta</td>
            </tr>
            <tr>
                <td>2</td>
                <td>Siti Nurhaliza</td>
                <td>siti@email.com</td>
                <td>Bandung</td>
            </tr>
            <tr>
                <td>3</td>
                <td>Budi Santoso</td>
                <td>budi@email.com</td>
                <td>Surabaya</td>
            </tr>
            <tr>
                <td>4</td>
                <td>Rina Wijaya</td>
                <td>rina@email.com</td>
                <td>Semarang</td>
            </tr>
        </tbody>
    </table>

    <a href="form.php" class="btn btn-primary mt-3">Input Form</a>
    <a href="belajar.php" class="btn btn-primary mt-3">Kembali</a>
</div>

<!-- jQuery (WAJIB sebelum DataTables) -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

<!-- Script Pagination -->
<script>
$(document).ready(function() {
    $('#example').DataTable({
        pageLength: 2,
        lengthChange: false
    });
});
</script>

</body>
</html>
