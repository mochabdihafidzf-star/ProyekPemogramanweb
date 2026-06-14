<?php
// pages/locations.php
require_once '../includes/auth_check.php';
require_once '../config/database.php';

// Ambil semua data lokasi rak
$stmt = $pdo->query("SELECT * FROM locations ORDER BY rack_code ASC");
$locations = $stmt->fetchAll();

require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Manajemen Lokasi Rak</h3>
            <p class="text-muted small">Atur Bin Location untuk mempermudah picking.</p>
        </div>
        <!-- Tombol Buka Modal Tambah -->
        <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#addLocationModal">
            <i class="bi bi-plus-lg me-1"></i> Tambah Rak
        </button>
    </div>

    <!-- Alert Notifikasi -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($_SESSION['success']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i><?= htmlspecialchars($_SESSION['error']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <div class="card card-stat p-4 border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Kode Rak</th>
                        <th>Deskripsi / Area</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($locations as $loc): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><span class="badge border border-dark text-dark fw-bold fs-6"><?= htmlspecialchars($loc['rack_code']) ?></span></td>
                        <td><?= htmlspecialchars($loc['description']) ?></td>
                        <td class="text-end">
                            <form action="../actions/location_action.php" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus rak ini?');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= $loc['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Hapus</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Rak -->
<div class="modal fade" id="addLocationModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="../actions/location_action.php" method="POST">
          <input type="hidden" name="action" value="add">
          <div class="modal-header">
            <h5 class="modal-title fw-bold">Tambah Lokasi Rak Baru</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
                <label class="form-label fw-bold">Kode Rak</label>
                <input type="text" class="form-control" name="rack_code" placeholder="Contoh: RAK-D1" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Deskripsi Area</label>
                <textarea class="form-control" name="description" rows="2" placeholder="Contoh: Rak khusus promo akhir tahun"></textarea>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-dark">Simpan Rak</button>
          </div>
      </form>
    </div>
  </div>
</div>

<?php require_once '../includes/footer.php'; ?>