<?php
// pages/products.php
require_once '../includes/auth_check.php';
require_once '../config/database.php';

// Ambil data produk beserta nama rak-nya
$query = "
    SELECT p.*, l.rack_code 
    FROM products p 
    LEFT JOIN locations l ON p.location_id = l.id 
    ORDER BY p.id DESC
";
$stmt = $pdo->query($query);
$products = $stmt->fetchAll();

// Ambil data lokasi untuk dropdown di Modal tambah produk
$stmtLoc = $pdo->query("SELECT id, rack_code FROM locations ORDER BY rack_code ASC");
$locations = $stmtLoc->fetchAll();

require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Master Data Produk</h3>
            <p class="text-muted small">Kelola SKU, Stok, dan Lokasi Rak Produk TikTok.</p>
        </div>
        <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#addProductModal">
            <i class="bi bi-plus-lg me-1"></i> Tambah Produk
        </button>
    </div>

    <!-- Alert Notifikasi -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION['success']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION['error']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <div class="card card-stat p-4 border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>SKU</th>
                        <th>Nama Produk</th>
                        <th>Lokasi Rak</th>
                        <th>Stok Fisik</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($products)): ?>
                        <tr><td colspan="6" class="text-center py-4">Belum ada produk.</td></tr>
                    <?php else: ?>
                        <?php foreach ($products as $p): ?>
                        <tr>
                            <td class="fw-bold text-muted"><?= htmlspecialchars($p['sku']) ?></td>
                            <td>
                                <?= htmlspecialchars($p['name']) ?><br>
                                <small class="text-muted">Rp <?= number_format($p['price'], 0, ',', '.') ?></small>
                            </td>
                            <td>
                                <?php if($p['rack_code']): ?>
                                    <span class="badge border border-dark text-dark"><?= htmlspecialchars($p['rack_code']) ?></span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Belum Diatur</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="fs-5 fw-bold <?= $p['stock'] < 20 ? 'text-danger' : 'text-success' ?>">
                                    <?= number_format($p['stock']) ?>
                                </span>
                            </td>
                            <td>
                                <?php if($p['is_viral']): ?>
                                    <span class="badge bg-danger"><i class="bi bi-fire"></i> Viral</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <form action="../actions/product_action.php" method="POST" class="d-inline" onsubmit="return confirm('Hapus produk ini secara permanen?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Produk -->
<div class="modal fade" id="addProductModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form action="../actions/product_action.php" method="POST">
          <input type="hidden" name="action" value="add">
          <div class="modal-header">
            <h5 class="modal-title fw-bold">Tambah Produk Baru</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body row g-3">
            <div class="col-md-4">
                <label class="form-label fw-bold">SKU (Barcode)</label>
                <input type="text" class="form-control" name="sku" required placeholder="Contoh: TK-SKIN-01">
            </div>
            <div class="col-md-8">
                <label class="form-label fw-bold">Nama Produk</label>
                <input type="text" class="form-control" name="name" required placeholder="Nama barang...">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Harga Satuan (Rp)</label>
                <input type="number" class="form-control" name="price" value="0" min="0" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Stok Awal</label>
                <input type="number" class="form-control" name="stock" value="0" min="0" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Lokasi Rak</label>
                <select class="form-select" name="location_id">
                    <option value="">-- Pilih Rak --</option>
                    <?php foreach ($locations as $loc): ?>
                        <option value="<?= $loc['id'] ?>"><?= htmlspecialchars($loc['rack_code']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6 d-flex align-items-center mt-5">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="viralCheck" name="is_viral">
                    <label class="form-check-label fw-bold text-danger" for="viralCheck">
                        Tandai sebagai Produk Viral 🔥
                    </label>
                </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-dark">Simpan Produk</button>
          </div>
      </form>
    </div>
  </div>
</div>

<?php require_once '../includes/footer.php'; ?>