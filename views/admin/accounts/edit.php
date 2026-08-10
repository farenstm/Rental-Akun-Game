<div style="margin-bottom: 1.5rem;">
    <a href="/admin/accounts" style="color: var(--text-muted); font-size: 0.9rem;">← Kembali ke Daftar Akun</a>
</div>

<div class="glass-card" style="max-width: 720px; margin: 0 auto;">
    <h1 style="font-size: 1.8rem; margin-bottom: 0.3rem;">Edit Akun Game [<?= htmlspecialchars($account['kode_unit']) ?>]</h1>
    <p style="color: var(--text-muted); margin-bottom: 1.8rem;">Perbarui data akun game di bawah ini.</p>

    <form action="/admin/accounts/<?= $account['id'] ?>/update" method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div class="form-group">
                <label class="form-label" for="kode_unit">Kode Unit (Wajib Unik) *</label>
                <input type="text" id="kode_unit" name="kode_unit" class="form-control" value="<?= htmlspecialchars($account['kode_unit']) ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="nama_game">Nama Game *</label>
                <input type="text" id="nama_game" name="nama_game" class="form-control" value="<?= htmlspecialchars($account['nama_game']) ?>" required>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" for="nama_akun">Nama Akun / Judul Penawaran *</label>
            <input type="text" id="nama_akun" name="nama_akun" class="form-control" value="<?= htmlspecialchars($account['nama_akun']) ?>" required>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div class="form-group">
                <label class="form-label" for="username_akun">Username / ID Login Akun *</label>
                <input type="text" id="username_akun" name="username_akun" class="form-control" value="<?= htmlspecialchars($account['username_akun']) ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="password_akun">Password Login Akun</label>
                <input type="text" id="password_akun" name="password_akun" class="form-control" value="<?= htmlspecialchars($account['password_akun']) ?>">
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div class="form-group">
                <label class="form-label" for="harga_per_hari">Harga Rental per Hari (Rp) *</label>
                <input type="number" id="harga_per_hari" name="harga_per_hari" class="form-control" value="<?= (int)$account['harga_per_hari'] ?>" min="0" step="1000" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="status">Status Akun *</label>
                <select id="status" name="status" class="form-control" required>
                    <option value="available" <?= $account['status'] === 'available' ? 'selected' : '' ?>>Available (Tersedia)</option>
                    <option value="rented" <?= $account['status'] === 'rented' ? 'selected' : '' ?>>Rented (Sedang Dirental)</option>
                    <option value="inactive" <?= $account['status'] === 'inactive' ? 'selected' : '' ?>>Inactive (Nonaktif)</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Pilih Kategori (Boleh lebih dari satu)</label>
            <div class="checkbox-grid">
                <?php foreach ($categories as $cat): ?>
                    <label class="checkbox-item">
                        <input type="checkbox" name="categories[]" value="<?= $cat['id'] ?>" <?= in_array($cat['id'], $selectedCatIds) ? 'checked' : '' ?>>
                        <span><?= htmlspecialchars($cat['nama_kategori']) ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" for="deskripsi">Deskripsi Detail Akun</label>
            <textarea id="deskripsi" name="deskripsi" class="form-control"><?= htmlspecialchars($account['deskripsi']) ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.8rem; margin-top: 1rem;">
            💾 Simpan Perubahan Akun
        </button>
    </form>
</div>
