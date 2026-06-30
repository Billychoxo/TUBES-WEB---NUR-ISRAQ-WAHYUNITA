<?php 
include 'config/database.php';
include 'includes/header.php'; 

$sukses_beli = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['proses_checkout'])) {
    $id_prod = $_POST['id_produk'];
    $pembeli = mysqli_real_escape_string($conn, $_POST['nama_pembeli']);
    $hp = mysqli_real_escape_string($conn, $_POST['nomor_hp']);
    $lokasi = mysqli_real_escape_string($conn, $_POST['lokasi_kirim']);
    $metode = $_POST['metode_bayar'];
    $total = $_POST['total_bayar'];

    $insert_tr = mysqli_query($conn, "INSERT INTO transaksi (id_produk, nama_pembeli, nomor_hp, lokasi_kirim, metode_bayar, total_bayar) VALUES ('$id_prod', '$pembeli', '$hp', '$lokasi', '$metode', '$total')");
    
    if ($insert_tr) {
        mysqli_query($conn, "UPDATE produk SET stok = stok - 1 WHERE id = '$id_prod'");
        $sukses_beli = "Pesanan atas nama <b>$pembeli</b> berhasil diproses! Kurir kami akan segera mengirim barang ke lokasi Anda.";
    }
}

$where_clause = "";
$hewan_aktif = "";
if (isset($_GET['hewan']) && $_GET['hewan'] != '') {
    $hewan = mysqli_real_escape_string($conn, $_GET['hewan']);
    $where_clause = " WHERE jenis_hewan = '$hewan'";
    $hewan_aktif = $hewan;
}

$query = "SELECT * FROM produk" . $where_clause . " ORDER BY id ASC";
$result = mysqli_query($conn, $query);
?>

<!-- 1. HERO CUTE BANNER -->
<div class="hero-cute" style="background-color: #E3F2FD;">
    <div class="hero-blob"></div>
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 position-relative" style="z-index: 3;">
                <span class="text-uppercase fw-bold text-danger small tracking-wider d-block mb-2">⚡ FAST & FREE SHIPPING</span>
                <h1 class="display-3 fw-bold text-dark mb-3" style="line-height: 1.1;">Indestructible<br>Pet Premium Supplies</h1>
                <p class="fs-5 text-muted mb-4" style="max-width: 500px;">Manjakan hewan peliharaan menggemaskan Anda dengan asupan nutrisi terbaik dan mainan interaktif berkualitas dunia.</p>
                <a href="#katalog" class="btn btn-cute-purple btn-lg shadow-sm">Shop Collections <i class="fa-solid fa-bag-shopping ms-2"></i></a>
            </div>
            <div class="col-lg-6 hero-img-container text-center mt-4 mt-lg-0">
                <div class="rounded-circle shadow-lg bg-white mx-auto d-flex align-items-center justify-content-center flex-column" style="width: 280px; height: 280px; border: 8px solid #FFF; background-color: #FFF5F0 !important;">
                    <span style="font-size: 70px;">🐾</span>
                    <h4 class="fw-bold text-dark m-0 mt-2" style="font-family: 'Playfair Display';">Paws & Co.</h4>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 2. GRID BANNER PROMO DINAMIS PASTEL -->
<section class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-dark">Special Offers & Collections</h2>
        <p class="text-muted small">Klik kategori spanduk di bawah untuk memfilter menu pilihan per-hewan secara instan</p>
        <?php if($sukses_beli): ?>
            <div class="alert alert-success alert-dismissible fade show text-center max-width-600 mx-auto mt-3" role="alert">
                🎉 <?= $sukses_beli; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card promo-banner p-4 shadow-sm" style="background-color: #D6EAF8; min-height: 180px;">
                <div class="position-relative z-3 text-dark">
                    <span class="badge bg-white text-primary mb-2 fw-bold">50% OFF</span>
                    <h4 class="fw-bold mb-1">Pet Food & Accessories</h4>
                    <p class="small opacity-90 mb-3">Everything for your pet</p>
                    <a href="index.php?hewan=Kelinci#katalog" class="btn btn-dark btn-sm rounded-pill px-3">Shop Now</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card promo-banner p-4 shadow-sm" style="background-color: #E8F8F5; min-height: 180px;">
                <div class="position-relative z-3 text-dark">
                    <span class="badge bg-success text-white mb-2 fw-bold">FREE SHIPPING</span>
                    <h4 class="fw-bold mb-1">30% Sale Off</h4>
                    <p class="small opacity-90 mb-3">On our latest items</p>
                    <a href="index.php?hewan=Anjing#katalog" class="btn btn-dark btn-sm rounded-pill px-3">Shop Now</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card promo-banner p-4 shadow-sm" style="background-color: #FEF9E7; min-height: 180px;">
                <div class="position-relative z-3 text-dark">
                    <span class="badge bg-warning text-dark mb-2 fw-bold">HEALTHY FORMULA</span>
                    <h4 class="fw-bold mb-1">Parrot Food</h4>
                    <p class="small opacity-90 mb-3">Healthy and organic food</p>
                    <a href="index.php?hewan=Burung#katalog" class="btn btn-dark btn-sm rounded-pill px-3">Explore</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card promo-banner p-4 shadow-sm" style="background-color: #FBEEE6; min-height: 160px;">
                <div class="position-relative z-3 text-dark">
                    <h3 class="fw-bold mb-1">Dog Supplies</h3>
                    <p class="opacity-90 mb-3">Get up to 25% Off on premium gears</p>
                    <a href="index.php?hewan=Anjing#katalog" class="btn btn-dark rounded-pill px-4 btn-sm">Explore 🐶</a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card promo-banner p-4 shadow-sm" style="background-color: #F5EEF8; min-height: 160px;">
                <div class="position-relative z-3 text-dark">
                    <h3 class="fw-bold mb-1">Premium Cat Food</h3>
                    <p class="opacity-90 mb-3">Save 30% on high protein nutrition</p>
                    <a href="index.php?hewan=Kucing#katalog" class="btn btn-dark rounded-pill px-4 btn-sm">Explore 🐱</a>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mt-4">
        <a href="index.php#katalog" class="btn btn-secondary btn-sm rounded-pill px-4">Tampilkan Semua Produk Pilihan</a>
    </div>
