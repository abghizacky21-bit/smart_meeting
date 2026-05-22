<?php
include '../../config/database.php';
include '../../includes/header.php';

if(isset($_POST['simpan'])){

    $nama_ruangan = $_POST['nama_ruangan'];
    $kapasitas = $_POST['kapasitas'];
    $fasilitas = $_POST['fasilitas'];

    if($kapasitas > 10){

        echo "
        <div class='alert alert-danger'>
            Kapasitas maksimal 10 orang!
        </div>
        ";

    } else {

        $cek = mysqli_query($conn,
        "SELECT * FROM m_ruangan
        WHERE nama_ruangan='$nama_ruangan'");

        if(mysqli_num_rows($cek) > 0){

            echo "
            <div class='alert alert-danger'>
                Nama ruangan sudah ada!
            </div>
            ";

        } else {

            mysqli_query($conn,
            "INSERT INTO m_ruangan
            (
                nama_ruangan,
                kapasitas,
                fasilitas
            )

            VALUES
            (
                '$nama_ruangan',
                '$kapasitas',
                '$fasilitas'
            )
            ");

            echo "
            <script>
                alert('Data berhasil ditambahkan');
                window.location='index.php';
            </script>
            ";
        }
    }
}
?>

<div class="card p-4 shadow-sm border-0">

    <h2 class="mb-4 fw-bold">
        Tambah Ruangan
    </h2>

    <form method="POST">

        <div class="mb-3">

            <label class="form-label">
                Nama Ruangan
            </label>

            <input
                type="text"
                name="nama_ruangan"
                class="form-control"
                required
            >

        </div>

        <div class="mb-3">

            <label class="form-label">
                Kapasitas
            </label>

            <input
                type="number"
                name="kapasitas"
                class="form-control"
                min="1"
                max="10"
                required
            >

            <small class="text-muted">
                Maksimal 10 orang
            </small>

        </div>

        <div class="mb-3">

            <label class="form-label">
                Fasilitas
            </label>

            <textarea
                name="fasilitas"
                class="form-control"
                rows="4"
            ></textarea>

        </div>

        <button
            type="submit"
            name="simpan"
            class="btn btn-primary">

            Simpan

        </button>

        <a href="index.php"
        class="btn btn-secondary">

            Kembali

        </a>

    </form>

</div>

<?php include '../../includes/footer.php'; ?>