<?php
include '../../config/database.php';
include '../../includes/header.php';

$id = $_GET['id'];

/*
|--------------------------------------------------------------------------
| AMBIL DATA BOOKING
|--------------------------------------------------------------------------
*/

$data = mysqli_query($conn,

"SELECT * FROM t_booking
WHERE id_booking='$id'");

$row = mysqli_fetch_assoc($data);

/*
|--------------------------------------------------------------------------
| AMBIL DATA DROPDOWN
|--------------------------------------------------------------------------
*/

$ruangan = mysqli_query($conn,
"SELECT * FROM m_ruangan");

$karyawan = mysqli_query($conn,
"SELECT * FROM m_karyawan");

/*
|--------------------------------------------------------------------------
| UPDATE BOOKING
|--------------------------------------------------------------------------
*/

if(isset($_POST['update'])){

    $id_karyawan = $_POST['id_karyawan'];
    $id_ruangan = $_POST['id_ruangan'];

    $tanggal_rapat = $_POST['tanggal_rapat'];

    $jam_mulai = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];

    $agenda = $_POST['agenda'];

    /*
    |--------------------------------------------------------------------------
    | VALIDASI JAM
    |--------------------------------------------------------------------------
    */

    if($jam_mulai >= $jam_selesai){

        echo "
        <div class='alert alert-danger'>
            Jam selesai harus lebih besar dari jam mulai!
        </div>
        ";

    } else {

        /*
        |--------------------------------------------------------------------------
        | VALIDASI BENTROK RUANGAN
        |--------------------------------------------------------------------------
        */

        $cek_ruangan = mysqli_query($conn,

        "SELECT
            t_booking.*,
            m_karyawan.divisi

        FROM t_booking

        JOIN m_karyawan
        ON t_booking.id_karyawan = m_karyawan.id_karyawan

        WHERE
        t_booking.id_ruangan='$id_ruangan'

        AND
        t_booking.tanggal_rapat='$tanggal_rapat'

        AND
        t_booking.id_booking != '$id'

        AND (

            t_booking.jam_mulai < '$jam_selesai'

            AND

            t_booking.jam_selesai > '$jam_mulai'

        )
        ");

        if(mysqli_num_rows($cek_ruangan) > 0){

            $bentrok =
            mysqli_fetch_assoc($cek_ruangan);

            echo "
            <div class='alert alert-danger'>

                Maaf, ruangan sudah digunakan
                oleh divisi
                <b>".$bentrok['divisi']."</b>

                untuk agenda
                <b>".$bentrok['agenda']."</b>

            </div>
            ";

        } else {

            /*
            |--------------------------------------------------------------------------
            | VALIDASI DOUBLE BOOKING USER
            |--------------------------------------------------------------------------
            */

            $cek_user = mysqli_query($conn,

            "SELECT * FROM t_booking

            WHERE
            id_karyawan='$id_karyawan'

            AND
            tanggal_rapat='$tanggal_rapat'

            AND
            id_booking != '$id'

            AND (

                jam_mulai < '$jam_selesai'

                AND

                jam_selesai > '$jam_mulai'

            )
            ");

            if(mysqli_num_rows($cek_user) > 0){

                echo "
                <div class='alert alert-danger'>

                    Karyawan sudah memiliki
                    booking di jam tersebut!

                </div>
                ";

            } else {

                /*
                |--------------------------------------------------------------------------
                | UPDATE DATA
                |--------------------------------------------------------------------------
                */

                mysqli_query($conn,

                "UPDATE t_booking SET

                id_karyawan='$id_karyawan',
                id_ruangan='$id_ruangan',
                tanggal_rapat='$tanggal_rapat',
                jam_mulai='$jam_mulai',
                jam_selesai='$jam_selesai',
                agenda='$agenda'

                WHERE id_booking='$id'
                ");

                echo "
                <script>
                    alert('Booking berhasil diupdate');
                    window.location='index.php';
                </script>
                ";
            }
        }
    }
}
?>

<div class="card p-4 shadow-sm border-0">

    <h2 class="mb-4 fw-bold">
        Edit Booking Meeting
    </h2>

    <form method="POST">

        <!-- RUANGAN -->

        <div class="mb-3">

            <label class="form-label fw-semibold">
                Nama Ruangan
            </label>

            <select
                name="id_ruangan"
                class="form-select"
                required
            >

            <?php while($r = mysqli_fetch_assoc($ruangan)) : ?>

                <option
                    value="<?= $r['id_ruangan'] ?>"

                    <?= ($r['id_ruangan']
                    == $row['id_ruangan'])
                    ? 'selected' : '' ?>
                >

                    <?= $r['nama_ruangan'] ?>

                </option>

            <?php endwhile; ?>

            </select>

        </div>

        <!-- KARYAWAN -->

        <div class="mb-3">

            <label class="form-label fw-semibold">
                Nama Karyawan
            </label>

            <select
                name="id_karyawan"
                class="form-select"
                required
            >

            <?php while($k = mysqli_fetch_assoc($karyawan)) : ?>

                <option
                    value="<?= $k['id_karyawan'] ?>"

                    <?= ($k['id_karyawan']
                    == $row['id_karyawan'])
                    ? 'selected' : '' ?>
                >

                    <?= $k['nama_karyawan'] ?>
                    -
                    <?= $k['divisi'] ?>

                </option>

            <?php endwhile; ?>

            </select>

        </div>

        <!-- TANGGAL -->

        <div class="mb-3">

            <label class="form-label fw-semibold">
                Tanggal Meeting
            </label>

            <input
                type="date"
                name="tanggal_rapat"
                class="form-control"

                value="<?= $row['tanggal_rapat'] ?>"

                required
            >

        </div>

        <!-- JAM -->

        <div class="row">

            <div class="col-md-6">

                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Jam Mulai
                    </label>

                    <input
                        type="time"
                        name="jam_mulai"
                        class="form-control"

                        value="<?= $row['jam_mulai'] ?>"

                        required
                    >

                </div>

            </div>

            <div class="col-md-6">

                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Jam Selesai
                    </label>

                    <input
                        type="time"
                        name="jam_selesai"
                        class="form-control"

                        value="<?= $row['jam_selesai'] ?>"

                        required
                    >

                </div>

            </div>

        </div>

        <!-- AGENDA -->

        <div class="mb-4">

            <label class="form-label fw-semibold">
                Agenda Meeting
            </label>

            <textarea
                name="agenda"
                class="form-control"
                rows="4"
                required
            ><?= $row['agenda'] ?></textarea>

        </div>

        <!-- BUTTON -->

        <div class="d-flex gap-2">

            <button
                type="submit"
                name="update"
                class="btn btn-warning"
            >
                Update Booking
            </button>

            <a href="index.php"
            class="btn btn-secondary">

                Kembali

            </a>

        </div>

    </form>

</div>

<?php include '../../includes/footer.php'; ?>