</section>

<!-- 3. GRID KATALOG UTAMA -->
<section id="katalog" class="container pb-5">
    <div class="border-top pt-5 mb-4 d-flex justify-content-between align-items-center">
        <h3 class="fw-bold text-dark m-0">🐾 Spring Pet Collection</h3>
        <?php if($hewan_aktif): ?>
            <span class="badge bg-purple-cute px-3 py-2 rounded-pill">Filtered: <b><?= $hewan_aktif; ?></b></span>
        <?php endif; ?>
    </div>

    <div class="row g-4">
        <?php 
        if(mysqli_num_rows($result) > 0): 
            while($row = mysqli_fetch_assoc($result)): 
                
                // Kalkulasi harga coret diskon 15%
                $harga_asli_sebelum_diskon = round($row['harga'] / 0.85);
                $format_harga_coret = "Rp " . number_format($harga_asli_sebelum_diskon, 0, ',', '.');
                $format_harga_sekarang = "Rp " . number_format($row['harga'], 0, ',', '.');

                // Variabel teks gabungan otomatis (Kategori + Jenis Hewan)
                $nama_gabungan = $row['kategori'] . ' ' . $row['jenis_hewan'];
                
                // Menentukan aset vektor ilustrasi, bentuk melengkung (blob), dan warna background gambar berdasarkan Kategori barang asli
                $bg_color = "%23FCE4EC"; 
                // Menggunakan elemen path grafis estetik premium agar tidak monoton
                $graphic_path = "<circle cx='200' cy='120' r='45' fill='%23C2185B' opacity='0.2'/><path d='M180,140 Q200,100 220,140' stroke='%23C2185B' stroke-width='4' fill='none'/>"; 
                
                if ($row['kategori'] == 'Makanan') {
                    $bg_color = "%23FFF3E0";
                    $graphic_path = "<rect x='175' y='85' width='50' height='70' rx='8' fill='%23E65100' opacity='0.3'/><circle cx='200' cy='120' r='12' fill='%23E65100' opacity='0.6'/>";
                } else if ($row['kategori'] == 'Mainan') {
                    $bg_color = "%23EDE7F6";
                    $graphic_path = "<circle cx='200' cy='120' r='35' fill='%235E35B1' opacity='0.3'/><circle cx='185' cy='105' r='6' fill='%23FFF'/><circle cx='215' cy='135' r='6' fill='%23FFF'/>";
                } else if ($row['kategori'] == 'Alat') {
                    $bg_color = "%23E1F5FE";
                    $graphic_path = "<path d='M160,140 L160,100 L200,70 L240,100 L240,140 Z' fill='%230288D1' opacity='0.3'/><rect x='185' y='110' width='30' height='30' fill='%23FFF'/>";
                }

                // Potong string nama produk agar muat rapi di gambar grafis
                $nama_pendek_produk = (strlen($row['nama_produk']) > 22) ? substr($row['nama_produk'], 0, 19) . "..." : $row['nama_produk'];

                $svg_encoded_title = str_replace(' ', '%20', $nama_pendek_produk);
                $svg_encoded_sub = str_replace(' ', '%20', "(" . $nama_gabungan . ")");
                $svg_encoded_price = str_replace(' ', '%20', $format_harga_sekarang);

                // KODE STRUKTUR GAMBAR TERBARU: Menggabungkan grafis produk komersial premium dengan teks dinamis
                $gambar_placeholder = "data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='400' height='250' style='background-color:$bg_color;'>
                    $graphic_path
                    <text x='50%25' y='78%25' font-size='15' font-family='Poppins,sans-serif' font-weight='bold' fill='%231E2229' text-anchor='middle'>$svg_encoded_title</text>
                    <text x='50%25' y='90%25' font-size='12' font-family='Poppins,sans-serif' font-weight='600' fill='%237A42E4' text-anchor='middle'>$svg_encoded_price</text>
                </svg>";
        ?>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card card-pet h-100 p-0 border-0 shadow-sm d-flex flex-column">
                    <div class="position-relative overflow-hidden" style="height: 170px;">
                        <!-- Memanggil gambar grafis komersial baru yang cantik dan modern -->
                        <img src="<?= $gambar_placeholder; ?>" class="w-100 h-100 d-block" alt="Gambar Barang">
                        <span class="position-absolute top-2 start-2 badge bg-danger rounded-pill px-2 py-1 small" style="font-size: 11px;">Save 15%</span>
                    </div>
                    <div class="p-3 d-flex flex-column flex-grow-1">
                        <div class="text-muted small fw-bold text-uppercase mb-1" style="font-size: 11px; color: var(--purple-cute) !important;"><?= $nama_gabungan; ?></div>
                        <h5 class="fw-bold text-dark mb-1" style="font-size: 14px;"><?= htmlspecialchars($row['nama_produk']); ?></h5>
                        <p class="text-muted small flex-grow-1 mb-3" style="font-size: 12px; line-height: 1.4;"><?= htmlspecialchars($row['deskripsi']); ?></p>
                        
                        <div class="pt-2 border-top mt-auto">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="text-muted text-decoration-line-through small" style="font-size: 12px;"><?= $format_harga_coret; ?></span>
                                <span class="badge bg-danger rounded-pill font-weight-bold" style="font-size: 10px;">-15%</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-dark fw-bold" style="font-size: 15px;"><?= $format_harga_sekarang; ?></span>
                                <span class="badge bg-light text-dark border">Stok: <?= $row['stok']; ?></span>
                            </div>
                            <?php if($row['stok'] > 0): ?>
                                <button type="button" class="btn btn-cute-purple w-100 py-1 btn-sm rounded-pill fw-medium" data-bs-toggle="modal" data-bs-target="#modalBeli" onclick="setCheckoutData('<?= $row['id']; ?>', '<?= htmlspecialchars($row['nama_produk'] . ' (' . $nama_gabungan . ')'); ?>', '<?= $row['harga']; ?>')">
                                    <i class="fa-solid fa-cart-shopping me-1"></i> Buy Item
                                </button>
                            <?php else: ?>
                                <button class="btn btn-secondary w-100 py-1 btn-sm rounded-pill disabled">Habis</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; else: ?>
            <p class="text-center text-muted col-12 py-5">Belum ada koleksi item untuk kategori hewan ini.</p>
        <?php endif; ?>
    </div>
