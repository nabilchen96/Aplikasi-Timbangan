<?php
    include '../db.php';

    $id = $_GET['id'];

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $tanggal2         = $_POST['tanggal2'];
        $berat2           = $_POST['berat2'];
        $bruto            = $_POST['bruto'];
        $potongan_wajib   = $_POST['potongan_wajib_asli'];
        $potongan_basah   = $_POST['potongan_basah_asli'];
        $potongan_cong    = $_POST['potongan_cong'];
        $potongan_sampah  = $_POST['potongan_sampah'];
        $status           = $_POST['status'];
        $harga_satuan     = $_POST['harga_satuan'];
        $harga_total      = $_POST['harga_total'];

        $update = $db->prepare("
        UPDATE penimbangan 
            SET 
                tanggal2 = ?, 
                berat2 = ?, 
                bruto = ?, 
                potongan_wajib = ?, 
                potongan_basah = ?, 
                potongan_cong = ?, 
                potongan_sampah = ?,
                status = ?,
                harga_satuan = ?,
                harga_total = ?
            WHERE id = ?
        ");

        $update->execute([
            $tanggal2,
            $berat2,
            $bruto,
            $potongan_wajib,
            $potongan_basah,
            $potongan_cong,
            $potongan_sampah,
            $status,
            $harga_satuan,
            $harga_total,
            $id
        ]);

        header("Location: index.php");
        exit;
    }

    include '../header.php'; 

    $stmt = $db->prepare("
        SELECT p.*, b.barang, c.nama_customer 
        FROM penimbangan p
        JOIN barangs b ON p.barang_id = b.id
        JOIN customers c ON p.customer_id = c.id
        WHERE p.id = ?
        ORDER BY p.created_at DESC
    ");
    $stmt->execute([$id]);
    $data = $stmt->fetch();
?>
<div class="mx-4 card mt-5">
    <div class="card-header text-body-secondary">
        <h4> <i class="bi bi-file-earmark-text"></i> Form Penimbangan II </h4>
    </div>
    <form method="post">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-2 mt-2">
                    <label class="form-label">No Slip<sup class="text-danger">*</sup></label>
                    <input type="text" readonly value="<?= $data['no_slip'] ?>" class="form-control">
                </div>
                <div class="col-md-6 mb-2 mt-2">
                    <label class="form-label">No Kendaraan<sup class="text-danger">*</sup></label>
                    <input type="text" readonly value="<?= $data['no_kendaraan'] ?>" class="form-control">
                </div>
                <div class="col-md-6 mb-2 mt-2">
                    <label class="form-label">Nama Barang<sup class="text-danger">*</sup></label>
                    <input type="text" readonly value="<?= $data['barang'] ?>" class="form-control">
                </div>
                <div class="col-md-6 mb-2 mt-2">
                    <label class="form-label">Nama Customer<sup class="text-danger">*</sup></label>
                    <input type="text" readonly value="<?= $data['nama_customer'] ?>" class="form-control">
                </div>
                <div class="col-md-6 mb-2 mt-2">
                    <label class="form-label">Nomor DO/PO<sup class="text-danger">*</sup></label>
                    <input type="text" readonly value="<?= $data['nomor_do'] ?>" class="form-control">
                </div>
                <div class="col-md-6 mb-2 mt-2">
                    <label class="form-label">Nama Supir<sup class="text-danger">*</sup></label>
                    <input type="text" readonly value="<?= $data['nama_supir'] ?>" class="form-control">
                </div>
                <div class="col-md-6 mb-2 mt-2">
                    <label class="form-label">Tanggal & Jam Timbang I<sup class="text-danger">*</sup></label>
                    <input type="text" readonly value="<?= $data['tanggal1'] ?>" class="form-control">
                </div>
                <div class="col-md-6 mb-2 mt-2">
                    <label class="form-label">Berat Timbang I (kg)<sup class="text-danger">*</sup></label>
                    <div class="input-group mb-3">
                        <input type="number" class="form-control" value="<?= $data['berat1'] ?>" placeholder="Berat Timbang I" readonly required>
                        <span class="input-group-text" id="basic-addon2">Kg</span>
                    </div>
                </div>
                <div class="col-lg-12">
                    <hr>
                </div>
                <div class="col-md-6 mb-2 mt-2">
                    <label class="form-label">Tanggal & Jam Timbang II<sup class="text-danger">*</sup></label>
                    <input type="datetime-local" value="<?= date('Y-m-d\TH:i'); ?>" readonly name="tanggal2" required placeholder="Waktu Timbang II" class="form-control">
                </div>
                <div class="col-md-6 mb-2 mt-2">
                    <label class="form-label">Berat Timbang II (kg)<sup class="text-danger">*</sup></label>
                    <div class="input-group mb-3">
                        <input type="number" class="form-control" name="berat2" required placeholder="Berat II" >
                        <span class="input-group-text" id="basic-addon2">Kg</span>
                    </div>
                </div>
                <div class="col-md-6 mb-2 mt-2">
                    <label class="form-label">Bruto (kg)<sup class="text-danger">*</sup></label>
                    <input type="number" name="bruto" readonly required placeholder="Bruto" class="form-control">
                </div>
                <div class="col-md-6 mb-2 mt-2">
                    <?php
                        $pot = $db->query("SELECT * FROM potongan_wajibs"); 
                        $pot = $pot->fetch(PDO::FETCH_ASSOC);
                    ?>
                    <label class="form-label">P. Wajib<sup class="text-danger">*</sup></label>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="input-group mb-3">
                                <input type="number" readonly value="<?= @$pot['potongan']; ?>" name="potongan_wajib" class="form-control" placeholder="P. Wajib" required>
                                <span class="input-group-text" id="basic-addon2">%</span>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <input type="text" name="potongan_wajib_asli" readonly required placeholder="P. Wajib" class="form-control">
                        </div>
                    </div>
                </div>
                <!-- <div class="col-md-6 mb-2 mt-2">
                    <label class="form-label">P. Cong<sup class="text-danger">*</sup></label>
                    <div class="input-group mb-3">
                        <input type="number" class="form-control" placeholder="P. Cong" name="potongan_cong" required>
                        <span class="input-group-text" id="basic-addon2">Kg</span>
                    </div>
                </div> -->
                <div class="col-md-6 mb-2 mt-2">
                    <label class="form-label">P. Basah</label>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="input-group mb-3">
                                <input type="number" name="potongan_basah" class="form-control" placeholder="P. Basah">
                                <span class="input-group-text" id="basic-addon2">%</span>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <input type="text" name="potongan_basah_asli" readonly placeholder="P. Basah" class="form-control">
                        </div>
                    </div>
                </div>
                <!-- <div class="col-md-6 mb-2 mt-2">
                    <label class="form-label">P. Sampah<sup class="text-danger">*</sup></label>
                    <div class="input-group mb-3">
                        <input type="number" class="form-control" placeholder="P. Sampah" name="potongan_sampah" required>
                    <span class="input-group-text" id="basic-addon2">Kg</span>
                    </div>
                </div> -->
                <div class="col-md-6 mb-2 mt-2">
                    <label class="form-label">Netto (kg)<sup class="text-danger">*</sup></label>
                    <input type="number" name="netto" readonly required placeholder="Netto" class="form-control">
                </div>
                <div class="col-md-6 mb-2 mt-2">
                    <?php
                        $harga = $db->query("SELECT * FROM barangs WHERE id = ?");
                        $harga->execute([$data['barang_id']]); 
                        $harga = $harga->fetch();
                    ?>
                    <label class="form-label">Harga Satuan<sup class="text-danger">*</sup></label>
                    <input type="number" name="harga_satuan" value="<?= $harga['harga']; ?>" readonly required placeholder="Harga Satuan" class="form-control">
                </div>
                <div class="col-md-6 mb-2 mt-2">
                    <label class="form-label">Harga Total (Rp)<sup class="text-danger">*</sup></label>
                    <input type="number" name="harga_total" readonly required placeholder="Harga Total" class="form-control">
                </div>
                <div class="col-md-6 mb-2 mt-2">
                    <label class="form-label">Status<sup class="text-danger">*</sup></label>
                    <select name="status" id="status" class="form-select" required>
                        <option>LUNAS</option>
                        <option>BELUM LUNAS</option>
                    </select>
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

<script>
document.addEventListener('DOMContentLoaded', function () {
    const berat1 = parseFloat("<?= $data['berat1'] ?? 0 ?>") || 0;
    const inputBerat2 = document.querySelector('input[name="berat2"]');
    const inputBruto = document.querySelector('input[name="bruto"]');
    const persenWajib = document.querySelector('input[name="potongan_wajib"]');
    const nilaiWajib = persenWajib.closest('.row').querySelectorAll('input')[1];
    const persenBasah = document.querySelector('input[name="potongan_basah"]');
    const nilaiBasah = persenBasah.closest('.row').querySelectorAll('input')[1];
    // const cong = document.querySelector('input[name="potongan_cong"]');
    // const sampah = document.querySelector('input[name="potongan_sampah"]');
    const netto = document.querySelector('input[name="netto"]');
    const hargaSatuanInput = document.querySelector('input[name="harga_satuan"]');
    const hargaTotalInput = document.querySelector('input[name="harga_total"]');

    function hitung() {
        const berat2 = parseFloat(inputBerat2.value) || 0;
        const bruto = berat2 - berat1;
        inputBruto.value = bruto;

        const persenWajibVal = parseFloat(persenWajib.value) || 0;
        const nilaiWajibVal = (persenWajibVal / 100) * bruto;
        nilaiWajib.value = Math.round(nilaiWajibVal);

        const persenBasahVal = parseFloat(persenBasah.value) || 0;
        const nilaiBasahVal = (persenBasahVal / 100) * bruto;
        nilaiBasah.value = Math.round(nilaiBasahVal);

        // const congVal = parseFloat(cong.value) || 0;
        // const sampahVal = parseFloat(sampah.value) || 0;

        const totalPotongan = nilaiWajibVal + nilaiBasahVal;
        const nettoVal = bruto - totalPotongan;
        netto.value = Math.round(nettoVal);

        const hargaSatuan = document.querySelector('input[name="harga_satuan"]');
        const hargaTotal = document.querySelector('input[name="harga_total"]');

        // Di dalam fungsi hitung(), setelah kamu hitung nettoVal:
        hargaTotal.value = Math.round(hargaSatuan.value * nettoVal);
    }

    function fetchBeratTimbangan() {
        fetch('http://127.0.0.1:5000/berat')
            .then(response => response.json())
            .then(data => {
                if (data.berat && !isNaN(data.berat)) {
                    inputBerat2.value = parseFloat(data.berat);
                    hitung(); // ini akan otomatis update bruto & netto
                }
            })
            .catch(error => {
                console.error('Gagal mengambil data dari timbangan:', error);
            });
    }

    // setInterval(fetchBeratTimbangan, 2000);

    // Jika user ubah manual
    [inputBerat2, persenWajib, persenBasah, hargaSatuanInput].forEach(input => {
        input.addEventListener('input', hitung);
    });
});
</script>




<?php include '../footer.php'; ?>
