<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Project Admin</title>
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    body {
      background-color: #f8f9fa;
    }
    .card {
      border-radius: 15px;
    }
  </style>
</head>
<body>
    <?php
    session_start();
    $nama=$_SESSION['nama'];
    echo "<h3 class='text-center'>DASHBOARD ADMIN - Hallo, $nama !</h3>";
    ?>
  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarNavDropdown">
        <!-- MENU -->
        <ul class="navbar-nav me-auto">
          <li class="nav-item">
            <a class="nav-link" href="index.php?hal=proyek-aktif">Proyek Aktif</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Laporan</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="index.php?hal=kelola-user">Kelola User</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#Settings">Settings</a>
          </li>
        </ul>

        <!-- PENCARIAN -->
        <form class="d-flex" role="search">
          <input class="form-control me-2" type="search" placeholder="Cari data..." aria-label="Search">
          <button class="btn btn-outline-light" type="submit"><i class="fas fa-search"></i></button>
        </form>
      </div>
    </div>
  </nav>

  <div class="modal" id="Settings">
  <div class="modal-dialog">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <h4 class="modal-title">Proyek Baru</h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <!-- Modal body -->
      <div class="modal-body">
        <form action="simpanproyek.php" method="post">
            <div class="row mb-3">
                <label class="col-sm-4">Nama Proyek</label>
                <div class="col-sm-8">
                  <input type="text" class="form-control" name="nama" placeholder="Nama Proyek">
                </div>   
            </div>
            <div class="row mb-3">
                <label class="col-sm-4">Keterangan</label>
                <div class="col-sm-8">
                  <textarea class="form-control" name="keterangan" placeholder="Keterangan"></textarea>
                </div>   
            </div>
            <div class="row mb-3">
                <label class="col-sm-4">Tenggat Waktu</label>
                <div class="col-sm-8">
                  <input type="date" class="form-control" name="tenggat" placeholder="Nama Proyek">
                </div>   
            </div>
            <div class="row mb-3">
              <input type="submit" name="submit" class="btn btn-info col-md-2" value="Simpan">&nbsp;&nbsp;
              <input type="button" class="btn btn-danger col-md-2" data-bs-dismiss="modal" value="Close">
            </div>
        </form>
      </div>

      <!-- Modal footer -->
      <div class="modal-footer">
      </div>

    </div>
  </div>
</div>

  <!-- KONTEN DASHBOARD -->
  <?php
    if(!isset($_GET['hal']))
    {
      include("beranda.php");
    }
    else
    {
      include("$_GET[hal].php");
    }
  ?>
  <!-- SCRIPT BOOTSTRAP -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- SCRIPT CHART -->
  <script>
    // Grafik Batang
    const barCtx = document.getElementById('barChart');
    new Chart(barCtx, {
      type: 'bar',
      data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
        datasets: [{
          label: 'Penjualan',
          data: [120, 150, 180, 90, 200, 170],
          backgroundColor: '#0d6efd'
        }]
      },
    });

    // Grafik Garis
    const lineCtx = document.getElementById('lineChart');
    new Chart(lineCtx, {
      type: 'line',
      data: {
        labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
        datasets: [{
          label: 'Jumlah Pengunjung',
          data: [30, 45, 60, 40, 80, 90, 100],
          borderColor: '#198754',
          fill: false,
          tension: 0.3
        }]
      },
    });

    // Grafik Lingkaran
    const pieCtx = document.getElementById('pieChart');
    new Chart(pieCtx, {
      type: 'pie',
      data: {
        labels: ['Produk A', 'Produk B', 'Produk C'],
        datasets: [{
          data: [40, 35, 25],
          backgroundColor: ['#dc3545', '#ffc107', '#0d6efd']
        }]
      },
    });
  </script>
</body>
</html>
