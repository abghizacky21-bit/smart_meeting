<?php
include '../../config/database.php';
include '../../includes/header.php';

/* SIMPAN DATA */

if(isset($_POST['simpan'])){

    $id_ruangan   = $_POST['id_ruangan'];
    $id_karyawan  = $_POST['id_karyawan'];

    // GANTI jadi tanggal_rapat
    $tanggal_rapat = $_POST['tanggal_rapat'];

    $jam_mulai    = $_POST['jam_mulai'];
    $jam_selesai  = $_POST['jam_selesai'];

    $agenda       = $_POST['agenda'];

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

        $cek = mysqli_query($conn,

        "SELECT
            t_booking.*,
            m_karyawan.divisi

        FROM t_booking

        JOIN m_karyawan
        ON t_booking.id_karyawan =
        m_karyawan.id_karyawan

        WHERE
        t_booking.id_ruangan='$id_ruangan'

        AND
        t_booking.tanggal_rapat='$tanggal_rapat'

        AND
        (
            t_booking.jam_mulai < '$jam_selesai'
            AND
            t_booking.jam_selesai > '$jam_mulai'
        )
        ");

        if(mysqli_num_rows($cek) > 0){

            $bentrok =
            mysqli_fetch_assoc($cek);

            echo "
            <div class='alert alert-danger'>

                Maaf, ruangan sudah digunakan
                oleh Divisi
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
            (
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
                | INSERT DATA
                |--------------------------------------------------------------------------
                */

                mysqli_query($conn,

                "INSERT INTO t_booking
                (
                    id_ruangan,
                    id_karyawan,
                    tanggal_rapat,
                    jam_mulai,
                    jam_selesai,
                    agenda
                )

                VALUES
                (
                    '$id_ruangan',
                    '$id_karyawan',
                    '$tanggal_rapat',
                    '$jam_mulai',
                    '$jam_selesai',
                    '$agenda'
                )
                ");

                echo "
                <script>
                    alert('Booking berhasil ditambahkan');
                    window.location='index.php';
                </script>
                ";
            }
        }
    }
}

/* DATA RUANGAN */

$ruangan = mysqli_query($conn,
"SELECT * FROM m_ruangan");

/* DATA KARYAWAN */

$karyawan = mysqli_query($conn,
"SELECT * FROM m_karyawan");
?>

<div class="card p-4 shadow-sm border-0">

    <h2 class="mb-4 fw-bold">
        Tambah Booking Meeting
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
            required>

                <option value="">
                    -- Pilih Ruangan --
                </option>

                <?php while($r = mysqli_fetch_assoc($ruangan)) : ?>

                    <option
                    value="<?= $r['id_ruangan'] ?>">

                        <?= $r['nama_ruangan'] ?>

                    </option>

                <?php endwhile; ?>

            </select>

        </div>

        <!-- KARYAWAN -->

        <div class="mb-3">

            <label class="form-label fw-semibold">
                Nama Peminjam
            </label>

            <select
            name="id_karyawan"
            id="id_karyawan"
            class="form-select"
            required>

                <option value="">
                    -- Pilih Karyawan --
                </option>

                <?php while($k = mysqli_fetch_assoc($karyawan)) : ?>

                    <option
                    value="<?= $k['id_karyawan'] ?>"
                    data-divisi="<?= $k['divisi'] ?>">

                        <?= $k['nama_karyawan'] ?>

                    </option>

                <?php endwhile; ?>

            </select>

        </div>

        <!-- DIVISI -->

        <div class="mb-3">

            <label class="form-label fw-semibold">
                Divisi
            </label>

            <input
            type="text"
            id="divisi"
            class="form-control"
            placeholder="Divisi otomatis tampil"
            disabled>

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
            required>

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
                    required>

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
                    required>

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
            required></textarea>

        </div>

        <!-- BUTTON -->

        <div class="d-flex gap-2">

            <button
            type="submit"
            name="simpan"
            class="btn btn-primary">

                Simpan Booking

            </button>

            <a href="index.php"
            class="btn btn-secondary">

                Kembali

            </a>

        </div>

    </form>

</div>

<!-- AUTO DIVISI -->

<script>

const karyawan =
document.getElementById('id_karyawan');

const divisi =
document.getElementById('divisi');

karyawan.addEventListener('change', function(){

    const selected =
    this.options[this.selectedIndex];

    divisi.value =
    selected.getAttribute('data-divisi');

});

</script>

<?php include '../../includes/footer.php'; ?>