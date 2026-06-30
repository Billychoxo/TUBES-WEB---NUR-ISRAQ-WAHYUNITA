<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); }
include 'config/database.php';

// Cek autentikasi
if (!isset($_SESSION['username']) || !isset($_GET['token']) || $_GET['token'] !== session_id()) {
    session_unset(); session_destroy();
    header("Location: login.php"); exit;
}

$result = mysqli_query($conn, "SELECT * FROM produk ORDER BY id DESC");
include 'includes/header.php';
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark">Inventory Management Dashboard</h2>
            <p class="text-muted mb-0">Kelola ketersediaan stok dan lihat pesanan pelanggan.</p>
        </div>
        <div>
            <a href="pesanan.php?token=<?= session_id(); ?>" class="btn btn-outline-primary px-4 rounded-pill me-2">Lihat Pesanan</a>
            <a href="produk_tambah.php?token=<?= session_id(); ?>" class="btn btn-cute-purple px-4 rounded-pill">+ Tambah Item Baru</a>
        </div>
    </div>

    <div class="table-responsive bg-white p-4 shadow-sm rounded-3">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td class="fw-bold"><?= htmlspecialchars($row['nama_produk']); ?></td>
                    <td><?= $row['kategori']; ?></td>
                    <td class="text-success fw-bold">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                    <td><b><?= $row['stok']; ?></b> pcs</td>
                    <td class="text-center">
                        <a href="produk_edit.php?id=<?= $row['id']; ?>&token=<?= session_id(); ?>" class="btn btn-sm btn-outline-warning rounded-pill px-3">Edit</a>
                        <a href="produk_hapus.php?id=<?= $row['id']; ?>&token=<?= session_id(); ?>" onclick="return confirm('Hapus item?')" class="btn btn-sm btn-outline-danger rounded-pill px-3">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>