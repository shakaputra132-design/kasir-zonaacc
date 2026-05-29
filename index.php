```php
<?php
session_start();

$file = "users.txt";
$error = "";

/* REGISTRASI */
if(isset($_POST['daftar'])){

    $email = $_POST['email'];
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $data = file($file, FILE_IGNORE_NEW_LINES);

    $ada = false;

    foreach($data as $d){

        $pecah = explode("|", $d);

        if($pecah[1] == $user){

            $ada = true;

        }

    }

    if($ada){

        $error = "Username sudah dipakai!";

    }else{

        $simpan = $email."|".$user."|".$pass."\n";

        file_put_contents($file, $simpan, FILE_APPEND);

        $error = "Registrasi berhasil!";

    }

}

/* LOGIN */
if(isset($_POST['login'])){

    $user = $_POST['username'];
    $pass = $_POST['password'];

    $data = file($file, FILE_IGNORE_NEW_LINES);

    foreach($data as $d){

        $pecah = explode("|", $d);

        if($pecah[1] == $user && $pecah[2] == $pass){

            $_SESSION['login'] = $user;

        }

    }

}

/* LOGOUT */
if(isset($_GET['logout'])){

    session_destroy();

    header("Location:index.php");

}

/* PRODUK */
$produk = [

    ["Case HP",45000],
    ["Tempered Glass",35000],
    ["Charger",80000]

];

?>

<!DOCTYPE html>
<html>
<head>

<title>Kasir</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<style>

body{

    font-family:Arial;
    background:#eee;
    padding:20px;

}

.box{

    max-width:700px;
    margin:auto;
    background:white;
    padding:20px;
    border-radius:10px;

}

input,button{

    width:100%;
    padding:10px;
    margin-top:10px;

}

.produk{

    border:1px solid #ccc;
    padding:10px;
    margin-top:10px;

}

table{

    width:100%;
    border-collapse:collapse;
    margin-top:20px;

}

table,th,td{

    border:1px solid #ccc;
    padding:10px;

}

</style>

</head>

<body>

<div class="box">

<?php if(!isset($_SESSION['login'])){ ?>

<h2>LOGIN & REGISTRASI</h2>

<p><?= $error ?></p>

<form method="POST">

<input type="email" name="email" placeholder="Email">

<input type="text" name="username" placeholder="Username" required>

<input type="password" name="password" placeholder="Password" required>

<button name="daftar">Daftar</button>

</form>

<hr>

<form method="POST">

<input type="text" name="username" placeholder="Username" required>

<input type="password" name="password" placeholder="Password" required>

<button name="login">Login</button>

</form>

<?php }else{ ?>

<h2>KASIR ZONA ACC</h2>

<p>Login : <?= $_SESSION['login'] ?></p>

<a href="?logout=true">

<button>Logout</button>

</a>

<form method="POST">

<input
type="text"
name="pelanggan"
placeholder="Nama Pelanggan"
required>

<?php foreach($produk as $p){ ?>

<div class="produk">

<input
type="checkbox"
name="produk[]"
value="<?= $p[0] ?>|<?= $p[1] ?>">

<?= $p[0] ?>

- Rp <?= number_format($p[1]) ?>

<br><br>

Qty:

<input
type="number"
name="qty[]"
value="1">

</div>

<?php } ?>

<input
type="number"
name="bayar"
placeholder="Uang Bayar"
required>

<button name="proses">

Proses

</button>

</form>

<?php

if(isset($_POST['proses'])){

$total = 0;

?>

<hr>

<h3>STRUK</h3>

<table>

<tr>

<th>Produk</th>
<th>Qty</th>
<th>Subtotal</th>

</tr>

<?php

foreach($_POST['produk'] as $i => $item){

    $pecah = explode("|",$item);

    $nama = $pecah[0];

    $harga = $pecah[1];

    $qty = $_POST['qty'][$i];

    $sub = $harga * $qty;

    $total += $sub;

?>

<tr>

<td><?= $nama ?></td>

<td><?= $qty ?></td>

<td>Rp <?= number_format($sub) ?></td>

</tr>

<?php } ?>

</table>

<?php

$ppn = $total * 0.05;

$akhir = $total + $ppn;

$kembali = $_POST['bayar'] - $akhir;

?>

<h3>Total : Rp <?= number_format($akhir) ?></h3>

<h3>Kembalian : Rp <?= number_format($kembali) ?></h3>

<?php } ?>

<?php } ?>

</div>

</body>
</html>
```
