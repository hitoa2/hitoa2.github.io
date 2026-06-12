    <?php
    include 'koneksi.php';

    if(isset($_GET['poli'])){

        $poli = intval($_GET['poli']);

        $qPoli = mysqli_query($conn,"
            SELECT *
            FROM poli
            WHERE id='$poli'
        ");

        $dataPoli = mysqli_fetch_assoc($qPoli);

        $prefix = $dataPoli['prefix_antrian'];

        /*
        |--------------------------------------------------------------------------
        | Nomor Global Harian
        |--------------------------------------------------------------------------
        | UM001
        | KI002
        | GI003
        | UM004
        |--------------------------------------------------------------------------
        */

    /*
    |--------------------------------------------------------------------------
    | Counter Harian
    |--------------------------------------------------------------------------
    */

    $cekCounter = mysqli_query($conn,"
    SELECT *
    FROM counter_harian
    WHERE tanggal = CURDATE()
    ");

    if(mysqli_num_rows($cekCounter) == 0){

        mysqli_query($conn,"
        INSERT INTO counter_harian
        (
            tanggal,
            nomor_terakhir
        )
        VALUES
        (
            CURDATE(),
            0
        )
        ");
    }

    mysqli_query($conn,"
    UPDATE counter_harian
    SET nomor_terakhir = nomor_terakhir + 1
    WHERE tanggal = CURDATE()
    ");

    $getCounter = mysqli_query($conn,"
    SELECT nomor_terakhir
    FROM counter_harian
    WHERE tanggal = CURDATE()
    ");

    $dataCounter = mysqli_fetch_assoc($getCounter);

    $urut = $dataCounter['nomor_terakhir'];

        $nomor = $prefix . str_pad($urut, 3, '0', STR_PAD_LEFT);

        mysqli_query($conn,"
            INSERT INTO antrian
            (
                poli_id,
                nomor_antrian,
                tanggal,
                waktu_ambil,
                status
            )
            VALUES
            (
                '$poli',
                '$nomor',
                CURDATE(),
                NOW(),
                'Menunggu'
            )
        ");

    ?>
    ```php
    <!DOCTYPE html>
    <html lang="id">
    <head>
    <meta charset="UTF-8">
    <title>Cetak Antrian</title>

    <style>

    @page{
        size:80mm auto;
        margin:0;
    }

    body{
        width:80mm;
        margin:0 auto;
        padding:10px;
        text-align:center;
        font-family:Arial, sans-serif;
    }

    .logo{
        font-size:40px;
        margin-bottom:5px;
    }

    .nama{
        font-size:18px;
        font-weight:bold;
    }

    .garis{
        border-top:1px dashed #000;
        margin:10px 0;
    }

    .poli{
        font-size:16px;
        font-weight:bold;
    }

    .nomor{
        font-size:52px;
        font-weight:bold;
        margin:15px 0;
    }

    .waktu{
        font-size:11px;
    }

    .pesan{
        margin-top:10px;
        font-size:11px;
    }

    .btn{
        margin-top:20px;
    }

    .btn button{
        padding:10px 15px;
        border:none;
        background:#1976d2;
        color:white;
        border-radius:5px;
        cursor:pointer;
    }

    @media print{
        .btn{
            display:none;
        }
    }

    </style>

    <script>

    window.onload=function(){

        window.print();

        setTimeout(function(){
            window.location='index.php';
        },3000);

    }

    </script>

    </head>
    <body>

    <div class="logo">
    🏥
    </div>

    <div class="nama">
    PUSKESMAS KALIDONI
    </div>

    <div class="garis"></div>

    <div class="poli">
    <?= strtoupper($dataPoli['nama_poli']) ?>
    </div>

    <div class="nomor">
    <?= $nomor ?>
    </div>

    <div class="waktu">
    <?= date('d-m-Y H:i:s') ?>
    </div>

    <div class="garis"></div>

    <div class="pesan">
    Silakan menunggu panggilan petugas pendaftaran
    </div>

    <div class="pesan">
    Terima Kasih
    </div>

    <div class="btn">
    <button onclick="window.print()">
    Cetak Ulang
    </button>
    </div>

    </body>
    </html>

    <?php
    exit;
    }
    ?>
    ```


    <!DOCTYPE html>
    <html lang="id">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Puskesmas Kalidoni</title>

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>

    *{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
    }

    body{
    min-height:100vh;
    background:linear-gradient(135deg,#e3f2fd,#64b5f6,#1976d2);
    display:flex;
    flex-direction:column;
    }

    .container{
    flex:1;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    padding:25px;
    }

    .header-puskes{
    display:flex;
    align-items:center;
    gap:25px;
    margin-bottom:40px;
    }

    .logo-puskes{
    width:100px;
    height:100px;
    border-radius:50%;
    background:linear-gradient(135deg,#1565c0,#42a5f5);
    display:flex;
    justify-content:center;
    align-items:center;
    border:4px solid rgba(255,255,255,.8);
    }

    .logo-puskes i{
    font-size:45px;
    color:white;
    }

    h1{
    color:white;
    font-size:46px;
    font-weight:800;
    }

    .subtitle{
    color:white;
    margin-top:5px;
    }

    .menu{
    width:100%;
    max-width:1100px;
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:20px;
    }

    .menu a{
    text-decoration:none;
    }

    .card{
    background:white;
    border-radius:20px;
    padding:25px 15px;
    min-height:170px;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    text-align:center;
    box-shadow:0 10px 25px rgba(0,0,0,.12);
    transition:.3s;
    }

    .card:hover{
    transform:translateY(-8px);
    }

    .card i{
    font-size:42px;
    margin-bottom:15px;
    }

    .card span{
    font-size:17px;
    font-weight:700;
    color:#1f2937;
    }

    .umum{border-top:6px solid #1565c0;}
    .ispa{border-top:6px solid #43a047;}
    .lansia{border-top:6px solid #8e24aa;}
    .kia{border-top:6px solid #ec407a;}
    .gigi{border-top:6px solid #fb8c00;}
    .tb{border-top:6px solid #e53935;}
    .kb{border-top:6px solid #00897b;}

    .umum i{color:#1565c0;}
    .ispa i{color:#43a047;}
    .lansia i{color:#8e24aa;}
    .kia i{color:#ec407a;}
    .gigi i{color:#fb8c00;}
    .tb i{color:#e53935;}
    .kb i{color:#00897b;}

    .footer{
    background:#0d47a1;
    color:white;
    text-align:center;
    padding:15px;
    }

    @media(max-width:768px){

    .menu{
    grid-template-columns:repeat(2,1fr);
    }

    .header-puskes{
    flex-direction:column;
    text-align:center;
    }

    h1{
    font-size:30px;
    }

    }
    </style>
    </head>

    <body>

    <div class="container">

    <div class="header-puskes">

    <div class="logo-puskes">
    <i class="fas fa-hospital"></i>
    </div>

    <div>
    <h1>PUSKESMAS KALIDONI</h1>
    <div class="subtitle">
    Pelayanan Cepat • Ramah • Profesional
    </div>
    </div>

    </div>

    <div class="menu">

    <a href="?poli=1">
    <div class="card umum">
    <i class="fas fa-user-doctor"></i>
    <span>POLI UMUM</span>
    </div>
    </a>

    <a href="?poli=2">
    <div class="card ispa">
    <i class="fas fa-lungs-virus"></i>
    <span>POLI ISPA</span>
    </div>
    </a>

    <a href="?poli=3">
    <div class="card lansia">
    <i class="fas fa-wheelchair"></i>
    <span>POLI LANSIA</span>
    </div>
    </a>

    <a href="?poli=4">
    <div class="card kia">
    <i class="fas fa-female"></i>
    <span>POLI KIA</span>
    </div>
    </a>

    <a href="?poli=5">
    <div class="card gigi">
    <i class="fas fa-tooth"></i>
    <span>POLI GIGI</span>
    </div>
    </a>

    <a href="?poli=6">
    <div class="card tb">
    <i class="fas fa-bacteria"></i>
    <span>POLI KUSUMA TB</span>
    </div>
    </a>

    <a href="?poli=7">
    <div class="card kb">
    <i class="fas fa-baby"></i>
    <span>POLI KB</span>
    </div>
    </a>

    </div>

    </div>

    <div class="footer">
    © 2025 Puskesmas Kalidoni
    </div>

    </body>
    </html>