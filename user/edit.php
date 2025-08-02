<?php
    include '../db.php'; 

    $id = $_GET['id'];

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $update = $db->prepare("UPDATE users SET nama = ?, email = ?, role = ?, password = ? WHERE id = ?");
        $update->execute([
            $_POST['nama'],
            $_POST['email'],
            $_POST['role'],
            $_POST['password'] ? md5($_POST['password']) : $user['password'],
            $id
        ]);
        header("Location: index.php");
        exit;
    }

    include '../header.php';

    $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$id]);
    $user = $stmt->fetch();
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
                    <input type="text" class="form-control" value="<?= $user['nama'] ?>" name="nama" placeholder="Nama">
                </div>
                <div class="col-lg-6 mb-2 mt-2">
                    <label class="form-label">Email<sup class="text-danger">*</sup></label>
                    <input type="email" class="form-control" value="<?= $user['email'] ?>" name="email" placeholder="email">
                </div>
                <div class="col-lg-6 mb-2 mt-2">
                    <label class="form-label">Role<sup class="text-danger">*</sup></label>
                    <select name="role" id="role" class="form-select">
                        <option value="Admin" <?= ($user['role'] == 'Admin') ? 'selected' : '' ?>>Admin</option>
                        <option value="Umum" <?= ($user['role'] == 'Umum') ? 'selected' : '' ?>>Umum</option>
                    </select>
                </div>
                <div class="col-lg-6 mb-2 mt-2">
                    <label class="form-label">Password<sup class="text-danger">*</sup></label>
                    <input type="password" class="form-control" value="" name="password" placeholder="Password">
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
