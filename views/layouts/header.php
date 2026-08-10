<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'GameRent') ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <nav class="app-navbar">
        <div class="navbar-container">
            <a href="<?= \Core\Auth::isAdmin() ? '/admin/dashboard' : '/dashboard' ?>" class="brand-logo">
                🎮 <span>GameRent</span>
            </a>

            <?php if (\Core\Auth::check()): ?>
                <ul class="nav-menu">
                    <?php if (\Core\Auth::isAdmin()): ?>
                        <li><a href="/admin/dashboard" class="nav-link">Dashboard</a></li>
                        <li><a href="/admin/accounts" class="nav-link">Akun Game</a></li>
                        <li><a href="/admin/categories" class="nav-link">Kategori</a></li>
                        <li><a href="/admin/members" class="nav-link">Anggota</a></li>
                        <li><a href="/admin/rentals" class="nav-link">Rental & Pengembalian</a></li>
                        <li><a href="/admin/print-history" class="nav-link">Cetak Riwayat</a></li>
                    <?php else: ?>
                        <li><a href="/dashboard" class="nav-link">Dashboard</a></li>
                        <li><a href="/catalog" class="nav-link">Katalog Akun</a></li>
                        <li><a href="/my-rentals" class="nav-link">Rental Saya</a></li>
                        <li><a href="/profile" class="nav-link">Profil Saya</a></li>
                    <?php endif; ?>
                </ul>

                <div style="display: flex; align-items: center; gap: 1rem;">
                    <span class="user-badge <?= \Core\Auth::isAdmin() ? 'role-admin' : '' ?>">
                        <?= htmlspecialchars($currentUser['name'] ?? '') ?> 
                        (<?= strtoupper(\Core\Auth::isAdmin() ? 'Admin' : 'Member') ?>)
                    </span>
                    <a href="/logout" class="btn btn-secondary btn-sm">Logout</a>
                </div>
            <?php else: ?>
                <div class="nav-menu">
                    <a href="/login" class="btn btn-primary btn-sm">Login</a>
                </div>
            <?php endif; ?>
        </div>
    </nav>

    <main class="main-content">
        <?php if (!empty($flashSuccess)): ?>
            <div class="alert alert-success">
                ✅ <?= htmlspecialchars($flashSuccess) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($flashError)): ?>
            <div class="alert alert-error">
                ⚠️ <?= htmlspecialchars($flashError) ?>
            </div>
        <?php endif; ?>
