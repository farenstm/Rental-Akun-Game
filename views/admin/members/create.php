<div style="margin-bottom: 1.5rem;">
    <a href="/admin/members" style="color: var(--text-muted); font-size: 0.9rem;">← Kembali ke Daftar Anggota</a>
</div>

<div class="glass-card" style="max-width: 640px; margin: 0 auto;">
    <h1 style="font-size: 1.8rem; margin-bottom: 0.3rem;">Tambah Anggota Baru</h1>
    <p style="color: var(--text-muted); margin-bottom: 1.8rem;">Buat akun anggota atau admin baru dalam sistem.</p>

    <form action="/admin/members/store" method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

        <div class="form-group">
            <label class="form-label" for="name">Nama Lengkap *</label>
            <input type="text" id="name" name="name" class="form-control" placeholder="Contoh: Ahmad Subagyo" required>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div class="form-group">
                <label class="form-label" for="email">Alamat Email (Wajib Unik) *</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="ahmad@example.com" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="role">Role Akses *</label>
                <select id="role" name="role" class="form-control" required>
                    <option value="user" selected>User / Anggota</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div class="form-group">
                <label class="form-label" for="password">Password *</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="phone">Nomor Telepon / WA</label>
                <input type="text" id="phone" name="phone" class="form-control" placeholder="081234567890">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" for="address">Alamat Domisili</label>
            <textarea id="address" name="address" class="form-control" placeholder="Tuliskan alamat lengkap anggota..."></textarea>
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.8rem; margin-top: 1rem;">
            💾 Simpan Anggota Baru
        </button>
    </form>
</div>
