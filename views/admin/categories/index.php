<div style="margin-bottom: 2rem;">
    <h1 style="font-size: 2rem; margin-bottom: 0.3rem;">Manajemen Kategori Akun Game</h1>
    <p style="color: var(--text-muted);">Kelola kategori game untuk pengelompokan jenis akun (MOBA, RPG, FPS, Premium, dll).</p>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; align-items: start;">
    <!-- Add Category Form -->
    <div class="glass-card">
        <h2 style="font-size: 1.3rem; margin-bottom: 1rem;">➕ Tambah Kategori Baru</h2>

        <form action="/admin/categories/store" method="POST">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

            <div class="form-group">
                <label class="form-label" for="nama_kategori">Nama Kategori (Wajib Unik) *</label>
                <input type="text" id="nama_kategori" name="nama_kategori" class="form-control" placeholder="Contoh: MOBA, Survival, Battle Royale" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">
                Tambah Kategori
            </button>
        </form>
    </div>

    <!-- Category List Table -->
    <div class="glass-card">
        <h2 style="font-size: 1.3rem; margin-bottom: 1rem;">📋 Daftar Kategori</h2>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Kategori</th>
                        <th>Jumlah Akun</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($categories)): ?>
                        <tr>
                            <td colspan="4" style="text-align: center; color: var(--text-muted);">Belum ada kategori.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($categories as $cat): ?>
                            <tr>
                                <td>#<?= $cat['id'] ?></td>
                                <td><strong style="color: #fff;"><?= htmlspecialchars($cat['nama_kategori']) ?></strong></td>
                                <td><span class="tag-category"><?= $cat['total_accounts'] ?> Akun</span></td>
                                <td>
                                    <div style="display: flex; gap: 0.4rem;">
                                        <a href="/admin/categories/<?= $cat['id'] ?>/edit" class="btn btn-secondary btn-sm">Edit</a>

                                        <form action="/admin/categories/<?= $cat['id'] ?>/delete" method="POST" style="display: inline;">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                                            <button type="submit" class="btn btn-danger btn-sm btn-confirm-delete" data-confirm="Apakah Anda yakin ingin menghapus kategori '<?= htmlspecialchars($cat['nama_kategori']) ?>'?">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
