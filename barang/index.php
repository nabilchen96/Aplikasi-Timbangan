<?php 
include '../header.php'; 
include '../db.php';
?>

<h3 class="mx-4 mt-5">Data Barang</h3>

<div class="mx-4 card mt-4">
    <div class="card-body">
        <a class="btn btn-md btn-primary mb-3" href="create.php">
            <i class="bi bi-file-earmark-text"></i> Tambah
        </a>
        <table id="example" class="table table-bordered table-striped">
            <thead class="bg-info text-white">
                <tr>
                    <th class="text-center" width="5%">No</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Harga Barang</th>
                    <th class="text-start">Tanggal Input</th>
                    <th></th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $no = 1;
                    $stmt = $db->query("SELECT * FROM barangs");
                    foreach ($stmt as $row) {
                ?>
                <tr>
                    <td class="text-center"><?= $no++; ?></td>
                    <td><?= $row['kode_barang']; ?></td>
                    <td><?= $row['barang']; ?></td>
                    <td><?= 'Rp. '.number_format($row['harga']); ?></td>
                    <td class="text-start"><?= $row['created_at']; ?></td>
                    <td class="text-center">
                        <a href="edit.php?id=<?= $row['id']; ?>">
                            <i style="font-size: 1.5rem;" class="text-success bi bi-ui-checks-grid"></i>
                        </a>
                    </td>
                    <td class="text-center">
                        <a href="delete.php?id=<?= $row['id']; ?>" onclick="return confirm('Hapus data ini?')">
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
