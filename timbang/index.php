<?php 
include '../header.php'; 
include '../db.php';
?>
<h3 class="px-4 mt-5">Data Penimbangan</h3>

<div class="px-4 table-responsive">
    <div class="card mt-4">
        <div class="card-body">
            <a class="btn btn-md btn-primary mb-3" href="create.php">
                <i class="bi bi-file-earmark-text"></i> Timbang I
            </a>
            <table id="example" class="table table-bordered table-striped">
                <thead class="bg-info text-white">
                    <tr>
                        <th colspan=9 class="text-center">DATA KENDARAAN BELUM KELUAR</th>
                    </tr>
                    <tr>
                        <th class="text-center" width="5%">No</th>
                        <th>No. Slip</th>
                        <th>No. Kendaraan</th>
                        <th>Barang</th>
                        <th>Customer</th>
                        <th class="text-left">Timbang I</th>
                        <th>Supir</th>
                        <th></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $no = 1;
                        $stmt = $db->query("
                            SELECT p.*, b.barang, c.nama_customer 
                            FROM penimbangan p
                            JOIN barangs b ON p.barang_id = b.id
                            JOIN customers c ON p.customer_id = c.id
                            WHERE (p.berat2 IS NULL OR p.berat2 = '')
                            AND (p.tanggal2 IS NULL OR p.tanggal2 = '')
                            ORDER BY p.created_at DESC
                        ");
                        $stmt = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        foreach ($stmt as $row) {
                    ?>
                    <tr>
                        <td class="text-center">
                            <?= $no++; ?>
                        </td>
                        <td><?= $row['no_slip']; ?></td>
                        <td><?= $row['no_kendaraan']; ?></td>
                        <td><?= $row['barang']; ?></td>
                        <td><?= $row['nama_customer']; ?></td>
                        <td class="text-left"><?= $row['berat1']; ?> Kg</td>
                        <td><?= $row['nama_supir']; ?></td>
                        <td class="text-center">
                            <a class="btn btn-sm btn-success" href="timbang2.php?id=<?= $row['id']; ?>">
                                Timbang II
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
</div>

<?php include '../footer.php'; ?>
