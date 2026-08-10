<div style="margin-bottom: 1.5rem;">
    <a href="/admin/accounts" style="color: var(--text-muted); font-size: 0.9rem;">← Kembali ke Daftar Akun</a>
</div>

<div class="glass-card" style="max-width: 720px; margin: 0 auto;">
    <h1 style="font-size: 1.8rem; margin-bottom: 0.3rem;">Tambah Akun Game Baru</h1>
    <p style="color: var(--text-muted); margin-bottom: 1.8rem;">Isi formulir di bawah ini untuk menginput unit akun game baru ke dalam sistem.</p>

    <form action="/admin/accounts/store" method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div class="form-group">
                <label class="form-label" for="kode_unit">Kode Unit (Wajib Unik) *</label>
                <input type="text" id="kode_unit" name="kode_unit" class="form-control" placeholder="Contoh: ML-004, FF-002" required>
                <small style="color: var(--text-muted); font-size: 0.8rem;">Kode unit tidak boleh sama dengan unit lain.</small>
            </div>

            <div class="form-group">
                <label class="form-label" for="nama_game">Nama Game *</label>
                <input type="text" id="nama_game" name="nama_game" class="form-control" placeholder="Contoh: Mobile Legends, Valorant" required>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" for="nama_akun">Nama Akun / Judul Penawaran *</label>
            <input type="text" id="nama_akun" name="nama_akun" class="form-control" placeholder="Contoh: MLBB Mythic Glory 100+ Star All Skins" required>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div class="form-group">
                <label class="form-label" for="username_akun">Username / ID Login Akun *</label>
                <input type="text" id="username_akun" name="username_akun" class="form-control" placeholder="username_game_01" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="password_akun">Password Login Akun</label>
                <input type="text" id="password_akun" name="password_akun" class="form-control" placeholder="password_game_123">
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div class="form-group">
                <label class="form-label" for="harga_per_hari">Harga Rental per Hari (Rp) *</label>
                <input type="number" id="harga_per_hari" name="harga_per_hari" class="form-control" placeholder="25000" min="0" step="1000" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="status">Status Akun *</label>
                <select id="status" name="status" class="form-control" required>
                    <option value="available" selected>Available (Tersedia)</option>
                    <option value="rented">Rented (Sedang Dirental)</option>
                    <option value="inactive">Inactive (Nonaktif)</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Pilih Kategori (Boleh lebih dari satu)</label>
            <div class="checkbox-grid">
                <?php foreach ($categories as $cat): ?>
                    <label class="checkbox-item">
                        <input type="checkbox" name="categories[]" value="<?= $cat['id'] ?>">
                        <span><?= htmlspecialchars($cat['nama_kategori']) ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" for="deskripsi">Deskripsi Detail Akun</label>
            <textarea id="deskripsi" name="deskripsi" class="form-control" placeholder="Tuliskan spesifikasi hero, skin, rank, perlengkapan akun..."></textarea>
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.8rem; margin-top: 1rem;">
            💾 Simpan Akun Game
        </button>
    </form>
</div>
