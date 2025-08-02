<?php
    include '../db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $logoFileName = null;

    if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {
        $uploadDir = '../uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        $ext = pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);
        $logoFileName = uniqid('logo_') . '.' . $ext;
        move_uploaded_file($_FILES['logo']['tmp_name'], $uploadDir . $logoFileName);
    }

    $stmt = $db->prepare("INSERT INTO perusahaans 
        (perusahaan, alamat, kota, telp, status, created_at, logo) 
        VALUES (?, ?, ?, ?, ?, ?, ?)");
        
    $stmt->execute([
        $_POST['perusahaan'],
        $_POST['alamat'],
        $_POST['kota'],
        $_POST['telp'],
        'Aktif',
        date('Y-m-d H:i:s'),
        $logoFileName
    ]);

    header("Location: index.php");
    exit;
}

include '../header.php'; 
?>
<div class="mx-4 card mt-5">
    <div class="card-header text-body-secondary">
        <h4> <i class="bi bi-file-earmark-text"></i> Form Perusahaan </h4>
    </div>
    <form method="post" enctype="multipart/form-data">
        <div class="card-body">
            <div class="row">
                <div class="col-lg-6 mb-2 mt-2">
                    <label class="form-label">Nama Perusahaan<sup class="text-danger">*</sup></label>
                    <input type="text" class="form-control" name="perusahaan" placeholder="Perusahaan">
                </div>
                <div class="col-lg-6 mb-2 mt-2">
                    <label class="form-label">Kota<sup class="text-danger">*</sup></label>
                    <input type="text" class="form-control" name="kota" placeholder="Kota">
                </div>
                <div class="col-lg-6 mb-2 mt-2">
                    <label class="form-label">No. Telepon<sup class="text-danger">*</sup></label>
                    <input type="text" class="form-control" name="telp" placeholder="Nomor Telepon">
                </div>
                <div class="col-lg-6 mb-2 mt-2">
                    <label class="form-label">Logo Perusahaan</label>
                    <input type="file" name="logo" class="form-control">
                </div>
                <div class="col-lg-6 mb-2 mt-2">
                    <label class="form-label">Alamat<sup class="text-danger">*</sup></label>
                    <textarea name="alamat" rows=5 id="alamat" class="form-control" placeholder="Alamat"></textarea>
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
