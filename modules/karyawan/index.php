<?php
include '../../config/database.php';
include '../../includes/header.php';

$data = mysqli_query($conn,
"SELECT * FROM m_karyawan");
?>

<h2 class="mb-4">Data Karyawan</h2>

<a href="tambah.php"
class="btn btn-primary mb-3">
    Tambah Karyawan
</a>

<table class="table table-bordered table-striped">

    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>NIK</th>
            <th>Nama Karyawan</th>
            <th>Divisi</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>

    <?php
    $no = 1;

    while($row = mysqli_fetch_assoc($data)) :
    ?>

    <tr>

        <td><?= $no++ ?></td>

        <td>
            <?= $row['nik'] ?>
        </td>

        <td>
            <?= $row['nama_karyawan'] ?>
        </td>

        <td>
            <?= $row['divisi'] ?>
        </td>

        <td>

            <a href="edit.php?id=<?= $row['id_karyawan'] ?>"
            class="btn btn-warning btn-sm">
                Edit
            </a>

            <a href="hapus.php?id=<?= $row['id_karyawan'] ?>"
            class="btn btn-danger btn-sm"
            onclick="return confirm('Yakin hapus data?')">
                Hapus
            </a>

        </td>

    </tr>

    <?php endwhile; ?>

    </tbody>

</table>

<?php include '../../includes/footer.php'; ?>