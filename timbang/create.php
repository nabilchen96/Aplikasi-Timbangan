<?php
include '../db.php';

// Ambil data barang & customer
$barang = $db->query("SELECT * FROM barangs")->fetchAll();
$customers = $db->query("SELECT * FROM customers")->fetchAll();

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Buat no_slip otomatis
    $tanggalHariIni = date('dmY');

    // Cek nomor urut terakhir untuk hari ini
    $last = $db->query("SELECT no_slip FROM penimbangan 
        WHERE no_slip LIKE '{$tanggalHariIni}-%' 
        ORDER BY no_slip DESC LIMIT 1")->fetch();

    if ($last) {
        // Ambil urutan terakhir dan tambahkan 1
        $lastNumber = (int) substr($last['no_slip'], -4);
        $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
    } else {
        $newNumber = '0001';
    }

    $no_slip = $tanggalHariIni . '-' . $newNumber;


    $stmt = $db->prepare("INSERT INTO penimbangan (
        no_slip, no_kendaraan, barang_id, customer_id, nomor_do, nama_supir,
        tanggal1, berat1, created_at, id_user
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->execute([
        // $_POST['no_slip'],
        $no_slip,
        $_POST['no_kendaraan'],
        $_POST['barang_id'],
        $_POST['customer_id'],
        $_POST['nomor_do'],
        $_POST['nama_supir'],
        $_POST['tanggal1'],
        $_POST['berat1'],
        date('Y-m-d H:i:s'),
        $_POST['id_user'] ?? header('Location: ../index.php')
    ]);

    header("Location: index.php");
    exit;
}

include '../header.php';
?>

<div class="mx-4 card mt-5">
    <div class="card-header">
        <h4><i class="bi bi-file-earmark-text"></i> Form Penimbangan I</h4>
    </div>
    <form method="post">
        <div class="card-body row">
            <div class="col-md-6 mb-2 mt-2">
                <label class="form-label">Operator<sup class="text-danger">*</sup></label>
                <input type="text" value="<?= $_SESSION['user']['nama']; ?>" readonly class="form-control" placeholder="Operator" required>
                <input type="hidden" value="<?= $_SESSION['user']['id']; ?>" name="id_user">
                <span>*Klik login jika nama operator tidak muncul <a href="../index.php">Login</a></span>
            </div>
            <div class="col-md-6 mb-2 mt-2">
                <label class="form-label">No Kendaraan<sup class="text-danger">*</sup></label>
                <input type="text" name="no_kendaraan" class="form-control" placeholder="No. Kendaraan" required>
            </div>
            <div class="col-md-6 mb-2 mt-2">
                <label class="form-label">Nama Barang<sup class="text-danger">*</sup></label>
                <select name="barang_id" class="form-select" required>
                    <?php foreach ($barang as $b): ?>
                        <option value="<?= $b['id'] ?>"><?= $b['barang'].' - Rp. '.number_format($b['harga']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6 mb-2 mt-2">
                <label class="form-label">Nama Customer<sup class="text-danger">*</sup></label>
                <select name="customer_id" class="form-select" required>
                    <?php foreach ($customers as $c): ?>
                        <option value="<?= $c['id'] ?>"><?= $c['nama_customer'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6 mb-2 mt-2">
                <label class="form-label">Nomor DO/PO<sup class="text-danger">*</sup></label>
                <input type="text" name="nomor_do" placeholder="No. DO/PO" required class="form-control">
            </div>
            <div class="col-md-6 mb-2 mt-2">
                <label class="form-label">Nama Supir<sup class="text-danger">*</sup></label>
                <input type="text" name="nama_supir" placeholder="Nama Supir" required class="form-control">
            </div>
            <div class="col-md-6 mb-2 mt-2">
                <label class="form-label">Tanggal & Jam Timbang I<sup class="text-danger">*</sup></label>
                <input type="datetime-local" value="<?= date('Y-m-d\TH:i'); ?>" readonly name="tanggal1" required class="form-control">
            </div>
            <div class="col-md-6 mb-2 mt-2">
                <label class="form-label">Berat Timbang I (kg)<sup class="text-danger">*</sup></label>
                <div class="input-group mb-3">
                    <input type="number" class="form-control" placeholder="0" name="berat1" required>
                    <span class="input-group-text" id="basic-addon2">Kg</span>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <button class="btn btn-primary">Simpan</button>
            <a href="index.php" class="btn btn-warning">Kembali</a>
        </div>
    </form>
</div>

<script>
  async function ambilBeratTimbangan() {
    try {
      const response = await fetch('http://127.0.0.1:5000/berat');
      const data = await response.json();
      if (data.berat) {
        document.querySelector('input[name="berat1"]').value = data.berat;
      } else {
        alert("Gagal membaca berat: " + (data.error || "Tidak diketahui"));
      }
    } catch (error) {
      console.error("Gagal fetch dari Python:", error);
      alert("Gagal menghubungi timbangan.");
    }
  }

  // Jalankan pertama kali saat halaman dimuat
  window.addEventListener("DOMContentLoaded", () => {
    ambilBeratTimbangan();

    // Jalankan setiap 2 detik
    // setInterval(ambilBeratTimbangan, 2000);
  });
</script>


<?php include '../footer.php'; ?>
