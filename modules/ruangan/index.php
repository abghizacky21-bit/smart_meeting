<?php
include '../../config/database.php';
include '../../includes/header.php';

/* SEARCH */

$cari = "";

if(isset($_GET['cari'])){
    $cari = $_GET['cari'];
}

/* QUERY */

$data = mysqli_query($conn,

"SELECT * FROM m_ruangan
WHERE nama_ruangan
LIKE '%$cari%'");

/* TOTAL */

$total_ruangan =
mysqli_num_rows(
mysqli_query($conn,
"SELECT * FROM m_ruangan")
);
?>

<div class="d-flex
justify-content-between
align-items-center
mb-4">

    <h2>
        Data Ruangan
    </h2>

    <a href="tambah.php"
    class="btn btn-primary">

        + Tambah Ruangan

    </a>

</div>

<!-- CARD -->

<div class="row mb-4">

    <div class="col-md-4">

        <div class="card-dashboard bg-blue">

            <h5>Total Ruangan</h5>

            <h1>
                <?= $total_ruangan ?>
            </h1>

        </div>

    </div>

</div>

<!-- SEARCH -->

<div class="card p-3 mb-4">

    <form method="GET">

        <div class="row g-2">

            <div class="col-md-10">

                <input
                type="text"
                name="cari"
                class="form-control"
                placeholder="Cari ruangan..."
                value="<?= $cari ?>">

            </div>

            <div class="col-md-2">

                <button
                class="btn btn-primary w-100">

                    Search

                </button>

            </div>

        </div>

    </form>

</div>

<!-- TABLE -->

<div class="card p-3">

    <table class="table table-hover">

        <thead>

            <tr>

                <th>No</th>
                <th>Nama Ruangan</th>
                <th>Kapasitas</th>
                <th>Fasilitas</th>
                <th>Action</th>

            </tr>

        </thead>

        <tbody>

        <?php
        $no = 1;

        while($d = mysqli_fetch_array($data)) :
        ?>

            <tr>

                <td>
                    <?= $no++ ?>
                </td>

                <td>
                    <?= $d['nama_ruangan'] ?>
                </td>

                <td>
                    <?= $d['kapasitas'] ?> Orang
                </td>

                <td>
                    <?= $d['fasilitas'] ?>
                </td>

                <td>

                    <div class="d-flex gap-2">

                        <a href="edit.php?id=<?= $d['id_ruangan'] ?>"
                        class="btn btn-warning btn-sm">

                            Edit

                        </a>

                        <a href="hapus.php?id=<?= $d['id_ruangan'] ?>"
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Yakin hapus data?')">

                            Hapus

                        </a>

                    </div>

                </td>

            </tr>

        <?php endwhile; ?>

        </tbody>

    </table>

</div>

<?php include '../../includes/footer.php'; ?>