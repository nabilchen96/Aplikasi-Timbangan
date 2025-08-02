<?php 
    include '../header.php'; 
    include '../db.php';
?>
<h3 class="mx-4 mt-5">
    Data Perusahaan
</h3>
<div class="mx-4 card mt-4">
    <div class="card-body">
        <?php
            $no = 1;
            $stmt = $db->query("SELECT * FROM perusahaans");

            $jumlah = $db->query("SELECT COUNT(*) FROM perusahaans");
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
                    <th>Logo</th>
                    <th>Perusahaan</th>
                    <th class="text-start">No. Telp</th>
                    <th>Alamat</th>
                    <th>Kota</th>
                    <th></th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php
                    foreach ($stmt as $row) {
                ?>
                <tr>
                    <td class="text-center"><?php echo $no++; ?></td>
                    <td>
                        <img width="50px" src="../uploads/<?php echo $row['logo'];?>" alt="">
                    </td>
                    <td><?php echo $row['perusahaan']; ?></td>
                    <td class="text-start"><?php echo $row['telp']; ?></td>
                    <td><?php echo $row['alamat']; ?></td>
                    <td><?php echo $row['kota']; ?></td>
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
        