<?php 
  session_start();
  if (!isset($_SESSION['user'])) {
      header("Location: /pembaca_data/index.php");
      exit;
  }

  include 'config.php'; 
  $currentPath = $_SERVER['REQUEST_URI'];
  $isMasterPage = (
    strpos($currentPath, '/user/') !== false ||
    strpos($currentPath, '/perusahaan/') !== false ||
    strpos($currentPath, '/barang/') !== false ||
    strpos($currentPath, '/customer/') !== false ||
    strpos($currentPath, '/potongan_wajib/') !== false
  );
?>
<!DOCTYPE html>
    <html lang="en">
      <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <link href="<?= $base_url ?>bootstrap/bootstrap.min.css" rel="stylesheet">
        <link href="<?= $base_url ?>DataTables/datatables.min.css" rel="stylesheet">
        <link href="<?= $base_url ?>bootstrap-icons-1.13.1/bootstrap-icons.css" rel="stylesheet">
        <title> </title>
        <style>
          li {
            list-style: none;
            margin: 20px 0 20px 0;
          }
    
          a {
            text-decoration: none;
          }
    
          .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            margin-left: -300px;
            transition: 0.4s;
          }
    
          .active-main-content {
            margin-left: 250px;
          }
    
          .active-sidebar {
            margin-left: 0;
          }
    
          #main-content {
            transition: 0.4s;
          }
        </style>
      </head>
    
      <body>
        <div>
          <div class="sidebar p-4 bg-primary active-sidebar" id="sidebar">
            <h4 class="mb-5 text-white">
                SCALE APPS
            </h4>
            <li class="mb-4">
              <a class="text-white" href="#">
                <input type="text" class="form-control form-control-sx" readonly value="Super Admin">
              </a>
            </li>
            <li>
              <a class="text-white" href="/pembaca_data/timbang/index.php">
                <i class="bi bi-fire mr-2"></i>
                Timbang
              </a>
            </li>
            <li>
                <a class="text-white" data-bs-toggle="collapse" href="#menu-master" role="button"
                  aria-expanded="<?= $isMasterPage ? 'true' : 'false' ?>" aria-controls="menu-master">
                    <i class="bi bi-gear mr-2"></i> Master <i class="bi bi-caret-down-fill float-end"></i>
                </a>
                <ul class="collapse ps-3 <?= $isMasterPage ? 'show' : '' ?>" id="menu-master">
                    <li>
                      <a href="/pembaca_data/user/index.php" class="<?= strpos($currentPath, '/user/index.php') !== false ? 'text-white font-weight-bold' : 'text-white' ?>">
                        User
                      </a>
                    </li>
                    <li>
                    <a href="/pembaca_data/perusahaan/index.php" class="<?= strpos($currentPath, '/perusahaan/index.php') !== false ? 'text-white font-weight-bold' : 'text-white' ?>">
                        Perusahaan
                    </a>
                    </li>
                    <li>
                    <a href="/pembaca_data/barang/index.php" class="<?= strpos($currentPath, '/barang/index.php') !== false ? 'text-white font-weight-bold' : 'text-white' ?>">
                      Barang
                    </a>
                    </li>
                    <li>
                      <a href="/pembaca_data/customer/index.php" class="<?= strpos($currentPath, '/customer/index.php') !== false ? 'text-white font-weight-bold' : 'text-white' ?>">
                        Customer
                      </a>
                    </li>
                    <li>
                      <a href="/pembaca_data/potongan_wajib/index.php" class="<?= strpos($currentPath, '/potongan_wajib/index.php') !== false ? 'text-white font-weight-bold' : 'text-white' ?>">
                        Potongan Wajib
                      </a>
                    </li>
                </ul>
            </li>
            <li>
              <a class="text-white" href="/pembaca_data/laporan/index.php">
                <i class="bi bi-newspaper mr-2"></i>
                Laporan
              </a>
            </li>
            <li>
              <a class="text-white" href="/pembaca_data/logout.php">
                <i class="bi bi-door-closed mr-2"></i>
                Logout
              </a>
            </li>
          </div>
        </div>
        <div class="active-main-content" id="main-content">
          <nav class="navbar bg-info">
            <div class="container-fluid">
              <button class="btn btn-primary" id="button-toggle">
                <i class="bi bi-list"></i>
              </button>
                <?php 
                  $db2 = new PDO('sqlite:../timbangan.db');
                  $stmt = $db2->query("SELECT * FROM perusahaans"); 
                  $data = $stmt->fetch(PDO::FETCH_ASSOC);
                ?>
                
              <div class="d-flex align-items-center gap-3">
                <div class="text-end">
                  <h5 class="mb-0"><?= @$data['perusahaan']; ?></h5>
                  <h6 class="mb-0"><?= @$data['alamat']; ?></h6>
                </div>
                <img src="/pembaca_data/uploads/<?= @$data['logo']; ?>" alt="Logo" width="50" style="object-fit: contain;">
              </div>
            </div>
          </nav>
          