<?php
    include '../db.php';

    $id = $_GET['id'];

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $update = $db->prepare("UPDATE perusahaans SET perusahaan = ?, alamat = ?, kota = ?, telp = ? WHERE id = ?");
        $update->execute([
            $_POST['perusahaan'],
            $_POST['alamat'],
            $_POST['kota'],
            $_POST['telp'],
            $id
        ]);
        header("Location: index.php");
        exit;
    }

    include '../header.php'; 

    $stmt = $db->prepare("SELECT * FROM perusahaans WHERE id = ?");
    $stmt->execute([$id]);
    $user = $stmt->fetch();
?>
<div class="mx-4 card mt-5">
    <div class="card-header text-body-secondary">
        <h4> <i class="bi bi-file-earmark-text"></i> Form Perusahaan </h4>
    </div>
    <form method="post">
        <div class="card-body">
            <div class="row">
                <div class="col-lg-6 mb-2 mt-2">
                    <label class="form-label">Nama Perusahaan<sup class="text-danger">*</sup></label>
                    <input type="text" class="form-control" value="<?= $user['perusahaan'] ?>" name="perusahaan" placeholder="Perusahaan">
                </div>
                <div class="col-lg-6 mb-2 mt-2">
                    <label class="form-label">Kota<sup class="text-danger">*</sup></label>
                    <input type="text" class="form-control" value="<?= $user['kota'] ?>" name="kota" placeholder="Kota">
                </div>
                <div class="col-lg-6 mb-2 mt-2">
                    <label class="form-label">No. Telepon<sup class="text-danger">*</sup></label>
                    <input type="text" class="form-control" name="telp" value="<?= $user['telp'] ?>" placeholder="Nomor Telepon">
                </div>
                <div class="col-lg-6 mb-2 mt-2">
                    <label class="form-label">Alamat<sup class="text-danger">*</sup></label>
                    <textarea name="alamat" rows=5 id="alamat" class="form-control" placeholder="Alamat"><?= $user['alamat'] ?></textarea>
                </div>
            </div>
        </div>
        <div class="card-footer text-body-secondary">
            <div class="col-lg-12">
                <button class="btn btn-md btn-primary" type="submit">Simpan</button>
                <a href="index.php" class="btn btn-md btn-warning">Kembali</a>
            </div>
        </div>
    </form>
</div>

<?php include '../footer.php'; ?>
