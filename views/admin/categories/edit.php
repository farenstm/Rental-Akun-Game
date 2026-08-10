<div style="margin-bottom: 1.5rem;">
    <a href="/admin/categories" style="color: var(--text-muted); font-size: 0.9rem;">← Kembali ke Daftar Kategori</a>
</div>

<div class="glass-card" style="max-width: 480px; margin: 0 auto;">
    <h1 style="font-size: 1.8rem; margin-bottom: 0.3rem;">Edit Kategori</h1>
    <p style="color: var(--text-muted); margin-bottom: 1.5rem;">Ubah nama kategori game.</p>

    <form action="/admin/categories/<?= $category['id'] ?>/update" method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

        <div class="form-group">
            <label class="form-label" for="nama_kategori">Nama Kategori *</label>
            <input type="text" id="nama_kategori" name="nama_kategori" class="form-control" value="<?= htmlspecialchars($category['nama_kategori']) ?>" required>
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%;">
            💾 Simpan Perubahan
        </button>
    </form>
</div>
