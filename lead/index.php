<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Designer</title>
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
    echo "<h3 class='text-center'>DASHBOARD DESIGNER - Hallo, $nama !</h3>";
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
            <a class="nav-link" href="#">Tugas Saya</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Proyek</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Time Track</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Achievements</a>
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

  <!-- KONTEN DASHBOARD -->
  <div class="container mt-4">
    <div class="row g-4">
      <!-- TUGAS SAAT INI -->
      <h4>TUGAS SAAT INI</h4>
      <div class="col-md-12">
        <div class="card shadow-sm p-3">
          <h5 class="card-title mb-3">Progress Kinerja</h5>
          <p>Target Bulanan</p>
          <div class="progress mb-3">
            <div class="progress-bar bg-success" role="progressbar" style="width: 75%">75%</div>
          </div>
          <p>Peningkatan Tim</p>
          <div class="progress mb-3">
            <div class="progress-bar bg-warning" role="progressbar" style="width: 50%">50%</div>
          </div>
          <p>Evaluasi Akhir</p>
          <div class="progress">
            <div class="progress-bar bg-danger" role="progressbar" style="width: 30%">30%</div>
          </div>
        </div>
      </div>
      
      <h4>DATA TUGAS SAYA</h4>
      <div class="col-md-12">
        <div class="card shadow-sm p-3">
          <table class="table table-striped">
            <thead>
                <tr>
                    <th>Status</th>
                    <th>Tugas</th>
                    <th>Proyek</th>
                    <th>Deadline</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
          </table>
        </div>
      </div>

      <h4>TIME TRACKING HARI INI</h4>
      <div class="col-md-12">
        <div class="card shadow-sm p-3">
          
        </div>
      </div>

      <h4>PRODUKTIVITY STATS</h4>
      <div class="col-md-12">
        <div class="card shadow-sm p-3">
          
        </div>
      </div>

      <!-- GRAFIK BATANG -->
      <div class="col-md-12">
        <div class="card shadow-sm p-3">
          <h5 class="card-title text-center mb-3">Grafik Penjualan (Batang)</h5>
          <canvas id="barChart"></canvas>
        </div>
      </div>
    </div>

    <div class="row g-4 mt-2">
      <!-- GRAFIK GARIS -->
      <div class="col-md-6">
        <div class="card shadow-sm p-3">
          <h5 class="card-title text-center mb-3">Grafik Pengunjung (Garis)</h5>
          <canvas id="lineChart"></canvas>
        </div>
      </div>

      <!-- GRAFIK LINGKARAN -->
      <div class="col-md-6">
        <div class="card shadow-sm p-3">
          <h5 class="card-title text-center mb-3">Distribusi Produk (Lingkaran)</h5>
          <canvas id="pieChart"></canvas>
        </div>
      </div>
    </div>
  </div>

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
