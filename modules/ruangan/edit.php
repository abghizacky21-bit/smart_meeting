<?php
include '../../config/database.php';
include '../../includes/header.php';

$id = $_GET['id'];

$data = mysqli_query($conn,
"SELECT * FROM m_ruangan
WHERE id_ruangan='$id'");

$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

    $nama_ruangan = $_POST['nama_ruangan'];
    $kapasitas = $_POST['kapasitas'];
    $fasilitas = $_POST['fasilitas'];

    // VALIDASI DOUBLE NAMA
    $cek = mysqli_query($conn,
    "SELECT * FROM m_ruangan

    WHERE nama_ruangan='$nama_ruangan'
    AND id_ruangan != '$id'
    ");

    if(mysqli_num_rows($cek) > 0){

        echo "
        <div class='alert alert-danger'>
            Nama ruangan sudah digunakan!
        </div>
        ";

    } else {

        mysqli_query($conn,
        "UPDATE m_ruangan SET

        nama_ruangan='$nama_ruangan',
        kapasitas='$kapasitas',
        fasilitas='$fasilitas'

        WHERE id_ruangan='$id'
        ");

        echo "
        <script>
            alert('Data berhasil diupdate');
            window.location='index.php';
        </script>
        ";
    }
}
?>

<h2 class="mb-4">Edit Ruangan</h2>

<form method="POST">

    <div class="mb-3">
        <label>Nama Ruangan</label>

        <input
            type="text"
            name="nama_ruangan"
            class="form-control"
            value="<?= $row['nama_ruangan'] ?>"
            required
        >
    </div>

    <div class="mb-3">
        <label>Kapasitas</label>

        <input
            type="number"
            name="kapasitas"
            class="form-control"
            value="<?= $row['kapasitas'] ?>"
            required
        >
    </div>

    <div class="mb-3">
        <label>Fasilitas</label>

        <textarea
            name="fasilitas"
            class="form-control"
        ><?= $row['fasilitas'] ?></textarea>
    </div>

    <button
        type="submit"
        name="update"
        class="btn btn-warning"
    >
        Update
    </button>

    <a href="index.php" class="btn btn-secondary">
        Kembali
    </a>

</form>

<?php include '../../includes/footer.php'; ?>