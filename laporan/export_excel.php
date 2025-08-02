<?php
include '../db.php';

header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=penimbangan_" . date('Ymd_His') . ".xls");

// Ambil filter dari GET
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

$query = "
    SELECT p.*, b.barang, c.nama_customer, u.nama
    FROM penimbangan p
    JOIN barangs b ON p.barang_id = b.id
    JOIN customers c ON p.customer_id = c.id
    LEFT JOIN users u on p.id_user = u.id
    $whereSql
    ORDER BY p.created_at DESC
";

$stmt = $db->prepare($query);
foreach ($params as $key => $val) {
    $stmt->bindValue($key, $val);
}
$stmt->execute();
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Output tabel HTML sebagai .xls
echo "<meta charset='UTF-8'>";
echo "<table border='1'>";
echo "<tr>
    <th>No Slip</th>
    <th>No Kendaraan</th>
    <th>Nama Barang</th>
    <th>Customer</th>
    <th>Nomor DO</th>
    <th>Nama Supir</th>
    <th>Berat Timabng 1</th>
    <th>Tanggal Timbang 1</th>
    <th>Berat Timbang 2</th>
    <th>Tanggal Timbang 2</th>
    <th>Bruto</th>
    <th>P. Wajib</th>
    <th>P. Basah</th>
    <th>Netto</th>
    <th>Operator</th>
</tr>";

foreach ($data as $row) {
    echo "<tr>
        <td>" . htmlspecialchars($row['no_slip']) . "</td>
        <td>" . htmlspecialchars($row['no_kendaraan']) . "</td>
        <td>" . htmlspecialchars($row['barang']) . "</td>
        <td>" . htmlspecialchars($row['nama_customer']) . "</td>
        <td>" . htmlspecialchars($row['nomor_do']) . "</td>
        <td>" . htmlspecialchars($row['nama_supir']) . "</td>
                <td>" . $row['berat1'] . " Kg</td>
        <td>" . date('d-m-Y H:i', strtotime($row['tanggal1'])) . "</td>
                <td>" . $row['berat2'] . " Kg</td>
        <td>" . date('d-m-Y H:i', strtotime($row['tanggal2'])) . "</td>
        <td>" . $row['bruto'] . " Kg</td>
        <td>" . $row['potongan_wajib'] . " Kg</td>
        <td>" . $row['potongan_basah'] . " Kg</td>
        <td>" 
                .(@$row['bruto'] - @$row['potongan_wajib'] - 
                @$row['potongan_cong'] - @$row['potongan_basah'] - 
                @$row['potongan_sampah']).
        " Kg </td>
        <td>".@$row['nama']."</td>
    </tr>";
}
echo "</table>";
?>
