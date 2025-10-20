<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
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

</body>
</html>