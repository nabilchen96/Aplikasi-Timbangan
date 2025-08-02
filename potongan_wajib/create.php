<?php 
include '../db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $db->prepare("INSERT INTO potongan_wajibs (potongan, created_at) VALUES (?, ?)");
    $stmt->execute([
        $_POST['potongan'],
        date('Y-m-d H:i:s')
    ]);
    header("Location: index.php");
    exit;
}

include '../header.php'; 
?>

<div class="mx-4 card mt-5">
    <div class="card-header text-body-secondary">
        <h4><i class="bi bi-file-earmark-text"></i> Form Potongan</h4>
    </div>
    <form method="post">
        <div class="card-body">
            <div class="row">
                <div class="col-lg-12 mb-2 mt-2">
                    <label class="form-label">Jumlah Potongan (%)<sup class="text-danger">*</sup></label>
                    <input type="number" class="form-control" name="potongan" required placeholder="Jumlah Potongan Dalam Persen">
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
