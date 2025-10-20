<?php
    include("../koneksidb.php");
    session_start();
    $nama=$_POST['nama'];
    $ket=$_POST['keterangan'];
    $tenggat=$_POST['tenggat'];
    $id=$_SESSION['user_id'];

    $sql="insert into projects (project_name,description,created_by,deadline) value 
    ('$nama','$ket','$id','$tenggat')";
    $data=mysqli_query($koneksi,$sql);

    $sqlcek="select * from projects order by project_id desc";
    $datacek=mysqli_query($koneksi,$sqlcek);
    $hasilcek=mysqli_fetch_array($datacek);
    $_SESSION['project_id']=$hasilcek['project_id'];
    
    header("location:index.php");
?>