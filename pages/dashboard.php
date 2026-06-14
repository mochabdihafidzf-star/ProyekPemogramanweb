<?php
// pages/dashboard.php
require_once '../includes/auth_check.php';
require_once '../config/database.php';

// Mengambil Ringkasan Data untuk Dashboard
$total_products = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$total_stock = $pdo->query("SELECT SUM(stock) FROM products")->fetchColumn() ?? 0;
$pending_orders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'Pending'")->fetchColumn();
$completed_orders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'Selesai' AND DATE(order_date) = CURDATE()")->fetchColumn();

// Mengambil Total Pendapatan (Pesanan Selesai)
$revenue_query = "
    SELECT SUM(oi.quantity * oi.price) 
    FROM order_items oi 
    JOIN orders o ON oi.order_id = o.id 
    WHERE o.status = 'Selesai'
";
$total_revenue = $pdo->query($revenue_query)->fetchColumn() ?? 0;

// Mengambil produk yang ditandai Viral
$viral_products = $pdo->query("SELECT * FROM products WHERE is_viral = 1 ORDER BY stock ASC LIMIT 5")->fetchAll();

require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<div class="main-content">
    <div class="mb-5">
        <h3 class="fw-bold mb-1">Halo, <?= htmlspecialchars($_SESSION['username'] ?? 'Staf') ?>! 👋</h3>
        <p class="text-muted">Berikut adalah ringkasan aktivitas gudang TikTok Shop Sukabumi hari ini.</p>
    </div>

    <!-- Baris Kartu Ringkasan -->
    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-5 g-4 mb-5">
        <div class="col">
            <div class="card stat-card h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small fw-bold mb-1">PESANAN PENDING</p>
                        <h2 class="fw-bold mb-0 text-dark"><?= number_format($pending_orders) ?></h2>
                    </div>
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card stat-card h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small fw-bold mb-1">TOTAL STOK FISIK</p>
                        <h2 class="fw-bold mb-0 text-dark"><?= number_format($total_stock) ?></h2>
                    </div>
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-boxes"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card stat-card h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small fw-bold mb-1">VARIAN PRODUK</p>
                        <h2 class="fw-bold mb-0 text-dark"><?= number_format($total_products) ?></h2>
                    </div>
                    <div class="stat-icon bg-info bg-opacity-10 text-info">
                        <i class="bi bi-tags"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card stat-card h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small fw-bold mb-1">SELESAI HARI INI</p>
                        <h2 class="fw-bold mb-0 text-success"><?= number_format($completed_orders) ?></h2>
                    </div>
                    <div class="stat-icon bg-success bg-opacity-10 text-success">
                        <i class="bi bi-check2-circle"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card stat-card h-100 text-white shadow-sm border-0" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                <div class="d-flex justify-content-between align-items-center h-100">
                    <div>
                        <p class="text-white-50 small fw-bold mb-1">TOTAL PENDAPATAN</p>
                        <h4 class="fw-bold mb-0 text-white">Rp <?= number_format($total_revenue, 0, ',', '.') ?></h4>
                    </div>
                    <div class="stat-icon bg-white bg-opacity-25 text-white">
                        <i class="bi bi-wallet2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bagian Produk Viral -->
    <div class="row">
        <div class="col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">🔥 Pantauan Produk Viral</h5>
                <a href="products.php" class="btn btn-sm btn-outline-dark">Lihat Semua</a>
            </div>
            <div class="card p-0 overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>SKU</th>
                                <th>Nama Produk</th>
                                <th>Sisa Stok</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($viral_products)): ?>
                                <tr><td colspan="4" class="text-center py-4 text-muted">Belum ada produk yang ditandai viral.</td></tr>
                            <?php else: ?>
                                <?php foreach ($viral_products as $vp): ?>
                                <tr>
                                    <td class="fw-bold text-muted"><?= htmlspecialchars($vp['sku']) ?></td>
                                    <td class="fw-medium"><?= htmlspecialchars($vp['name']) ?></td>
                                    <td>
                                        <span class="fw-bold <?= $vp['stock'] < 20 ? 'text-danger' : 'text-dark' ?>">
                                            <?= number_format($vp['stock']) ?> pcs
                                        </span>
                                    </td>
                                    <td>
                                        <?php if($vp['stock'] < 20): ?>
                                            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25">Stok Menipis</span>
                                        <?php else: ?>
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25">Stok Aman</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card p-4 h-100 bg-dark text-white border-0" style="background: linear-gradient(145deg, #0f172a, #1e293b);">
                <div class="d-flex flex-column h-100 justify-content-center text-center">
                    <i class="bi bi-truck fs-1 mb-3 text-info"></i>
                    <h5 class="fw-bold">Siap Pick-up?</h5>
                    <p class="text-white-50 small mb-4">Pastikan pesanan dengan status 'Dipacking' segera diserahkan ke kurir J&T/Gojek area Sukabumi.</p>
                    <a href="orders.php" class="btn btn-light fw-bold text-dark w-100">Cek Manifest</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>