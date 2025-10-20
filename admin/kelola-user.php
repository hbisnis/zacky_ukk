<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola User</title>
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

</head>
<body>
    <?php
       include("../koneksidb.php");
       $status="Idle";
       $nourut=1;
       $role="Project Admin";
       echo "<h3 class='text-center'>Data Pengguna Masih Kosong</h3>";
       $sql="select * from users where current_task_status='$status' and role!='$role'";
       $data=mysqli_query($koneksi,$sql);
       if(mysqli_num_rows($data)>0)
       {
          echo "<table class='table table-striped'>
          <thead>
              <tr>
                <th>No</th>
                <th>Nama Pengguna</th>
                <th>Nama Lengkap</th>
                <th>Email</th>
                <th>Role</th>
                <th>Aksi</th>
               </tr>
          </thead>
          <tbody>";
          while($hasil=mysqli_fetch_array($data))
          {
             echo "<tr>
             <td>$nourut</td>
             <td>$hasil[username]</td>
             <td>$hasil[full_name]</td>
             <td>$hasil[email]</td>
             <td>$hasil[role]</td>
             <td><a href='#' class='btn btn-info'><i class='fa fa-pencil'></i></a>
             <a href='#' class='btn btn-danger'><i class='fa fa-trash'></i></a>
             <a href='#' class='btn btn-success'><i class='fa fa-check'></i></a>
             </td>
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