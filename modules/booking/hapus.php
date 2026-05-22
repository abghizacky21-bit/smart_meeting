<?php
include '../../config/database.php';

$id = $_GET['id'];

if(isset($_POST['hapus'])){

    $kode = $_POST['kode'];

    if($kode == "HAPUS"){

        mysqli_query($conn,
        "DELETE FROM t_booking
        WHERE id_booking='$id'");

        mysqli_query($conn,
        "INSERT INTO t_log_aktivitas
        (aktivitas)

        VALUES

        ('Menghapus data booking ID $id')
        ");

        echo "
        <script>
            alert('Data berhasil dihapus');
            window.location='index.php';
        </script>
        ";

    } else {

        echo "
        <script>
            alert('Kode salah!');
        </script>
        ";
    }
}
?>

<div class="container mt-5">

    <div class="card p-4 shadow-sm">

        <h3 class="mb-3 text-danger">
            Konfirmasi Hapus
        </h3>

        <form method="POST">

            <label>
                Ketik <b>HAPUS</b>
                untuk menghapus data
            </label>

            <input
            type="text"
            name="kode"
            class="form-control my-3"
            required>

            <button
            type="submit"
            name="hapus"
            class="btn btn-danger">

                Hapus Data

            </button>

            <a href="index.php"
            class="btn btn-secondary">

                Batal

            </a>

        </form>

    </div>

</div>