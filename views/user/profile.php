<div style="margin-bottom: 2rem;">
    <h1 style="font-size: 2rem; margin-bottom: 0.3rem;">Profil Saya</h1>
    <p style="color: var(--text-muted);">Kelola informasi data pribadi dan akun Anda.</p>
</div>

<div class="glass-card" style="max-width: 640px; margin: 0 auto;">
    <div style="display: flex; align-items: center; gap: 1.5rem; padding-bottom: 1.5rem; margin-bottom: 1.5rem; border-bottom: 1px solid var(--border-color);">
        <div style="width: 72px; height: 72px; border-radius: 50%; background: var(--accent-gradient); display: flex; align-items: center; justify-content: center; font-size: 2.2rem; color: #fff;">
            👤
        </div>
        <div>
            <h2 style="font-size: 1.4rem; margin-bottom: 0.2rem;"><?= htmlspecialchars($profile['full_name'] ?? $user['name']) ?></h2>
            <span class="user-badge"><?= strtoupper($user['role']) ?> MEMBER</span>
        </div>
    </div>

    <form action="/profile" method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

        <div class="form-group">
            <label class="form-label" for="full_name">Nama Lengkap</label>
            <input type="text" id="full_name" name="full_name" class="form-control" value="<?= htmlspecialchars($profile['full_name'] ?? $user['name']) ?>" required>
        </div>

        <div class="form-group">
            <label class="form-label" for="email">Alamat Email</label>
            <input type="email" id="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
        </div>

        <div class="form-group">
            <label class="form-label" for="phone">Nomor Telepon / WhatsApp</label>
            <input type="text" id="phone" name="phone" class="form-control" value="<?= htmlspecialchars($profile['phone'] ?? '') ?>" placeholder="081234567890">
        </div>

        <div class="form-group">
            <label class="form-label" for="address">Alamat Lengkap</label>
            <textarea id="address" name="address" class="form-control" placeholder="Tuliskan alamat domisili Anda..."><?= htmlspecialchars($profile['address'] ?? '') ?></textarea>
        </div>

        <div class="form-group" style="margin-bottom: 1.8rem;">
            <label class="form-label" for="password">Password Baru (Opsional)</label>
            <input type="password" id="password" name="password" class="form-control" placeholder="Biarkan kosong jika tidak ingin mengubah password">
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.8rem;">
            💾 Simpan Perubahan Profil
        </button>
    </form>
</div>
