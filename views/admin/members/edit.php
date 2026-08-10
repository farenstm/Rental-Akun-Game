<div style="margin-bottom: 1.5rem;">
    <a href="/admin/members" style="color: var(--text-muted); font-size: 0.9rem;">← Kembali ke Daftar Anggota</a>
</div>

<div class="glass-card" style="max-width: 640px; margin: 0 auto;">
    <h1 style="font-size: 1.8rem; margin-bottom: 0.3rem;">Edit Anggota [<?= htmlspecialchars($member['name']) ?>]</h1>
    <p style="color: var(--text-muted); margin-bottom: 1.8rem;">Perbarui informasi akun dan profil anggota.</p>

    <form action="/admin/members/<?= $member['id'] ?>/update" method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

        <div class="form-group">
            <label class="form-label" for="name">Nama Lengkap *</label>
            <input type="text" id="name" name="name" class="form-control" value="<?= htmlspecialchars($member['full_name'] ?? $member['name']) ?>" required>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div class="form-group">
                <label class="form-label" for="email">Alamat Email *</label>
                <input type="email" id="email" name="email" class="form-control" value="<?= htmlspecialchars($member['email']) ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="role">Role Akses *</label>
                <select id="role" name="role" class="form-control" required>
                    <option value="user" <?= $member['role'] === 'user' ? 'selected' : '' ?>>User / Anggota</option>
                    <option value="admin" <?= $member['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                </select>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div class="form-group">
                <label class="form-label" for="password">Password Baru (Opsional)</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Biarkan kosong jika tidak diubah">
            </div>

            <div class="form-group">
                <label class="form-label" for="phone">Nomor Telepon / WA</label>
                <input type="text" id="phone" name="phone" class="form-control" value="<?= htmlspecialchars($member['phone'] ?? '') ?>">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" for="address">Alamat Domisili</label>
            <textarea id="address" name="address" class="form-control"><?= htmlspecialchars($member['address'] ?? '') ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.8rem; margin-top: 1rem;">
            💾 Simpan Perubahan Anggota
        </button>
    </form>
</div>
