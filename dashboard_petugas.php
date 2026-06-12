<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| PANGGIL ANTRIAN
|--------------------------------------------------------------------------
*/
if(isset($_GET['panggil'])){

    $id = intval($_GET['panggil']);

    mysqli_query($conn,"
        UPDATE antrian
        SET
            status='Dipanggil',
            waktu_panggil=NOW()
        WHERE id='$id'
    ");

    header("Location: dashboard_petugas.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| SELESAI ANTRIAN
|--------------------------------------------------------------------------
*/
if(isset($_GET['selesai'])){

    $id = intval($_GET['selesai']);

    mysqli_query($conn,"
        UPDATE antrian
        SET
            status='Selesai'
        WHERE id='$id'
    ");

    header("Location: dashboard_petugas.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| TAMPILKAN SEMUA ANTRIAN HARI INI
|--------------------------------------------------------------------------
*/
$q = mysqli_query($conn,"
    SELECT
        a.*,
        p.nama_poli
    FROM antrian a
    LEFT JOIN poli p
        ON a.poli_id = p.id
    WHERE a.tanggal = CURDATE()
    ORDER BY a.id ASC
");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Dashboard Pendaftaran</title>

<style>

body{
    font-family:Arial, sans-serif;
    background:#f4f6f9;
    padding:20px;
}

.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

h2{
    color:#1976d2;
    margin:0;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

th{
    background:#1976d2;
    color:white;
}

th,td{
    padding:12px;
    border:1px solid #ddd;
    text-align:center;
}

.btn{
    padding:8px 12px;
    border-radius:5px;
    text-decoration:none;
    color:white;
    font-size:14px;
}

.btn-panggil{
    background:#28a745;
}

.btn-selesai{
    background:#dc3545;
}

.logout{
    background:#1976d2;
}

.status-menunggu{
    color:#ff9800;
    font-weight:bold;
}

.status-dipanggil{
    color:#1976d2;
    font-weight:bold;
}

.status-selesai{
    color:#28a745;
    font-weight:bold;
}

.nomor{
    font-size:18px;
    font-weight:bold;
}

</style>
</head>
<body>

<div class="header">

    <h2>Dashboard Pendaftaran</h2>

    <a href="logout.php" class="btn logout">
        Logout
    </a>

</div>

<table>

<tr>
    <th>No Antrian</th>
    <th>Poli Tujuan</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

<?php while($row=mysqli_fetch_assoc($q)){ ?>

<tr>

    <td class="nomor">
        <?= $row['nomor_antrian']; ?>
    </td>

    <td>
        <?= $row['nama_poli']; ?>
    </td>

    <td>

        <?php if($row['status']=="Menunggu"){ ?>
            <span class="status-menunggu">Menunggu</span>
        <?php } ?>

        <?php if($row['status']=="Dipanggil"){ ?>
            <span class="status-dipanggil">Dipanggil</span>
        <?php } ?>

        <?php if($row['status']=="Selesai"){ ?>
            <span class="status-selesai">Selesai</span>
        <?php } ?>

    </td>

    <td>

        <?php if($row['status']=="Menunggu"){ ?>

            <a class="btn btn-panggil"
               href="?panggil=<?= $row['id']; ?>">
                Panggil
            </a>

        <?php } ?>

        <?php if($row['status']=="Dipanggil"){ ?>

            <a class="btn btn-selesai"
               href="?selesai=<?= $row['id']; ?>">
                Selesai
            </a>

        <?php } ?>

    </td>

</tr>

<?php } ?>

</table>

</body>
</html>