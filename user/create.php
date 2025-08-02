<?php
    include '../db.php';

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $stmt = $db->prepare("INSERT INTO users (nama, email, role, password, created_at) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $_POST['nama'],
            $_POST['email'],
            $_POST['role'],
            md5($_POST['password']),
            date('Y-m-d H:i:s')
        ]);
        header("Location: index.php");
        exit;
    }

    include '../header.php'; 
?>
<div class="mx-4 card mt-5">
    <div class="card-header text-body-secondary">
        <h4> <i class="bi bi-file-earmark-text"></i> Form User </h4>
    </div>
    <form method="post">
        <div class="card-body">
            <div class="row">
                <div class="col-lg-6 mb-2 mt-2">
                    <label class="form-label">Nama<sup class="text-danger">*</sup></label>
                    <input type="text" class="form-control" name="nama" placeholder="Nama">
                </div>
                <div class="col-lg-6 mb-2 mt-2">
                    <label class="form-label">Email<sup class="text-danger">*</sup></label>
                    <input type="email" class="form-control" name="email" placeholder="email">
                </div>
                <div class="col-lg-6 mb-2 mt-2">
                    <label class="form-label">Role<sup class="text-danger">*</sup></label>
                    <select name="role" id="role" class="form-select">
                        <option>Super Admin</option>
                        <option>Umum</option>
                    </select>
                </div>
                <div class="col-lg-6 mb-2 mt-2">
                    <label class="form-label">Password<sup class="text-danger">*</sup></label>
                    <input type="password" class="form-control" name="password" placeholder="Password">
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
