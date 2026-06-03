<?php

interface MetodePembayaran{
    public function getMetode();
}

class User{
    public $nama;
    public $noHp;

    const STATUS = "MEMBER";

    public function __construct($nama, $noHp){
        $this->nama = $nama;
        $this->noHp = $noHp;
    }

    public function getNama(){
        return $this->nama;
    }

    public function getStatus(){
        return self::STATUS;
    }
}

class Pelanggan extends User{
    public $poin = 0;

    public function getStatus(){
        return parent::getStatus();
    }

    public function tambahPoin($totalBayar){
        $this->poin += floor($totalBayar / 10000);
    }
}

class Layanan{
    public $layanan;

    public function __construct($layanan){
        $this->layanan = $layanan;
    }

    public function getJenisLayanan(){
        return $this->layanan;
    }

    public function getTarif(){

    if($this->layanan == "GoRide Regular"){
        return 2500;
    }

    elseif($this->layanan == "GoRide Prioritas"){
        return 3000;
    }

    elseif($this->layanan == "GoCar"){
        return 4500;
    }

    elseif($this->layanan == "GoCar XL"){
        return 6000;
    }

    elseif($this->layanan == "GoFood"){
        return 2000;
    }

    else{
        return 0;
    }
}
}

class Voucher{

    public $kodeVoucher;
    public $diskonPersen;

    public function __construct($kodeVoucher){
        $this->kodeVoucher = $kodeVoucher;

        if($kodeVoucher == "Hemat10"){
            $this->diskonPersen = 10;
        }
        elseif($kodeVoucher == "Hemat20"){
            $this->diskonPersen = 20;
        }
        elseif($kodeVoucher == "Hemat30"){
            $this->diskonPersen = 30;
        }
        else{
            $this->diskonPersen = 0;
        }
    }

    public function hitungDiskon(){
        return $this->diskonPersen;
    }
}

class Pembayaran implements MetodePembayaran{

    public function getMetode(){
        return "Pembayaran";
    }

    public function getBiayaAdmin(){
        return 0;
    }
}

class EWallet extends Pembayaran{

    public function getMetode(){
        return "E-Wallet";
    }

    public function getBiayaAdmin(){
        return 1000;
    }
}

class TransferBank extends Pembayaran{

    public function getMetode(){
        return "Transfer Bank";
    }

    public function getBiayaAdmin(){
        return 2500;
    }
}

class Cash extends Pembayaran{

    public function getMetode(){
        return "Cash";
    }

    public function getBiayaAdmin(){
        return 0;
    }
}

class Transaksi{

    public $pelanggan;
    public $layanan;
    public $pembayaran;
    public $voucher;
    public $jarakTempuh;

    private static $totalTransaksi = 0;

    public function __construct(
        $pelanggan,
        $layanan,
        $pembayaran,
        $voucher,
        $jarakTempuh
    ){
        $this->pelanggan = $pelanggan;
        $this->layanan = $layanan;
        $this->pembayaran = $pembayaran;
        $this->voucher = $voucher;
        $this->jarakTempuh = $jarakTempuh;

        self::$totalTransaksi++;
    }

    public static function getTotalTransaksi(){
        return self::$totalTransaksi;
    }

    public function hitungSubTotal(){
        return $this->jarakTempuh * $this->layanan->getTarif();
    }

    public function hitungDiskonMember(){

        $subtotal = $this->hitungSubTotal();

        if($subtotal > 50000){
            return $subtotal * 0.05;
        }

        return 0;
    }

    public function hitungDiskonVoucher(){

        $subtotal = $this->hitungSubTotal();
        $persen = $this->voucher->hitungDiskon();

        return $subtotal * ($persen / 100);
    }

    public function hitungBiayaAdmin(){
        return $this->pembayaran->getBiayaAdmin();
    }

