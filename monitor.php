<?php
include 'koneksi.php';

/*
|--------------------------------------------------------------------------
| Ambil maksimal 4 nomor yang sedang dipanggil
|--------------------------------------------------------------------------
*/
$q = mysqli_query($conn,"
SELECT
    a.nomor_antrian,
    p.nama_poli
FROM antrian a
JOIN poli p ON p.id = a.poli_id
WHERE a.status='Dipanggil'
ORDER BY a.waktu_panggil DESC
LIMIT 4
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta http-equiv="refresh" content="3">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Monitor Antrian Puskesmas Kalidoni</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    min-height:100vh;
    background:linear-gradient(135deg,#0d47a1,#1976d2);
    color:white;
    padding:25px;
}

/* HEADER */

.header{
    text-align:center;
    margin-bottom:30px;
}

.header h1{
    font-size:48px;
    font-weight:800;
    letter-spacing:2px;
}

.header p{
    font-size:20px;
    opacity:.9;
    margin-top:5px;
}

/* GRID 2 X 2 */

.cards{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:25px;
}

/* CARD */

.card{
    background:white;
    border-radius:25px;
    padding:35px 25px;
    text-align:center;
    box-shadow:0 15px 35px rgba(0,0,0,.25);
    min-height:260px;

    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
}

.card-poli{
    color:#1976d2;
    font-size:28px;
    font-weight:700;
    margin-bottom:20px;
    text-transform:uppercase;
}

.card-number{
    color:#d32f2f;
    font-size:90px;
    font-weight:900;
    line-height:1;
}

/* CARD KOSONG */

.waiting{
    background:rgba(255,255,255,.15);
    border:3px dashed rgba(255,255,255,.4);
}

.waiting .card-poli,
.waiting .card-number{
    color:white;
}

/* RESPONSIVE */

@media(max-width:768px){

    .header h1{
        font-size:32px;
    }

    .header p{
        font-size:15px;
    }

    .cards{
        grid-template-columns:1fr;
    }

    .card{
        min-height:180px;
    }

    .card-poli{
        font-size:20px;
    }

    .card-number{
        font-size:60px;
    }
}

</style>
</head>
<body>

<div class="header">
    <h1>PUSKESMAS KALIDONI</h1>
    <p>MONITOR ANTRIAN PENDAFTARAN</p>
</div>

<div class="cards">

<?php
$jumlah = 0;

while($row = mysqli_fetch_assoc($q)){
$jumlah++;
?>

<div class="card">

    <div class="card-poli">
        <?= strtoupper($row['nama_poli']) ?>
    </div>

    <div class="card-number">
        <?= $row['nomor_antrian'] ?>
    </div>

</div>

<?php } ?>

<?php
for($i=$jumlah;$i<4;$i++){
?>

<div class="card waiting">

    <div class="card-poli">
        MENUNGGU
    </div>

    <div class="card-number">
        -
    </div>

</div>

<?php } ?>

</div>

</body>
</html>