<?php
session_start();
include 'koneksi.php';

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $q = mysqli_query($conn,"
        SELECT *
        FROM users
        WHERE username='$username'
        AND password='$password'
    ");

    if(mysqli_num_rows($q)>0){

        $user = mysqli_fetch_assoc($q);

        $_SESSION['id'] = $user['id'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['level'] = $user['level'];
        $_SESSION['poli_id'] = $user['poli_id'];

        header("Location: dashboard_petugas.php");
        exit;
    }

    $error = "Username atau Password salah";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login Petugas</title>

<style>
body{
font-family:Arial;
background:#1976d2;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}

.box{
background:white;
padding:30px;
border-radius:15px;
width:350px;
}

input{
width:100%;
padding:12px;
margin-bottom:10px;
}

button{
width:100%;
padding:12px;
background:#1976d2;
color:white;
border:none;
}
</style>
</head>

<body>

<div class="box">

<h2>Login Petugas</h2>

<?php if(isset($error)){ ?>
<p style="color:red"><?= $error ?></p>
<?php } ?>

<form method="POST">

<input type="text" name="username" placeholder="Username">

<input type="password" name="password" placeholder="Password">

<button name="login">
Masuk
</button>

</form>

</div>

</body>
</html>