    public function hitungTotal(){

        return $this->hitungSubTotal()
            - $this->hitungDiskonMember()
            - $this->hitungDiskonVoucher()
            + $this->hitungBiayaAdmin();
    }
}
if(isset($_POST['kirim'])){
    //untuk mendeklarasi
     
    $nama = $_POST['nama'];
    $noHp = $_POST['noHp'];
    $jarak = $_POST['jarak'];
    $layanan = $_POST['layanan'];
    $voucher = $_POST['voucher'];
    $metode = $_POST['metode'];
    if(empty($nama)){
        $error = "Nama tidak boleh kosong";
    }elseif(strlen($noHp) < 10){
        $error = "Nomor HP minimal 10 digit";
    }elseif($jarak <= 0){
    $error = "Jarak harus lebih dari 0";
    }
        if($metode == "E-Wallet"){
            $objPembayaran = new EWallet();
        }elseif($metode == "Transfer Bank"){
            $objPembayaran = new TransferBank();
        }else{
            $objPembayaran = new Cash();
        }

        $pelanggan = new Pelanggan($nama,$noHp);
        $objLayanan = new Layanan($layanan);
        $objVoucher = new Voucher($voucher);
        $transaksi = new Transaksi(
            $pelanggan,
            $objLayanan,
            $objPembayaran,
            $objVoucher,
            $jarak
);
    
        $total = $transaksi->hitungTotal();
        $pelanggan->tambahPoin($total);

    }
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sistem Ojek Online</title>
    <style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Poppins,sans-serif;
}

body{
    background: whitesmoke;
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.container{
    width:100%;
    display:flex;
    justify-content:center;
}

.card{
    width:400px;
    background:white;
    padding:25px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.2);
}

.card h2{
    text-align:center;
    margin-bottom:20px;
}
label{
    display:block;
    margin-top:10px;
    margin-bottom:5px;
}

input,select{
    width:100%;
    padding:10px;
    border:1px solid #ccc;
    border-radius:5px;
}

button{
    width:100%;
    margin-top:20px;
    padding:12px;
    background:green;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;
}
</style>
</head>
<body>
<div class="container">
    <div class="card">

        <h2>Sistem Ojek Online</h2>

        <form method="POST">

            <label>Nama</label>
            <input type="text" name="nama">

            <label>No HP</label>
            <input type="text" name="noHp" required>

            <label>Jarak Tempuh</label>
            <input type="number" name="jarak" required>

            <label>Layanan</label>
            <select name="layanan">
                <option>GoRide Regular</option>
                <option>GoRide Prioritas</option>
                <option>GoCar</option>
                <option>GoCar XL</option>
                <option>GoFood</option>
            </select>

            <label>Voucher</label>
            <select name="voucher">
                <option>Hemat10</option>
                <option>Hemat20</option>
                <option>Hemat30</option>
            </select>

            <label>Metode Pembayaran</label>
            <select name="metode">
                <option>E-Wallet</option>
                <option>Transfer Bank</option>
                <option>Cash</option>
            </select>

            <button type="submit" name="kirim">
                Pesan
            </button>
        
        <?php
        if(!empty($error)){
            echo "<p style='color:red'>$error</p>";
            //untuk menampilkan error
        }
        ?>
    <?php
        if(isset($_POST['kirim'])){
            //untuk menampilkan struk

    echo "<br><br>";
    echo "<center><h3>STRUK TRANSAKSI</center></h3><br>";
    echo "Nama : ".$pelanggan->getNama()."<br>";
    echo "Status : ".$pelanggan->getStatus()."<br>";
    echo "Layanan : ".$objLayanan->getJenisLayanan()."<br>";
    echo "Jarak : ".$jarak." Km<br>";
    echo "Subtotal : Rp ".number_format($transaksi->hitungSubTotal(),0,",",".")."<br>";
    echo "Diskon Member : Rp ".number_format($transaksi->hitungDiskonMember(),0,",",".")."<br>";
    echo "Diskon Voucher : Rp ".number_format($transaksi->hitungDiskonVoucher(),0,",",".")."<br>";
    echo "Biaya Admin : Rp ".number_format($transaksi->hitungBiayaAdmin(),0,",",".")."<br>";
    echo "Total Bayar : Rp ".number_format($total,0,",",".")."<br>";
    echo "Poin Reward : ".$pelanggan->poin."<br>";
    echo "Metode Pembayaran : ".$objPembayaran->getMetode()."<br>";
    echo "Total Transaksi : ".Transaksi::getTotalTransaksi();
}
?>
        </form>

    </div>
</div>
</body>
</html>
```
