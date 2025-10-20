<?php
    if(isset($_POST['submit']))
    {
        include 'koneksidb.php';

        $username =  $_POST['username'];
        $pass = md5($_POST['password']);

        $query = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '".$username."' AND password = '".$pass."' "); 

       


        if (mysqli_num_rows($query)>0) 
        {
            session_start();
            $data = mysqli_fetch_array($query);
            $user_login = $data['username'];
            $user_role = $_POST['user_role'];
            $_SESSION['nama']=$data['full_name'];

            $_SESSION['username'] = $username;
            $_SESSION['user_id']=$data['user_id'];
           // $_SESSION['user_role'] = $user_role;

            //echo "berhasil login";
            if ($user_role == 'project admin') 
            {
                header('location: admin/index.php');
            }
            elseif ($user_role == 'team lead')  
            {
                header('location: lead/index.php');
            }
            elseif ($user_role == 'developer')  
            {
                header('location: developer/index.php');
            }
            elseif ($user_role == 'designer')  
            {
                header('location: designer/index.php');
            }
            else
            {
              echo "Username dan Role tidak ada yang sesuai";
            }
        } 
        else 
        {
            $error = true;
        }
    }
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Form Login dengan User Role</title>
  
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  
  <style>
    body {
      background: linear-gradient(135deg, #0d6efd, #6610f2);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .login-card {
      width: 100%;
      max-width: 400px;
      background: white;
      border-radius: 15px;
      box-shadow: 0 0 20px rgba(0,0,0,0.2);
      padding: 2rem;
    }
    .form-control:focus {
      box-shadow: 0 0 5px rgba(13,110,253,0.5);
    }
    .login-icon {
      font-size: 3rem;
      color: #0d6efd;
      margin-bottom: 1rem;
    }
  </style>
</head>
<body>
  <div class="login-card text-center">
    <i class="fa-solid login-icon"><img src="logo.jpeg" width="100px" height="100px"></i>
    <h4 class="mb-4 fw-bold">Login Pengguna</h4>
    
    <form method="post">
      <!-- Email -->
      <div class="mb-3 text-start">
        <label class="form-label fw-semibold">Nama Pengguna</label>
        <div class="input-group">
          <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
          <input name="username" type="text" class="form-control" placeholder="Masukkan nama pengguna" required>
        </div>
      </div>

      <!-- Password -->
      <div class="mb-3 text-start">
        <label class="form-label fw-semibold">Kata Sandi</label>
        <div class="input-group">
          <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
          <input name="password" type="password" class="form-control" placeholder="Masukkan kata sandi" required>
        </div>
      </div>

      <!-- User Role -->
      <div class="mb-4 text-start">
        <label class="form-label fw-semibold">Peran Pengguna</label>
        <div class="input-group">
          <span class="input-group-text"><i class="fa-solid fa-user-tag"></i></span>
          <select name="user_role" class="form-select" required>
            <option value="">-- Pilih Role --</option>
            <option value="project admin">Project Admin</option>
            <option value="team lead">Team Lead</option>
            <option value="developer">Developer</option>
            <option value="designer">Designer</option>
          </select>
        </div>
      </div>

      <!-- Tombol Login -->
      <input name="submit" type="submit" class="btn btn-primary w-100 fw-semibold">
        <i class="fa-solid fa-right-to-bracket me-1"></i> Masuk

      <!-- Footer -->
      <p class="mt-4 mb-0 small text-muted">
        Belum punya akun? <a href="#" class="text-decoration-none">Daftar di sini</a>
      </p>
    </form>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
