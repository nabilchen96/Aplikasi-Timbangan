<?php
$db = new PDO('sqlite:../timbangan.db');

// Buat tabel jika belum ada
$db->exec("CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nama TEXT,
    email TEXT,
    role TEXT,
    password TEXT,
    created_at TEXT
)");

// Buat tabel jika belum ada
$db->exec("CREATE TABLE IF NOT EXISTS perusahaans (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    perusahaan TEXT,
    alamat TEXT,
    kota TEXT,
    telp TEXT,
    status TEXT,
    logo TEXT NULL, 
    created_at TEXT
)");

$db->exec("CREATE TABLE IF NOT EXISTS barangs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    kode_barang TEXT NULL,
    barang INT NULL,
    harga TEXT NULL,
    created_at TEXT
)");


$db->exec("CREATE TABLE IF NOT EXISTS customers (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    kode_customer TEXT UNIQUE NOT NULL,
    nama_customer TEXT NOT NULL,
    alamat TEXT,
    kota TEXT,
    telepon TEXT,
    fax TEXT,
    pic TEXT,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP
)");

$db->exec("CREATE TABLE IF NOT EXISTS penimbangan (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    no_slip TEXT NULL,
    no_kendaraan TEXT NULL,
    barang_id INTEGER NULL,
    customer_id INTEGER NULL,
    nomor_do TEXT NULL,
    nama_supir TEXT NULL,
    tanggal1 TEXT NULL,
    berat1 INTEGER NULL,
    tanggal2 TEXT NULL,
    berat2 INTEGER NULL,
    bruto INTEGER NULL,
    potongan_wajib INTEGER NULL,
    potongan_cong INTEGER NULL,
    potongan_sampah INTEGER NULL,
    potongan_basah INTEGER NULL,
    keterangan TEXT NULL,
    status TEXT NULL,
    harga_satuan INT NULL, 
    harga_total INT NULL,
    id_user TEXT NULL,
    created_at TEXT NULL
)");

$db->exec("CREATE TABLE IF NOT EXISTS potongan_wajibs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    potongan INT,
    created_at TEXT
)");

$db->exec("CREATE TABLE hapus_penimbangan (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_user INTEGER,
    waktu_penghapusan DATETIME DEFAULT CURRENT_TIMESTAMP,
    data_dihapus TEXT
)");
?>
