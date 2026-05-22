<?php
include 'config/database.php';
include 'includes/header.php';

/* QUERY DATA LOG */

$query = mysqli_query($conn,
"SELECT * FROM t_log_aktivitas
ORDER BY id_log DESC");

$no = 1;
?>

<div class="container mt-4">

    <h1 class="mb-4">
        Log Aktivitas
    </h1>

    <table class="table table-bordered table-striped">

        <thead class="table-dark">

            <tr>
                <th width="80">No</th>
                <th>Keterangan</th>
                <th width="200">Waktu</th>
            </tr>

        </thead>

        <tbody>

            <?php while($data = mysqli_fetch_assoc($query)){ ?>

            <tr>

                <td>
                    <?= $no++; ?>
                </td>

                <td>
                    <?= $data['aktivitas']; ?>
                </td>

                <td>
                    <?= $data['waktu']; ?>
                </td>

            </tr>

            <?php } ?>

        </tbody>

    </table>

</div>

<?php include 'includes/footer.php'; ?>