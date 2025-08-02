<?php 
include '../db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $db->prepare("INSERT INTO customers (kode_customer, nama_customer, alamat, kota, telepon, fax, pic, created_at) 
                          VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $_POST['kode_customer'],
        $_POST['nama_customer'],
        $_POST['alamat'],
        $_POST['kota'],
        $_POST['telepon'],
        $_POST['fax'],
        $_POST['pic'],
        date('Y-m-d H:i:s')
    ]);
    header("Location: index.php");
    exit;
}

include '../header.php'; 
?>

<div class="mx-4 card mt-5">
    <div class="card-header text-body-secondary">
        <h4><i class="bi bi-file-earmark-text"></i> Form Customer</h4>
    </div>
    <form method="post">
        <div class="card-body">
            <div class="row">
                <div class="col-lg-6 mb-2">
                    <label class="form-label">Kode Customer<sup class="text-danger">*</sup></label>
                    <input type="text" class="form-control" placeholder="Kode Customer" name="kode_customer" required>
                </div>
                <div class="col-lg-6 mb-2">
                    <label class="form-label">Nama Customer<sup class="text-danger">*</sup></label>
                    <input type="text" class="form-control" placeholder="Nama Customer" name="nama_customer" required>
                </div>
                <div class="col-lg-6 mb-2">
                    <label class="form-label">Kota<sup class="text-danger">*</sup></label>
                    <input type="text" class="form-control" placeholder="Kota" name="kota">
                </div>
                <div class="col-lg-6 mb-2">
                    <label class="form-label">Alamat<sup class="text-danger">*</sup></label>
                    <input type="text" class="form-control" placeholder="Alamat" name="alamat">
                </div>
                <div class="col-lg-6 mb-2">
                    <label class="form-label">Telepon<sup class="text-danger">*</sup></label>
                    <input type="text" class="form-control" placeholder="Telepon" name="telepon">
                </div>
                <div class="col-lg-6 mb-2">
                    <label class="form-label">Fax<sup class="text-danger">*</sup></label>
                    <input type="text" class="form-control" placeholder="Fax" name="fax">
                </div>
                <div class="col-lg-6 mb-2">
                    <label class="form-label">PIC<sup class="text-danger">*</sup></label>
                    <input type="text" class="form-control" placeholder="PIC" name="pic">
                </div>
            </div>
        </div>
        <div class="card-footer text-body-secondary">
            <button class="btn btn-md btn-primary" type="submit">Simpan</button>
            <a href="index.php" class="btn btn-md btn-warning">Kembali</a>
        </div>
    </form>
</div>

<?php include '../footer.php'; ?>
