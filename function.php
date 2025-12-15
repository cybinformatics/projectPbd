<?php

//connection
$host     = "localhost";
$user     = "root";
$password = "root123";
$database = "projectpbd";
$koneksi = mysqli_connect('localhost','root','root123','projectpbd');

if($koneksi){
    echo'Berhasil';
}

//login
if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $check = mysqli_query($koneksi,"SELECT * FROM user WHERE username='$username'AND password='$password'");
    $hitung = mysqli_num_rows($check);

    if($hitung>0){
        //jika data ada
        // berhasil login
        
    $SESSION['login'] = 'True';
    header('location:index.php');
    } else {
        //data tidak ada
        //gagal login
        echo '
        <script>alert("username atau password salah");
        window,location.href="login.php"
        </script>';
    }
}
?>