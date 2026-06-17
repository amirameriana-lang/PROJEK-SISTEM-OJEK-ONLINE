<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>GOJEK</title>
    <style>
        body{
            background:#1e293b;
            font-family: Arial;
        }

        .box{
            width:500px;
            margin:50px auto;
            padding:20px;
            background:white;
            border-radius:10px;
            border:1px solid black;
        }

        input, select{
            width:100%;
            padding:8px;
            margin:5px 0 10px;
        }

        button{
            width:100%;
            padding:10px;
            background:#3b82f6;
            color:white;
            border:none;
            cursor:pointer;
        }

        button:hover{
            background:#2563eb;
        }
    </style>
</head>
<body>

<div class="box">

<h2 style="text-align:center;">OJEK ONLINE</h2>

<form method="post">
    Nama:
    <input type="text" name="nama">

    No HP:
    <input type="text" name="hp">

    Layanan:
    <select name="layanan">
        <option value="goride">GoRide</option>
        <option value="goride prio">GoRide Prio</option>
        <option value="gocar">GoCar</option>
        <option value="gocar xl">GocarXl</option>
        <option value="gofood">GoFood</option>
    </select>

    Bayar:
    <select name="bayar">
        <option value="cash">Cash</option>
        <option value="ewallet">E-Wallet</option>
        <option value="transfer">Transfer</option>
    </select>

    Jarak (km):
    <input type="number" name="jarak">

    <button type="submit" name="proses">Pesan</button>
</form>

<?php

class User {
    protected $nama;
    protected $noHP;

    function __construct($nama,$noHP){
        $this->nama = $nama;
        $this->noHP = $noHP;
    }

    function getNama(){
        return $this->nama;
    }

    function getNoHP(){
        return $this->noHP;
    }
}

class Pelanggan extends User {
    private $poin = 0;

    function tambahPoin($total){
        $this->poin += floor($total/10000);
    }

    function getPoin(){
        return $this->poin;
    }
}

class Layanan {
    private $tarif;

    function __construct($jenis){
        if($jenis=="goride") $this->tarif=2500;
        elseif($jenis=="goride prio") $this->tarif=3000;
        elseif($jenis=="gocar") $this->tarif=4500;
        elseif($jenis=="gocar xl") $this->tarif=5000;
        elseif($jenis=="gofood") $this->tarif=6000;
    }

    function getTarif(){
        return $this->tarif;
    }
}

class Pembayaran {
    private $metode;

    function __construct($metode){
        $this->metode = $metode;
    }

    function biayaAdmin(){
        if($this->metode=="ewallet") return 1000;
        elseif($this->metode=="transfer") return 2500;
        else return 0;
    }
}

class Transaksi {
    private $pelanggan;
    private $layanan;
    private $bayar;
    private $jarak;

    function __construct($p,$l,$b,$j){
        $this->pelanggan = $p;
        $this->layanan = $l;
        $this->bayar = $b;
        $this->jarak = $j;
    }

    function hitungTotal(){

        $subtotal = $this->jarak * $this->layanan->getTarif();
        $diskon = ($subtotal > 50000) ? $subtotal * 0.05 : 0;
        $admin = $this->bayar->biayaAdmin();

        $total = $subtotal - $diskon + $admin;

        $this->pelanggan->tambahPoin($total);

        return [
            "nama" => $this->pelanggan->getNama(),
            "hp" => $this->pelanggan->getNoHP(),
            "subtotal" => $subtotal,
            "diskon" => $diskon,
            "admin" => $admin,
            "total" => $total,
            "poin" => $this->pelanggan->getPoin()
        ];
    }
}

$error = "";
$hasil = null;

if(isset($_POST['proses'])){

    if(strlen($_POST['hp']) < 8){
        $error = "No HP harus minimal 8 digit!";
    } else {
        $p = new Pelanggan($_POST['nama'], $_POST['hp']);
        $l = new Layanan($_POST['layanan']);
        $b = new Pembayaran($_POST['bayar']);
        $t = new Transaksi($p,$l,$b,$_POST['jarak']);
        $hasil = $t->hitungTotal();
    }
}


if($hasil){
?>

<hr>
<h3>Hasil Transaksi</h3>

Nama : <?= $hasil['nama'] ?><br>
No HP : <?= $hasil['hp'] ?><br>
Subtotal : Rp <?= $hasil['subtotal'] ?><br>
Diskon : Rp <?= $hasil['diskon'] ?><br>
Admin : Rp <?= $hasil['admin'] ?><br>
<b>Total : Rp <?= $hasil['total'] ?></b><br>
Poin : <?= $hasil['poin'] ?>

<?php } ?>

</div>

</body>
</html>