<?php 
include '../header.php'; 
include '../db.php';
?>

<h3 class="mx-4 mt-5">Data Potongan Wajib</h3>

<div class="mx-4 card mt-4">
    <div class="card-body">
        <?php
            $no = 1;
            $stmt = $db->query("SELECT * FROM potongan_wajibs");
            
            $jumlah = $db->query("SELECT COUNT(*) FROM potongan_wajibs");
            $jumlah = $jumlah->fetchColumn(); // Ambil hasil COUNT langsung
        ?>
        <?php if(@$jumlah == 0){ ?>
        <a class="btn btn-md btn-primary mb-3" href="create.php">
            <i class="bi bi-file-earmark-text"></i> Tambah
        </a>
        <?php } ?>
        <table id="example" class="table table-bordered table-striped">
            <thead class="bg-info text-white">
                <tr>
                    <th class="text-center" width="5%">No</th>
                    <th>Jenis Potongan</th>
                    <th class="text-start">Potongan</th>
                    <th width="5%"></th>
                    <th width="5%"></th>
                </tr>
            </thead>
            <tbody>
                <?php  foreach ($stmt as $row) { ?>
                <tr>
                    <td class="text-center"><?= $no++; ?></td>
                    <td>Potongan Wajib</td>
                    <td class="text-start"><?= $row['potongan']; ?></td>
                    <td class="text-center">
                        <a href=edit.php?id=<?php echo $row['id']; ?>>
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
