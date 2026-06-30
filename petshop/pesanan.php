<?php
session_start();
include 'config/database.php';

// Pastikan hanya admin yang bisa akses
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit; }

// Logika Update Status
if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $status = mysqli_real_escape_string($conn, $_GET['status']);
    mysqli_query($conn, "UPDATE transaksi SET status='$status' WHERE id='$id'");
    header("Location: pesanan.php?token=" . session_id()); exit;
}

include 'includes/header.php';
$orders = mysqli_query($conn, "SELECT t.*, p.nama_produk FROM transaksi t JOIN produk p ON t.id_produk = p.id ORDER BY t.waktu_transaksi DESC");
?>

<div class="container py-5" style="min-height: 80vh;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Daftar Pesanan Pelanggan</h2>
        <a href="dashboard.php?token=<?= session_id(); ?>" class="btn btn-outline-dark rounded-pill px-4">Kembali ke Dashboard</a>
    </div>

    <div class="table-responsive bg-white p-4 shadow-sm rounded-4">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Waktu</th><th>Pembeli</th><th>Produk</th><th>Total</th><th>Status</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while($o = mysqli_fetch_assoc($orders)): ?>
                <tr>
                    <td><small class="text-muted"><?= date('d M, H:i', strtotime($o['waktu_transaksi'])); ?></small></td>
                    <td><b><?= htmlspecialchars($o['nama_pembeli']); ?></b><br><small><?= $o['nomor_hp']; ?></small></td>
                    <td><?= htmlspecialchars($o['nama_produk']); ?></td>
                    <td class="fw-bold">Rp <?= number_format($o['total_bayar'],0,',','.'); ?></td>
                    <td><span class="badge bg-<?php echo ($o['status']=='Sampai')?'success':(($o['status']=='Dikirim')?'info':'warning'); ?>"><?= $o['status']; ?></span></td>
                    <td>
                        <div class="btn-group btn-sm">
                            <a href="?id=<?= $o['id']; ?>&status=Dikemas&token=<?= session_id(); ?>" class="btn btn-outline-primary">📦</a>
                            <a href="?id=<?= $o['id']; ?>&status=Dikirim&token=<?= session_id(); ?>" class="btn btn-outline-info">🚚</a>
                            <a href="?id=<?= $o['id']; ?>&status=Sampai&token=<?= session_id(); ?>" class="btn btn-outline-success">✅</a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include 'includes/footer.php'; ?>