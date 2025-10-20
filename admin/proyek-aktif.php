<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Project Aktif</title>
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

</head>
<body>
    <?php
       include("../koneksidb.php");
       $tgl=date("Y-m-d");
       $nourut=1;
       echo "<h3 class='text-center'>Data Proyek Aktif</h3>";
       $sql="select * from projects a, users b where a.created_by=b.user_id and deadline>=date('$tgl')";
       $data=mysqli_query($koneksi,$sql);
       if(mysqli_num_rows($data)>0)
       {
          echo "<table class='table table-striped'>
          <thead>
              <tr>
                <th>No</th>
                <th>Nama Proyek</th>
                <th>Nama Admin</th>
                <th>Mulai</th>
                <th>Deadline</th>
                <th>Aksi</th>
               </tr>
          </thead>
          <tbody>";
          while($hasil=mysqli_fetch_array($data))
          {
             echo "<tr>
             <td>$nourut</td>
             <td>$hasil[project_name]</td>
             <td>$hasil[full_name]</td>
             <td>$hasil[created_at]</td>
             <td>$hasil[deadline]</td>
             <td><a href='#' class='btn btn-success'><i class='fa fa-pencil'></i></a>
             <a href='#' class='btn btn-danger'><i class='fa fa-trash'></i></a></td>
             </tr>";
             $nourut++;
          }
          echo "</tbody>
          </table>";
       }
       else
       {
        ?>
          <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert"> 
            Data proyek masih kosong !
          </div>
        <?php
        }
    ?>
</body>
</html>