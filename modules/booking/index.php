<?php
include '../../config/database.php';
include '../../includes/header.php';

/* FILTER TANGGAL */

$tanggal = "";

if(isset($_GET['tanggal'])){
    $tanggal = $_GET['tanggal'];
}

/* CARD TOTAL */

$total_ruangan = mysqli_fetch_assoc(
    mysqli_query($conn,
    "SELECT COUNT(*) as total
    FROM m_ruangan")
);

$ruangan_digunakan = mysqli_fetch_assoc(
    mysqli_query($conn,
    "SELECT COUNT(DISTINCT id_ruangan) as total
    FROM t_booking")
);

$ruangan_tersedia =
$total_ruangan['total']
- $ruangan_digunakan['total'];

/* QUERY BOOKING */

$query = "

SELECT
    t_booking.*,
    m_ruangan.nama_ruangan,
    m_karyawan.nama_karyawan,
    m_karyawan.divisi

FROM t_booking

JOIN m_ruangan
ON t_booking.id_ruangan = m_ruangan.id_ruangan

JOIN m_karyawan
ON t_booking.id_karyawan = m_karyawan.id_karyawan

";

if($tanggal != ""){
    $query .= "
    WHERE tanggal_rapat='$tanggal'
    ";
}

$query .= "
ORDER BY tanggal_rapat DESC
";

$data = mysqli_query($conn, $query);
?>

<h2 class="mb-4 fw-bold">
    Data Booking Meeting
</h2>

<!-- CARD -->

<div class="row mb-4">

    <div class="col-md-4 mb-3">

        <div class="card border-0 shadow bg-primary text-white">

            <div class="card-body">

                <h5>Total Ruangan</h5>

                <h1>
                    <?= $total_ruangan['total'] ?>
                </h1>

            </div>

        </div>

    </div>

    <div class="col-md-4 mb-3">

        <div class="card border-0 shadow bg-success text-white">

            <div class="card-body">

                <h5>Ruangan Tersedia</h5>

                <h1>
                    <?= $ruangan_tersedia ?>
                </h1>

            </div>

        </div>

    </div>

    <div class="col-md-4 mb-3">

        <div class="card border-0 shadow bg-danger text-white">

            <div class="card-body">

                <h5>Ruangan Digunakan</h5>

                <h1>
                    <?= $ruangan_digunakan['total'] ?>
                </h1>

            </div>

        </div>

    </div>

</div>

<!-- FILTER -->

<div class="card border-0 shadow-sm mb-4">

    <div class="card-body">

        <form method="GET">

            <div class="row">

                <div class="col-md-10">

                    <input
                    type="date"
                    name="tanggal"
                    class="form-control"
                    value="<?= $tanggal ?>"
                    id="filterTanggal">

                </div>

                <div class="col-md-2">

                    <button
                    class="btn btn-primary w-100">

                        Filter

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

<a href="tambah.php"
class="btn btn-primary mb-4">

    + Tambah Booking

</a>

<!-- TABLE -->

<div class="card border-0 shadow-sm">

    <div class="card-body">

        <div class="table-responsive">

            <table
            class="table table-bordered table-hover align-middle"
            id="tableBooking">

                <thead class="table-dark">

                    <tr>

                        <th>No</th>
                        <th>Waktu</th>
                        <th>Nama Ruangan</th>
                        <th>Nama Peminjam</th>
                        <th>Divisi</th>
                        <th>Agenda</th>
                        <th>Action</th>

                    </tr>

                </thead>

                <tbody>

                <?php
                $no = 1;

                while($row =
                mysqli_fetch_assoc($data)) :
                ?>

                <tr>

                    <td>
                        <?= $no++ ?>
                    </td>

                    <td>

                        <span class="tanggal">
                            <?= $row['tanggal_rapat'] ?>
                        </span>

                        <br>

                        <?= $row['jam_mulai'] ?>
                        -
                        <?= $row['jam_selesai'] ?>

                    </td>

                    <td>
                        <?= $row['nama_ruangan'] ?>
                    </td>

                    <td>
                        <?= $row['nama_karyawan'] ?>
                    </td>

                    <td>
                        <?= $row['divisi'] ?>
                    </td>

                    <td>
                        <?= $row['agenda'] ?>
                    </td>

                    <td>

                        <a
                        href="edit.php?id=<?= $row['id_booking'] ?>"
                        class="btn btn-warning btn-sm">

                            Edit

                        </a>

                        <a
                        href="hapus.php?id=<?= $row['id_booking'] ?>"
                        class="btn btn-danger btn-sm">

                            Hapus

                        </a>

                    </td>

                </tr>

                <?php endwhile; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<script src="../../assets/js/script.js"></script>

<?php include '../../includes/footer.php'; ?>