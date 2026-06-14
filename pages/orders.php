<?php
// pages/orders.php
require_once '../includes/auth_check.php';
require_once '../config/database.php';

// Ambil semua pesanan dan produk pertamanya (untuk simplifikasi tampilan tabel)
$query = "
    SELECT o.*, p.name as product_name, p.sku, oi.quantity, l.rack_code
    FROM orders o
    LEFT JOIN order_items oi ON o.id = oi.order_id
    LEFT JOIN products p ON oi.product_id = p.id
    LEFT JOIN locations l ON p.location_id = l.id
    ORDER BY o.order_date DESC
";
$stmt = $pdo->query($query);
$orders = $stmt->fetchAll();

// Ambil data produk untuk dropdown saat input pesanan baru
$stmtProd = $pdo->query("SELECT id, sku, name, stock FROM products WHERE stock > 0 ORDER BY name ASC");
$products = $stmtProd->fetchAll();

require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Manifest Pesanan TikTok</h3>
            <p class="text-muted small">Kelola pesanan masuk dan atur pengiriman area Sukabumi.</p>
        </div>
        <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#addOrderModal">
            <i class="bi bi-plus-lg me-1"></i> Input Pesanan Manual
        </button>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-1"></i> <?= htmlspecialchars($_SESSION['success']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-1"></i> <?= htmlspecialchars($_SESSION['error']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <div class="card p-4 border-0 shadow-sm mb-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No. Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Barang & Lokasi Rak</th>
                        <th>Ekspedisi</th>
                        <th>Status</th>
                        <th class="text-end">Aksi Packing</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($orders)): ?>
                        <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada pesanan masuk hari ini.</td></tr>
                    <?php else: ?>
                        <?php foreach ($orders as $o): ?>
                        <tr>
                            <td class="fw-bold"><?= htmlspecialchars($o['order_number']) ?></td>
                            <td>
                                <?= htmlspecialchars($o['customer_name']) ?><br>
                                <small class="text-muted text-truncate d-inline-block" style="max-width: 150px;">
                                    <?= htmlspecialchars($o['customer_address']) ?>
                                </small>
                            </td>
                            <td>
                                <span class="text-primary fw-bold"><?= htmlspecialchars($o['quantity']) ?>x</span> <?= htmlspecialchars($o['product_name']) ?><br>
                                <small class="text-muted">Ambil di: <strong class="text-danger"><?= htmlspecialchars($o['rack_code'] ?? 'Rak Belum Diatur') ?></strong></small>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">
                                    <i class="bi bi-truck"></i> <?= htmlspecialchars($o['shipping_provider']) ?>
                                </span>
                            </td>
                            <td>
                                <?php
                                    // Pewarnaan Badge Status
                                    $bg = 'bg-secondary';
                                    if($o['status'] == 'Pending') $bg = 'bg-warning text-dark';
                                    if($o['status'] == 'Dipacking') $bg = 'bg-primary';
                                    if($o['status'] == 'Dikirim') $bg = 'bg-info text-dark';
                                    if($o['status'] == 'Selesai') $bg = 'bg-success';
                                ?>
                                <span class="badge <?= $bg ?>"><?= htmlspecialchars($o['status']) ?></span>
                            </td>
                            <td class="text-end">
                                <form action="../actions/order_action.php" method="POST" class="d-flex justify-content-end gap-2">
                                    <input type="hidden" name="action" value="update_status">
                                    <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                                    
                                    <select name="status" class="form-select form-select-sm" style="width: auto;" required>
                                        <option value="Pending" <?= $o['status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                                        <option value="Dipacking" <?= $o['status'] == 'Dipacking' ? 'selected' : '' ?>>Dipacking</option>
                                        <option value="Dikirim" <?= $o['status'] == 'Dikirim' ? 'selected' : '' ?>>Dikirim</option>
                                        <option value="Selesai" <?= $o['status'] == 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-dark">Update</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card p-4 border-0 shadow-sm mt-4" style="max-width: 500px;">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h6 class="fw-bold mb-0"><i class="bi bi-pen"></i> Tanda Tangan Penanggung Jawab</h6>
            <button type="button" class="btn btn-sm btn-outline-danger" id="clearSignature">Hapus</button>
        </div>
        <p class="text-muted small mb-3">Tanda tangan di bawah ini akan otomatis disisipkan ke bagian bawah dokumen saat diekspor ke PDF.</p>
        
        <div class="border rounded bg-light" style="touch-action: none;">
            <canvas id="signaturePad" width="450" height="150" style="width: 100%; cursor: crosshair;"></canvas>
        </div>
    </div>

</div>

<div class="modal fade" id="addOrderModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form action="../actions/order_action.php" method="POST">
          <input type="hidden" name="action" value="add">
          <div class="modal-header">
            <h5 class="modal-title fw-bold">Input Pesanan TikTok Manual</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body row g-3">
            <div class="col-md-6">
                <label class="form-label fw-bold">Nomor Pesanan (ID TikTok)</label>
                <input type="text" class="form-control" name="order_number" required placeholder="Contoh: TT-99887766">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Kurir / Ekspedisi</label>
                <select class="form-select" name="shipping_provider" required>
                    <option value="J&T">J&T Express</option>
                    <option value="JNE">JNE</option>
                    <option value="Sicepat">Sicepat</option>
                    <option value="Kurir Lokal Sukabumi">Kurir Lokal Sukabumi (Gojek/Grab)</option>
                    <option value="COD Sukabumi">Kurir Internal COD Sukabumi</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Nama Pelanggan</label>
                <input type="text" class="form-control" name="customer_name" required placeholder="Nama penerima...">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Alamat Lengkap</label>
                <textarea class="form-control" name="customer_address" rows="1" required placeholder="Jl. Sudirman No.1, Sukabumi..."></textarea>
            </div>
            
            <div class="col-12 mt-4">
                <h6 class="fw-bold border-bottom pb-2">Detail Barang (Picking)</h6>
            </div>
            <div class="col-md-8">
                <label class="form-label fw-bold">Pilih Produk</label>
                <select class="form-select" name="product_id" required>
                    <option value="">-- Pilih Produk yang Dipesan --</option>
                    <?php foreach ($products as $p): ?>
                        <option value="<?= $p['id'] ?>">
                            <?= htmlspecialchars($p['sku']) ?> - <?= htmlspecialchars($p['name']) ?> (Sisa Stok: <?= $p['stock'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Jumlah (Qty)</label>
                <input type="number" class="form-control" name="quantity" value="1" min="1" required>
            </div>
          </div>
          <div class="modal-footer mt-3">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-dark">Simpan Pesanan</button>
          </div>
      </form>
    </div>
  </div>
</div>

<?php require_once '../includes/footer.php'; ?>