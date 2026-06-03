<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Goler - Form Pemesanan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>



<!-- penjelasan codingan after di acc -->
<!-- selain di tambahin styling bagian php saya revisi dikit agar lebih rapi dan bisa disambungin ke css jsnya juga -->
<!-- reverensi css saya ambil dari form pendaftaran di website mulai dari penamaan variabel, kombinasi warna, dan penempatan (width, margin) -->




    <div class="container">
        <div class="card-form">
            <h2 class="teksform">Goler</h2>
            <form method="post" action="" id="form">
                
                <div class="form-group">
                    <label for="nama">Nama:</label>
                    <input type="text" id="nama" name="nama" placeholder="Siapa namanya" required>
                </div>

                <div class="form-group">
                    <label for="noHP">No HP:</label>
                    <input type="number" id="noHP" name="noHP" placeholder="misalnya: 0812345678" required>
                </div>

                <div class="form-group">
                    <label for="jarakTempuh">Jarak Tempuh (km):</label>
                    <input type="number" id="jarakTempuh" name="jarakTempuh" min="1" placeholder="Jarak tempuh perKM" required>
                </div>

                <div class="form-group">
                    <label for="kodeVoucher">Kode Voucher:</label>
                    <input type="text" id="kodeVoucher" name="kodeVoucher" placeholder="Buat yang punya voucer aja">
                </div>

                <div class="form-group">
                    <label for="layanan">Layanan:</label>
                    <select id="layanan" name="layanan">
                        <option value="Goride Reguler">Goride Reguler</option>
                        <option value="Goride Prioritas">Goride Prioritas</option>
                        <option value="Gocar">Gocar</option>
                        <option value="Gocar XL">Gocar XL</option>
                        <option value="Gofood">Gofood</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="metode_pembayaran">Metode Pembayaran:</label>
                    <select id="metode_pembayaran" name="metode_pembayaran">
                        <option value="E-Wallet">E-Wallet</option>
                        <option value="Transfer Bank">Transfer Bank</option>
                        <option value="Cash">Cash</option>
                    </select>
                </div>

                <input id="submit" type="submit" value="Kirim Pesanan">
            </form>
        </div>

        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            class User {
                public $nama, $noHP, $status;

                public function __construct($nama, $noHP) {
                    $this->nama = $nama;
                    $this->noHP = $noHP;
                }
            }

            class Pelanggan extends User {
                public $poin = 0;
                
                public function setStatus($subtotal) {
                    if ($subtotal > 50000) {
                        $this->status = "Member";
                    } else {
                        $this->status = "Bukan Member";
                    }
                }
            }

            class Layanan {
                public $layanan, $tarifKM; 

                public function __construct($layanan) {
                    $this->layanan = $layanan;
                    
                    if ($layanan == "Goride Reguler") {
                        $this->tarifKM = 2500;
                    } elseif ($layanan == "Goride Prioritas") {
                        $this->tarifKM = 3000;
                    } elseif ($layanan == "Gocar") {
                        $this->tarifKM = 4500;
                    } elseif ($layanan == "Gocar XL") {
                        $this->tarifKM = 6000;
                    } elseif ($layanan == "Gofood") {
                        $this->tarifKM = 2000;
                    } else {
                        $this->tarifKM = 0;
                    }
                }
            }

            class Voucher {
                public $kodeVoucher;
                public $diskonPersen = 0; 

                public function __construct($kodeVoucher) {
                    $this->kodeVoucher = strtoupper($kodeVoucher);
                    
                    if ($this->kodeVoucher == "HEMAT10") {
                        $this->diskonPersen = 0.10;
                    } elseif ($this->kodeVoucher == "HEMAT20") {
                        $this->diskonPersen = 0.20;
                    } elseif ($this->kodeVoucher == "HEMAT30") {
                        $this->diskonPersen = 0.30;
                    } else {
                        $this->diskonPersen = 0;
                    }
                }
            }
                
            class Pembayaran { 
                public $metode;
                public $biayaAdmin = 0; 

                public function __construct($metode) {
                    $this->metode = $metode;
                    
                    if ($metode == "E-Wallet") {
                        $this->biayaAdmin = 1000;
                    } elseif ($metode == "Transfer Bank") {
                        $this->biayaAdmin = 2500;
                    } else {
                        $this->biayaAdmin = 0;
                    }
                }
            }

            class Transaksi {
                public $pelanggan, $layanan, $pembayaran, $voucher, $jarakTempuh;
                public $subtotal, $diskon, $biayaAdmin, $total;      

                public function __construct($pelanggan, $layanan, $voucher, $pembayaran, $jarakTempuh) {
                    $this->pelanggan = $pelanggan;
                    $this->layanan = $layanan;
                    $this->voucher = $voucher;
                    $this->pembayaran = $pembayaran;
                    $this->jarakTempuh = $jarakTempuh;
                    $this->hitungSemua();
                }

                private function hitungSemua() {
                    $this->subtotal = $this->layanan->tarifKM * $this->jarakTempuh;
                    $this->pelanggan->setStatus($this->subtotal);
                    
                    if ($this->pelanggan->status == "Member") {
                        $bonusDiskon = 0.05;
                    } else {
                        $bonusDiskon = 0;
                    }

                    $totalPersenDiskon = $this->voucher->diskonPersen + $bonusDiskon;

                    $this->diskon = $this->subtotal * $totalPersenDiskon;
                    $this->biayaAdmin = $this->pembayaran->biayaAdmin;
                    $this->total = $this->subtotal - $this->diskon + $this->biayaAdmin;
                }
            }

            $pelanggan  = new Pelanggan($_POST['nama'], $_POST['noHP']);
            $layanan    = new Layanan($_POST['layanan']);
            $voucher    = new Voucher($_POST['kodeVoucher']);
            $pembayaran = new Pembayaran($_POST['metode_pembayaran']);

            $hasil = new Transaksi($pelanggan, $layanan, $voucher, $pembayaran, $_POST['jarakTempuh']);

            echo '<div class="card-struk animate-appear">';
            echo '<h3>STRUK BELANJA</h3>';
            echo '<div class="struk-line"></div>';
            echo '<table class="struk-table">';
            echo '<tr><td>Nama</td><td>: ' . htmlspecialchars($hasil->pelanggan->nama) . '</td></tr>';
            echo '<tr><td>Status</td><td>: <span class="badge">' . $hasil->pelanggan->status . '</span></td></tr>';
            echo '<tr><td>No HP</td><td>: ' . htmlspecialchars($hasil->pelanggan->noHP) . '</td></tr>';
            echo '<tr><td>Layanan</td><td>: ' . $hasil->layanan->layanan . '</td></tr>';
            echo '<tr><td>Jarak</td><td>: ' . $hasil->jarakTempuh . ' km</td></tr>';
            echo '<tr><td>Tarif / KM</td><td>: Rp ' . number_format($hasil->layanan->tarifKM, 0, ',', '.') . '</td></tr>';
            echo '<tr class="row-separator"><td colspan="2"></td></tr>';
            echo '<tr><td>Subtotal</td><td>: Rp ' . number_format($hasil->subtotal, 0, ',', '.') . '</td></tr>';
            echo '<tr><td>Diskon</td><td>: -Rp ' . number_format($hasil->diskon, 0, ',', '.') . '</td></tr>';
            echo '<tr><td>Biaya Admin</td><td>: Rp ' . number_format($hasil->biayaAdmin, 0, ',', '.') . '</td></tr>';
            echo '<tr class="struk-total"><td>Total Bayar</td><td>: Rp ' . number_format($hasil->total, 0, ',', '.') . '</td></tr>';
            echo '</table>';
            echo '<div class="struk-footer">Terima kasih telah menggunakan Goler!</div>';
            echo '</div>';
        }
?>
    </div>

    <script src="script.js"></script>
</body>
</html>