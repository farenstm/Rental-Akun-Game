<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Login — GameRent') ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body style="display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 1rem;">

    <div class="glass-card" style="max-width: 440px; width: 100%;">
        <div style="text-align: center; margin-bottom: 2rem;">
            <div style="font-size: 3rem; margin-bottom: 0.5rem;">🎮</div>
            <h1 style="font-size: 1.8rem; margin-bottom: 0.3rem;">GameRent Login</h1>
            <p style="color: var(--text-muted); font-size: 0.9rem;">Sistem Rental Akun Game Professional</p>
        </div>

        <?php if (!empty($flashSuccess)): ?>
            <div class="alert alert-success">✅ <?= htmlspecialchars($flashSuccess) ?></div>
        <?php endif; ?>

        <?php if (!empty($flashError)): ?>
            <div class="alert alert-error">⚠️ <?= htmlspecialchars($flashError) ?></div>
        <?php endif; ?>

        <form action="/login" method="POST">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

            <div class="form-group">
                <label class="form-label" for="email">Alamat Email</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="user@example.com" required autofocus>
            </div>

            <div class="form-group" style="margin-bottom: 1.8rem;">
                <label class="form-label" for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.8rem; font-size: 1rem;">
                🚀 Masuk Ke Akun
            </button>
        </form>

        <div style="margin-top: 2rem; padding-top: 1.2rem; border-top: 1px solid var(--border-color); font-size: 0.85rem; color: var(--text-muted);">
            <p style="font-weight: 600; color: #fff; margin-bottom: 0.4rem;">Akun Testing Demo:</p>
            <ul style="padding-left: 1.2rem; display: flex; flex-direction: column; gap: 0.2rem;">
                <li><strong>Admin:</strong> admin@example.com (password: password)</li>
                <li><strong>Member Budi:</strong> budi@example.com (password: password)</li>
                <li><strong>Member Siti:</strong> siti@example.com (password: password)</li>
            </ul>
        </div>
    </div>

</body>
</html>
