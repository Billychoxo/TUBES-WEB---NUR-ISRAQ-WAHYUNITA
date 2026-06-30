<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); }
include 'config/database.php';

if (!isset($_SESSION['username']) || !isset($_GET['token']) || $_GET['token'] !== session_id()) {
    header("Location: login.php"); exit;
}

$id = mysqli_real_escape_string($conn, $_GET['id']);
$res = mysqli_query($conn, "SELECT * FROM produk WHERE id = '$id'");
$data = mysqli_fetch_assoc($res);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_produk']);
    $kategori = $_POST['kategori'];
    $hewan = $_POST['jenis_hewan'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    $uq = "UPDATE produk SET nama_produk='$nama', kategori='$kategori', jenis_hewan='$hewan', harga='$harga', stok='$stok', deskripsi='$deskripsi' WHERE id='$id'";
    if (mysqli_query($conn, $uq)) {
        header("Location: dashboard.php?token=" . session_id()); exit;
    }
}
include 'includes/header.php';
?>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 85vh;">
    <div class="form-box w-100">
        <h3 class="text-center fw-bold mb-4 text-dark">Edit Detail Produk</h3>
        <form action="" method="POST">
            <div class="mb-3">
                <label class="form-label fw-medium">Nama Produk</label>
                <input type="text" name="nama_produk" class="form-control" value="<?= htmlspecialchars($data['nama_produk']); ?>" required>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-medium">Kategori</label>
                    <select name="kategori" class="form-select" required>
                        <option value="Makanan" <?= $data['kategori'] == 'Makanan' ? 'selected' : ''; ?>>Makanan</option>
                        <option value="Alat" <?= $data['kategori'] == 'Alat' ? 'selected' : ''; ?>>Alat</option>
                        <option value="Mainan" <?= $data['kategori'] == 'Mainan' ? 'selected' : ''; ?>>Mainan</option>
                        <option value="Pernak-Pernik" <?= $data['kategori'] == 'Pernak-Pernik' ? 'selected' : ''; ?>>Pernak-Pernik</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Jenis Hewan</label>
                    <select name="jenis_hewan" class="form-select" required>
                        <option value="Anjing" <?= $data['jenis_hewan'] == 'Anjing' ? 'selected' : ''; ?>>Anjing</option>
                        <option value="Kucing" <?= $data['jenis_hewan'] == 'Kucing' ? 'selected' : ''; ?>>Kucing</option>
                        <option value="Kelinci" <?= $data['jenis_hewan'] == 'Kelinci' ? 'selected' : ''; ?>>Kelinci</option>
                        <option value="Burung" <?= $data['jenis_hewan'] == 'Burung' ? 'selected' : ''; ?>>Burung</option>
                        <option value="Hamster" <?= $data['jenis_hewan'] == 'Hamster' ? 'selected' : ''; ?>>Hamster</option>
                    </select>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-medium">Harga (Rp)</label>
                    <input type="number" name="harga" class="form-control" value="<?= $data['harga']; ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Stok</label>
                    <input type="number" name="stok" class="form-control" value="<?= $data['stok']; ?>" required>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label fw-medium">Deskripsi Spesifikasi</label>
                <textarea name="deskripsi" rows="3" class="form-control" required><?= htmlspecialchars($data['deskripsi']); ?></textarea>
            </div>
            <button type="submit" class="btn btn-cute-purple w-100 py-2 rounded-pill fw-bold">Update Inventori</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>