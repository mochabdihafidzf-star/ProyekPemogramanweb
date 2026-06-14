<?php
// Menentukan menu mana yang aktif berdasarkan nama file URL
$current_page = basename($_SERVER['PHP_SELF']);
?>

<aside class="sidebar">
    <a href="dashboard.php" class="sidebar-brand">
        <div class="brand-icon"><i class="bi bi-box-seam"></i></div>
        WMS Hub
    </a>

    <ul class="sidebar-menu">
        <li class="mb-2 text-muted small fw-bold px-3 mt-2">MENU UTAMA</li>
        <li>
            <a href="dashboard.php" class="<?= $current_page == 'dashboard.php' ? 'active' : '' ?>">
                <i class="bi bi-grid-1x2"></i> Dashboard
            </a>
        </li>
        <li>
            <a href="orders.php" class="<?= $current_page == 'orders.php' ? 'active' : '' ?>">
                <i class="bi bi-receipt"></i> Manifest Pesanan
            </a>
        </li>
        
        <li class="mb-2 text-muted small fw-bold px-3 mt-4">MANAJEMEN GUDANG</li>
        <li>
            <a href="products.php" class="<?= $current_page == 'products.php' ? 'active' : '' ?>">
                <i class="bi bi-tags"></i> Master Produk
            </a>
        </li>
        <li>
            <a href="locations.php" class="<?= $current_page == 'locations.php' ? 'active' : '' ?>">
                <i class="bi bi-geo-alt"></i> Lokasi Rak (Bin)
            </a>
        </li>
    </ul>

    <!-- Tombol Logout di paling bawah -->
    <div class="mt-auto">
        <hr class="border-light">
        <div class="px-3 py-2 d-flex align-items-center gap-2 mb-3 text-muted">
            <div class="bg-light rounded-circle p-2"><i class="bi bi-person-fill"></i></div>
            <div class="small lh-1">
                <span class="fw-bold d-block text-dark"><?= htmlspecialchars($_SESSION['username'] ?? 'Admin') ?></span>
                <span style="font-size: 0.75rem;">Staf Gudang</span>
            </div>
        </div>
        <a href="../actions/logout_action.php" class="btn btn-outline-danger w-100 d-flex align-items-center justify-content-center gap-2">
            <i class="bi bi-box-arrow-right"></i> Keluar
        </a>
    </div>
</aside>