
<?php
$base_url = 'http://localhost/dagang_html/gambar/'
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Snack Corner - Risol & Kue Enak</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

body{
    background:#fff8f0;
}



header h1{
    font-size:3rem;
}

header p{
    margin-top:10px;
    font-size:1.2rem;
}

.container{
    width:90%;
    margin:auto;
    padding:40px 0;
}

.menu{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:25px;
}

.card{
    background:white;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 5px 15px rgba(0,0,0,0.15);
    transition:0.3s;
}

.card:hover{
    transform:translateY(-10px);
}

.card img{
    width:100%;
    height:220px;
    object-fit:cover;
}

.card-content{
    padding:20px;
    text-align:center;
}

.card h3{
    margin-bottom:10px;
}

.price{
    color:#ff6600;
    font-size:1.3rem;
    font-weight:bold;
    margin-bottom:15px;
}

.btn{
    display:inline-block;
    text-decoration:none;
    background:#25D366;
    color:white;
    padding:12px 20px;
    border-radius:50px;
    transition:0.3s;
}

.btn:hover{
    background:#128C7E;
}

footer{
    background:#333;
    color:white;
    text-align:center;
    padding:20px;
    margin-top:50px;
}

/* Floating WA */
.wa-float{
    position:fixed;
    width:65px;
    height:65px;
    bottom:20px;
    right:20px;
    background:#25D366;
    color:white;
    border-radius:50%;
    text-align:center;
    font-size:35px;
    line-height:65px;
    box-shadow:2px 2px 10px rgba(0,0,0,0.3);
    z-index:100;
    text-decoration:none;
}

.wa-float:hover{
    background:#128C7E;
}
</style>
</head>

<body>
<header>
    <div class="banner">
    <img src="<?= $base_url?>/Header banner fix.png" alt="Banner Kuliner" width="100%; height"auto>
</div>

</header>

<div class="container">

    <div class="menu">

        <div class="card">
            <img src="<?= $base_url?>/Risol mayo.png" alt="">
            <div class="card-content">
                <h3>Risol Mayo</h3>
                <div class="price">Rp 4.000 / pcs</div>
                <a href="https://wa.me/6282113868334?text=Saya%20ingin%20pesan%20Risol%20Mayo"
                class="btn">
                <i class="fab fa-whatsapp"></i> Pesan
                </a>
            </div>
        </div>

        <div class="card">
            <img src="<?= $base_url?>Risol ayam.png" alt="">
            <div class="card-content">
                <h3>Risol Ayam</h3>
                <div class="price">Rp 4.000</div>
                <a href="https://wa.me/6282113868334?text=Saya%20ingin%20pesan%20Risol%20Ayam"
                class="btn">
                <i class="fab fa-whatsapp"></i> Pesan
                </a>
            </div>
        </div>

        <div class="card">
            <img src="<?= $base_url?>Pastel ayam.png" alt="">
            <div class="card-content">
                <h3>Pastel Ayam</h3>
                <div class="price">Rp 5.000</div>
                <a href="https://wa.me/6282113868334?text=Saya%20ingin%20pesan%20Pastel%20Ayam"
                class="btn">
                <i class="fab fa-whatsapp"></i> Pesan
                </a>
            </div>
        </div>

        <div class="card">
            <img src="<?= $base_url?>Lemper ayam.png" alt="">
            <div class="card-content">
                <h3>Lemper Ayam</h3>
                <div class="price">Rp 4.000</div>
                <a href="https://wa.me/6282113868334?text=Saya%20ingin%20pesan%20Lemper%20Ayam"
                class="btn">
                <i class="fab fa-whatsapp"></i> Pesan
                </a>
            </div>
        </div>
<div class="card">
            <img src="<?= $base_url?>Sosis Solo.png" alt="">
            <div class="card-content">
                <h3>Sosis Solo</h3>
                <div class="price">Rp 4.000</div>
                <a href="https://wa.me/6282113868334?text=Saya%20ingin%20pesan%20Sosis%20Solo"
                class="btn">
                <i class="fab fa-whatsapp"></i> Pesan
                </a>
            </div>
        </div>
<div class="card">
            <img src="<?= $base_url?>Pisang coklat.png" alt="">
            <div class="card-content">
                <h3>Pisang Coklat</h3>
                <div class="price">Rp 4.000</div>
                <a href="https://wa.me/6282113868334?text=Saya%20ingin%20pesan%20Pisang%20Coklat"
                class="btn">
                <i class="fab fa-whatsapp"></i> Pesan
                </a>
            </div>
        </div>
<div class="card">
            <img src="<?= $base_url?>kue sus.png" alt="">
            <div class="card-content">
                <h3>Kue Sus</h3>
                <div class="price">Rp 4.000</div>
                <a href="https://wa.me/6282113868334?text=Saya%20ingin%20pesan%20Kue%20Sus"
                class="btn">
                <i class="fab fa-whatsapp"></i> Pesan
                </a>
            </div>
        </div>
<div class="card">
            <img src="<?= $base_url?>pie susu.png" alt="">
            <div class="card-content">
                <h3>Pie Susu</h3>
                <div class="price">Rp 5.000</div>
                <a href="https://wa.me/6282113868334?text=Saya%20ingin%20pesan%20Pie%20Susu"
                class="btn">
                <i class="fab fa-whatsapp"></i> Pesan
                </a>
            </div>
        </div>
<div class="card">
            <img src="<?= $base_url?>kroket keju.png" alt="">
            <div class="card-content">
                <h3>Kroket Kentang</h3>
                <div class="price">Rp 5.000</div>
                <a href="https://wa.me/6282113868334?text=Saya%20ingin%20pesan%20Kroket%20Keju"
                class="btn">
                <i class="fab fa-whatsapp"></i> Pesan
                </a>
            </div>
        </div>
<div class="card">
            <img src="<?= $base_url?>Martabak.png" alt="">
            <div class="card-content">
                <h3>Martabak Telor</h3>
                <div class="price">Rp 5.000</div>
                <a href="https://wa.me/6282113868334?text=Saya%20ingin%20pesan%20Martabak%20Telor"
                class="btn">
                <i class="fab fa-whatsapp"></i> Pesan
                </a>
            </div>
        </div>
<div class="card">
            <img src="<?= $base_url?>donat Gula.png" alt="">
            <div class="card-content">
                <h3>Donat</h3>
                <div class="price">Rp 5.000</div>
                <a href="https://wa.me/6282113868334?text=Saya%20ingin%20pesan%20Donat"
                class="btn">
                <i class="fab fa-whatsapp"></i> Pesan
                </a>
            </div>
        </div>
<div class="card">
            <img src="<?= $base_url?>Donat keju.png" alt="">
            <div class="card-content">
                <h3>Donat Keju</h3>
                <div class="price">Rp 5.000</div>
                <a href="https://wa.me/6282113868334?text=Saya%20ingin%20pesan%20Donat%20keju"
                class="btn">
                <i class="fab fa-whatsapp"></i> Pesan
                </a>
            </div>
        </div>

    </div>

</div>

<footer>
    <h3>📍 Menerima Pesanan Harian & Acara</h3>
    <p>Hubungi kami melalui WhatsApp</p>
    <p>Kami hanya menerima pesanan dari wilayah Cirebon dan sekitarnya</p>
</footer>

<a class="wa-float"
href="https://wa.me/6282113868334?text=Halo%20saya%20ingin%20memesan%20snack">
<i class="fab fa-whatsapp"></i>
</a>

</body>
</html>
</body>
</html>