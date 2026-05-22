<?php
include 'config/database.php';
include 'includes/header.php';

/* TOTAL */

$total_ruangan =
mysqli_num_rows(
mysqli_query($conn,
"SELECT * FROM m_ruangan")
);

$total_karyawan =
mysqli_num_rows(
mysqli_query($conn,
"SELECT * FROM m_karyawan")
);

$total_booking =
mysqli_num_rows(
mysqli_query($conn,
"SELECT * FROM t_booking")
);
?>

<div class="mb-4">

    <h1 class="fw-bold">
        Dashboard Smart Meeting
    </h1>

    <p class="text-muted">
        Sistem Management Booking Meeting Room
    </p>

</div>

<div class="row">

    <!-- RUANGAN -->

    <div class="col-md-4 mb-4">

        <div class="card-dashboard bg-blue">

            <h5>
                Total Ruangan
            </h5>

            <h1>
                <?= $total_ruangan ?>
            </h1>

        </div>

    </div>

    <!-- KARYAWAN -->

    <div class="col-md-4 mb-4">

        <div class="card-dashboard bg-green">

            <h5>
                Total Karyawan
            </h5>

            <h1>
                <?= $total_karyawan ?>
            </h1>

        </div>

    </div>

    <!-- BOOKING -->

    <div class="col-md-4 mb-4">

        <div class="card-dashboard bg-orange">

            <h5>
                Total Booking
            </h5>

            <h1>
                <?= $total_booking ?>
            </h1>

        </div>

    </div>

</div>

<div class="card p-4">

    <h4 class="mb-3">
        Menu Utama
    </h4>

    <div class="d-flex gap-3 flex-wrap">

        <a href="modules/ruangan/index.php"
        class="btn btn-primary">

            Data Ruangan

        </a>

        <a href="modules/karyawan/index.php"
        class="btn btn-success">

            Data Karyawan

        </a>

        <a href="modules/booking/index.php"
        class="btn btn-warning">

            Data Booking

        </a>

        <a href="logs.php"
        class="btn btn-dark">

            Activity Logs

        </a>

    </div>

</div>

<?php include 'includes/footer.php'; ?>