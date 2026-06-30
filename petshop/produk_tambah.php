<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); }
include 'config/database.php';

if (!isset($_SESSION['username']) || !isset($_GET['token']) || $_GET['token'] !== session_id()) {
    header("Location: login.php"); exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_produk']);
    $kategori = $_POST['kategori'];
    $hewan = $_POST['jenis_hewan'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    $q = "INSERT INTO produk (nama_produk, kategori, jenis_hewan, harga, stok, deskripsi) VALUES ('$nama', '$kategori', '$hewan', '$harga', '$stok', '$deskripsi')";
    if (mysqli_query($conn, $q)) {
        header("Location: dashboard.php?token=" . session_id()); exit;
    }
}
include 'includes/header.php';
?>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 85vh;">
    <div class="form-box w-100">
        <h3 class="text-center fw-bold mb-4 text-dark">Tambah Produk Baru</h3>
        <form action="" method="POST">
            <div class="mb-3">
                <label class="form-label fw-medium">Nama Produk</label>
                <input type="text" name="nama_produk" class="form-control" required>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-medium">Kategori</label>
                    <select name="kategori" class="form-select" required>
                        <option value="Makanan">Makanan</option>
                        <option value="Alat">Alat</option>
                        <option value="Mainan">Mainan</option>
                        <option value="Pernak-Pernik">Pernak-Pernik</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Jenis Hewan</label>
                    <select name="jenis_hewan" class="form-select" required>
                        <option value="Anjing">Anjing</option>
                        <option value="Kucing">Kucing</option>
                        <option value="Kelinci">Kelinci</option>
                        <option value="Burung">Burung</option>
                        <option value="Hamster">Hamster</option>
                    </select>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-medium">Harga (Rp)</label>
                    <input type="number" name="harga" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Stok Awal</label>
                    <input type="number" name="stok" class="form-control" required>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label fw-medium">Deskripsi Spesifikasi</label>
                <textarea name="deskripsi" rows="3" class="form-control" required></textarea>
            </div>
            <button type="submit" class="btn btn-cute-purple w-100 py-2 rounded-pill fw-bold">Simpan ke Inventori</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>