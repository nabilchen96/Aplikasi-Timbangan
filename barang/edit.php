<?php 
include '../db.php';

$id = $_GET['id'];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $update = $db->prepare("UPDATE barangs SET kode_barang = ?, barang = ?, harga = ? WHERE id = ?");
    $update->execute([
        $_POST['kode_barang'],
        $_POST['barang'],
        $_POST['harga'],
        $id
    ]);
    // Redirect sebelum HTML keluar
    header("Location: index.php");
    exit;
}

// Include header setelah kemungkinan header() dipanggil
include '../header.php'; 

$stmt = $db->prepare("SELECT * FROM barangs WHERE id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch();
?>


<div class="mx-4 card mt-5">
    <div class="card-header text-body-secondary">
        <h4><i class="bi bi-file-earmark-text"></i> Edit Barang</h4>
    </div>
    <form method="post">
        <div class="card-body">
            <div class="row">
                <div class="col-lg-6 mb-2 mt-2">
                    <label class="form-label">Kode Barang<sup class="text-danger">*</sup></label>
                    <input type="text" class="form-control" name="kode_barang" value="<?= $data['kode_barang'] ?>" required>
                </div>
                <div class="col-lg-6 mb-2 mt-2">
                    <label class="form-label">Nama Barang<sup class="text-danger">*</sup></label>
                    <input type="text" class="form-control" name="barang" value="<?= $data['barang'] ?>" required>
                </div>
                <div class="col-lg-6 mb-2 mt-2">
                    <label class="form-label">Harga Barang<sup class="text-danger">*</sup></label>
                    <input type="number" class="form-control" name="harga" value="<?= $data['harga'] ?>" required placeholder="Harga Barang">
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
