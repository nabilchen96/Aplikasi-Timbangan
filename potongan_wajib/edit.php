<?php 
include '../db.php';

$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $update = $db->prepare("UPDATE potongan_wajibs SET potongan = ? WHERE id = ?");
    $update->execute([
        $_POST['potongan'],
        $id
    ]);
    header("Location: index.php");
    exit;
}

include '../header.php'; 

$stmt = $db->prepare("SELECT * FROM potongan_wajibs WHERE id = ?");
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
                <div class="col-lg-12 mb-2 mt-2">
                    <label class="form-label">Jumlah Potongan (%)<sup class="text-danger">*</sup></label>
                    <input type="number" class="form-control" name="potongan" value="<?= $data['potongan']; ?>" required placeholder="Jumlah Potongan Dalam Persen">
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
