<?php  
include '../db.php';

$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $db->prepare("UPDATE customers 
                          SET kode_customer = ?, nama_customer = ?, alamat = ?, kota = ?, telepon = ?, fax = ?, pic = ? 
                          WHERE id = ?");
    $stmt->execute([
        $_POST['kode_customer'],
        $_POST['nama_customer'],
        $_POST['alamat'],
        $_POST['kota'],
        $_POST['telepon'],
        $_POST['fax'],
        $_POST['pic'],
        $id
    ]);
    header("Location: index.php");
    exit;
}

include '../header.php';

$stmt = $db->prepare("SELECT * FROM customers WHERE id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch();
?>

<div class="mx-4 card mt-5">
    <div class="card-header text-body-secondary">
        <h4><i class="bi bi-file-earmark-text"></i> Edit Customer</h4>
    </div>
    <form method="post">
        <div class="card-body">
            <div class="row">
                <div class="col-lg-6 mb-2">
                    <label class="form-label">Kode Customer<sup class="text-danger">*</sup></label>
                    <input type="text" class="form-control" name="kode_customer" value="<?= $data['kode_customer'] ?>" required>
                </div>
                <div class="col-lg-6 mb-2">
                    <label class="form-label">Nama Customer<sup class="text-danger">*</sup></label>
                    <input type="text" class="form-control" name="nama_customer" value="<?= $data['nama_customer'] ?>" required>
                </div>
                <div class="col-lg-6 mb-2">
                    <label class="form-label">Kota<sup class="text-danger">*</sup></label>
                    <input type="text" class="form-control" name="kota" value="<?= $data['kota'] ?>">
                </div>
                <div class="col-lg-6 mb-2">
                    <label class="form-label">Alamat<sup class="text-danger">*</sup></label>
                    <input type="text" class="form-control" name="alamat" value="<?= $data['alamat'] ?>">
                </div>
                <div class="col-lg-6 mb-2">
                    <label class="form-label">Telepon<sup class="text-danger">*</sup></label>
                    <input type="text" class="form-control" name="telepon" value="<?= $data['telepon'] ?>">
                </div>
                <div class="col-lg-6 mb-2">
                    <label class="form-label">Fax<sup class="text-danger">*</sup></label>
                    <input type="text" class="form-control" name="fax" value="<?= $data['fax'] ?>">
                </div>
                <div class="col-lg-6 mb-2">
                    <label class="form-label">PIC<sup class="text-danger">*</sup></label>
                    <input type="text" class="form-control" name="pic" value="<?= $data['pic'] ?>">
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
