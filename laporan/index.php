<?php 
include '../header.php'; 
include '../db.php';

// Konfigurasi pagination
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page > 1) ? ($page * $limit) - $limit : 0;

// Siapkan WHERE clause dan parameter binding
$where = [];
$params = [];

if (!empty($_GET['start_date'])) {
    $where[] = "DATE(p.tanggal1) >= :start_date";
    $params[':start_date'] = $_GET['start_date'];
}

if (!empty($_GET['end_date'])) {
    $where[] = "DATE(p.tanggal1) <= :end_date";
    $params[':end_date'] = $_GET['end_date'];
}

if (!empty($_GET['customer_id'])) {
    $where[] = "p.customer_id = :customer_id";
    $params[':customer_id'] = $_GET['customer_id'];
}

if (!empty($_GET['nama_supir'])) {
    $where[] = "p.nama_supir LIKE :nama_supir";
    $params[':nama_supir'] = '%' . $_GET['nama_supir'] . '%';
}

$whereSql = $where ? "WHERE " . implode(" AND ", $where) : "";

// Hitung total data
$totalStmt = $db->prepare("
    SELECT COUNT(*) 
    FROM penimbangan p
    JOIN barangs b ON p.barang_id = b.id
    JOIN customers c ON p.customer_id = c.id
    $whereSql
");
$totalStmt->execute($params);
$total = $totalStmt->fetchColumn();
$pages = ceil($total / $limit);

// Ambil data sesuai halaman dan filter
$query = "
    SELECT p.*, b.barang, c.nama_customer, u.nama
    FROM penimbangan p
    JOIN barangs b ON p.barang_id = b.id
    JOIN customers c ON p.customer_id = c.id
    LEFT JOIN users u on p.id_user = u.id
    $whereSql
    ORDER BY p.created_at DESC
    LIMIT :start, :limit
";
$stmt = $db->prepare($query);

foreach ($params as $key => $val) {
    $stmt->bindValue($key, $val);
}
$stmt->bindValue(':start', $start, PDO::PARAM_INT);
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->execute();
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
    th, td {
        white-space: nowrap;
    }
    .pagination {
        justify-content: flex-end;
        margin: 0;
    }
</style>

<h3 class="mx-4 mt-4">Laporan Penimbangan</h3>

<div class="mx-4 card mt-3">
        <div class="card-body">
            <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <form method="GET" class="row g-3 mb-3">
            <div class="col-md-3">
                <label>Tanggal Awal</label>
                <input type="date" name="start_date" value="<?= $_GET['start_date'] ?? '' ?>" class="form-control">
            </div>
            <div class="col-md-3">
                <label>Tanggal Akhir</label>
                <input type="date" name="end_date" value="<?= $_GET['end_date'] ?? '' ?>" class="form-control">
            </div>
            <div class="col-md-3">
                <label>Customer</label>
                <select name="customer_id" class="form-select">
                    <option value="">-- Semua Customer --</option>
                    <?php 
                    $customers = $db->query("SELECT id, nama_customer FROM customers")->fetchAll(PDO::FETCH_ASSOC);
                    foreach ($customers as $c) {
                        $selected = ($_GET['customer_id'] ?? '') == $c['id'] ? 'selected' : '';
                        echo "<option value='{$c['id']}' $selected>{$c['nama_customer']}</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-3">
                <label>Nama Supir</label>
                <input type="text" name="nama_supir" value="<?= $_GET['nama_supir'] ?? '' ?>" class="form-control" placeholder="Contoh: a">
            </div>
            <div class="col-md-3">
                <div>
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <a href="index.php" class="btn btn-secondary">Reset</a>
                    <a href="export_excel.php?start_date=<?= $_GET['start_date'] ?? '' ?>&end_date=<?= $_GET['end_date'] ?? '' ?>&customer_id=<?= $_GET['customer_id'] ?? '' ?>&nama_supir=<?= $_GET['nama_supir'] ?? '' ?>" class="btn btn-success">
                        Export ke Excel
                    </a>

                </div>
            </div>
        </form>
        <hr>
        <div class="table-responsive">
            <table class="text-center table table-bordered table-striped">
                <thead class="bg-info text-white">
                    <tr>
                        <th class="text-center" width="5%">No</th>
                        <th>Print</th>
                        <th>Hapus</th>
                        <th>No. Slip</th>
                        <th>No. Kendaraan</th>
                        <th>Barang</th>
                        <th>Customer</th>
                        <th>No. DO/PO</th>
                        <th>Supir</th>
                        <th>Status</th>
                        <th>Berat Timbang I</th>
                        <th>Waktu Timbang I</th>
                        <th>Berat Timbang II</th>
                        <th>Waktu Timbang II</th>
                        <th>Bruto</th>
                        <th>P. Wajib</th>
                        <th>P. Basah</th>
                        <th>Netto</th>
                        <th>Harga Satuan</th>
                        <th>Harga Total</th>
                        <th>Operator</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = $start + 1;
                    foreach ($data as $row):
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <i style="font-size: 1.5rem;" class="bi bi-file-earmark-text text-danger"></i>
                        </td>
                        <td>
                            <a href="#"
                                onclick="konfirmasiHapus(<?= $row['id'] ?>)">
                                <i style="font-size: 1.5rem;" class="bi bi-trash text-danger"></i>
                            </a>
                        </td>
                        <td><?= @$row['no_slip']; ?></td>
                        <td><?= @$row['no_kendaraan']; ?></td>
                        <td><?= @$row['barang']; ?></td>
                        <td><?= @$row['nama_customer']; ?></td>
                        <td><?= @$row['nomor_do']; ?></td>
                        <td><?= @$row['nama_supir']; ?></td>
                        <td><?= @$row['status']; ?></td>
                        <td><?= @$row['berat1']; ?> Kg</td>
                        <td><?= (new DateTime(@$row['tanggal1']))->format('d-m-Y H:i') ?></td>
                        <td><?= @$row['berat2']; ?> Kg</td>
                        <td><?= (new DateTime(@$row['tanggal2']))->format('d-m-Y H:i') ?></td>
                        <td><?= @$row['bruto']; ?> Kg</td>
                        <td><?= @$row['potongan_wajib']; ?> Kg</td>
                        <td><?= @$row['potongan_basah']; ?> Kg</td>
                        <td>
                            <?= 
                                @$row['bruto'] - @$row['potongan_wajib'] - 
                                @$row['potongan_cong'] - @$row['potongan_basah'] - 
                                @$row['potongan_sampah']
                            ?> Kg
                        </td>
                        <td>Rp. <?= number_format(@$row['harga_satuan']) ?></td>
                        <td>Rp. <?= number_format(@$row['harga_total']); ?></td>
                        <td><?= @$row['nama']; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- PAGINATION -->
        <nav>
            <ul class="pagination">
                <?php for ($i = 1; $i <= $pages; $i++): ?>
                    <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i; ?>">
                            <?= $i; ?>
                        </a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    </div>
</div>
<!-- Modal konfirmasi password -->
<div class="modal fade" id="modalHapus" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" action="hapus.php">
      <input type="hidden" name="id" id="hapusId">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Konfirmasi Hapus Data</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <p>Masukkan password untuk menghapus data:</p>
          <input type="password" name="password" class="form-control" required>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-danger">Hapus</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        </div>
      </div>
    </form>
  </div>
</div>

<script>
function konfirmasiHapus(id) {
    document.getElementById('hapusId').value = id;
    var modal = new bootstrap.Modal(document.getElementById('modalHapus'));
    modal.show();
}
</script>


<?php include '../footer.php'; ?>
