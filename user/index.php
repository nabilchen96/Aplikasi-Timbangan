<?php 
    include '../db.php';
    include '../header.php'; 
?>
<h3 class="mx-4 mt-5">
    Data User
</h3>
<div class="mx-4 card mt-4">
    <div class="card-body">
        <a class="btn btn-md btn-primary mb-3" href="create.php">
            <i class="bi bi-file-earmark-text"></i> Tambah
        </a>
        <table id="example" class="table table-bordered table-striped">
            <thead class="bg-info text-white">
                <tr>
                    <th class="text-center" width="5%">No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th class="text-left">Tanggal Dibuat</th>
                    <th></th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $no = 1;
                    $stmt = $db->query("SELECT * FROM users");
                    foreach ($stmt as $row) {
                ?>
                <tr>
                    <td class="text-center"><?php echo $no++; ?></td>
                    <td><?php echo $row['nama']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td><?php echo $row['role']; ?></td>
                    <td class="text-left"><?php echo $row['created_at']; ?></td>
                    <td class="text-center">
                        <a href=edit.php?id=<?php echo $row['id']; ?>>
                            <i style="font-size: 1.5rem;" class="text-success bi bi-ui-checks-grid"></i>
                        </a>
                    </td>
                    <td class="text-center">
                        <a href=delete.php?id=<?php echo $row['id']; ?>>
                            <i style="font-size: 1.5rem;" class="text-danger bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
<?php include '../footer.php'; ?>
        