</section>

<!-- 4. MODAL SHOPPING CHECKOUT -->
<div class="modal fade" id="modalBeli" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header bg-emerald text-white p-3" style="background-color: var(--purple-cute) !important;">
                <h5 class="modal-title fw-bold text-white" id="modalLabelItem">Proses Pengiriman Produk</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" method="POST" id="formShopping">
                <div class="modal-body p-4">
                    <input type="hidden" name="id_produk" id="chkIdProduk">
                    <input type="hidden" name="total_bayar" id="chkTotalBayar">
                    
                    <div class="mb-3 bg-light p-2 rounded-3">
                        <small class="text-muted d-block">Produk Yang Dibeli:</small>
                        <span class="fw-bold text-dark" id="txtNamaProduk">-</span>
                        <span class="text-danger fw-bold d-block mt-1" id="txtHargaProduk">Rp 0</span>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Lengkap Penerima</label>
                        <input type="text" name="nama_pembeli" id="pembeliNama" class="form-control" placeholder="Contoh: Nur Israq" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nomor WhatsApp Aktif</label>
                        <input type="number" name="nomor_hp" id="pembeliHp" class="form-control" placeholder="Contoh: 0812345678" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Lokasi Alamat Pengiriman Lengkap</label>
                        <textarea name="lokasi_kirim" id="pembeliAlamat" rows="2" class="form-control" placeholder="Nama jalan, nomor rumah, kota..." required></textarea>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Metode Pembayaran Instan</label>
                        <select name="metode_bayar" class="form-select" required>
                            <option value="Cash On Delivery (COD)">Cash On Delivery (COD)</option>
                            <option value="QRIS Dana / OVO Premium">QRIS Dana / OVO Premium</option>
                            <option value="Transfer Bank Mandiri Virtual Account">Transfer Bank Mandiri VA</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer bg-light p-3 border-top">
                    <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="proses_checkout" class="btn btn-cute-purple rounded-pill px-4">Konfirmasi & Bayar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function setCheckoutData(id, nama, harga) {
    document.getElementById('chkIdProduk').value = id;
    document.getElementById('chkTotalBayar').value = harga;
    document.getElementById('txtNamaProduk').innerText = nama;
    
    var formatter = new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0
    });
    document.getElementById('txtHargaProduk').innerText = formatter.format(harga) + " (Termasuk Ongkir Gratis)";
}
</script>

<?php include 'includes/footer.php'; ?>