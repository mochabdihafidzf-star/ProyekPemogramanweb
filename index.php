<?php
// index.php (Entry Point)
session_start();

// Jika user sudah login sebelumnya, langsung arahkan ke dashboard
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header("Location: pages/dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - WMS TikTok Shop Sukabumi</title>
    
    <!-- Bootstrap 5 CSS via CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Custom Minimalist CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <style>
        body {
            /* Memastikan background mengikuti variabel di style.css */
            background-color: var(--bg-body, #f8fafc); 
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            max-width: 420px;
            width: 100%;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.04);
            border: 1px solid rgba(0,0,0,0.05);
            background: #ffffff;
            padding: 40px;
        }
        .brand-logo {
            width: 68px;
            height: 68px;
            background: linear-gradient(135deg, #000000 0%, #1f1f1f 100%);
            color: #fff;
            border-radius: 18px; /* Bentuk squircle modern */
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            margin: 0 auto 24px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }
        .form-control {
            padding: 14px 18px;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            font-size: 0.95rem;
        }
        .form-control:focus {
            background-color: #ffffff;
            border-color: #000;
            box-shadow: 0 0 0 4px rgba(0,0,0,0.05);
        }
        /* Styling khusus untuk input group password agar ikon mata pas */
        .password-container {
            position: relative;
        }
        .password-toggle {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #64748b;
            font-size: 1.1rem;
            transition: color 0.2s;
        }
        .password-toggle:hover {
            color: #0f172a;
        }
        .btn-login {
            padding: 14px;
            font-size: 1rem;
            font-weight: 600;
            border-radius: 12px;
            letter-spacing: 0.02em;
        }
    </style>
</head>
<body>

    <div class="container px-3">
        <!-- Animasi Fade In Lembut -->
        <div class="login-card mx-auto" style="animation: fadeInUp 0.6s ease-out;">
            <div class="text-center mb-4">
                <div class="brand-logo">
                    <i class="bi bi-box-seam"></i>
                </div>
                <h4 class="mb-1 fw-bold text-dark">WMS Hub</h4>
                <p class="text-muted small">Area Distribusi Sukabumi</p>
            </div>

            <!-- Pesan Error Login -->
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger d-flex align-items-center py-2 px-3 border-0 bg-danger bg-opacity-10 text-danger rounded-3" role="alert">
                    <i class="bi bi-exclamation-circle-fill me-2"></i>
                    <div class="small fw-medium">
                        <?= htmlspecialchars($_SESSION['error']); ?>
                    </div>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <form action="actions/auth_action.php" method="POST">
                <div class="mb-3">
                    <label for="username" class="form-label text-muted small fw-bold mb-1">USERNAME</label>
                    <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan username" required autofocus autocomplete="off">
                </div>
                
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label for="password" class="form-label text-muted small fw-bold mb-0">PASSWORD</label>
                    </div>
                    <!-- Container Relative untuk memposisikan ikon mata -->
                    <div class="password-container">
                        <input type="password" class="form-control pe-5" id="password" name="password" placeholder="Masukkan password" required>
                        <i class="bi bi-eye password-toggle" id="togglePasswordIcon" onclick="togglePassword()"></i>
                    </div>
                </div>
                
                <button type="submit" name="login" class="btn btn-dark w-100 btn-login mb-4">Masuk Gudang</button>
            </form>
            
            <div class="text-center text-muted" style="font-size: 0.8rem;">
                Sistem Manajemen Gudang &copy; <?= date('Y'); ?><br>
                Internal Use Only
            </div>
        </div>
    </div>

    <!-- Script Sederhana untuk Animasi dan Toggle Password -->
    <style>
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const icon = document.getElementById('togglePasswordIcon');
            
            // Toggle tipe input
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                // Ganti ikon mata dicoret
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                passwordInput.type = 'password';
                // Kembalikan ke ikon mata biasa
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        }
    </script>
</body>
</html>