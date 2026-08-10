<div style="margin-bottom: 2rem; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem;">
    <div>
        <h1 style="font-size: 2rem; margin-bottom: 0.3rem;">Manajemen Akun Game</h1>
        <p style="color: var(--text-muted);">Kelola data unit akun game, kode unik, harga, dan kategori.</p>
    </div>

    <a href="/admin/accounts/create" class="btn btn-primary">
        ➕ Tambah Akun Game Baru
    </a>
</div>

<div class="glass-card">
    <div style="margin-bottom: 1.5rem;">
        <form action="/admin/accounts" method="GET" style="display: flex; gap: 1rem;">
            <input type="text" name="search" class="form-control" placeholder="Cari kode unit, game, atau nama akun..." value="<?= htmlspecialchars($search) ?>">
            <button type="submit" class="btn btn-primary btn-sm">Cari</button>
            <?php if (!empty($search)): ?>
                <a href="/admin/accounts" class="btn btn-secondary btn-sm">Reset</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Kode Unit</th>
                    <th>Nama Game</th>
                    <th>Nama Akun</th>
                    <th>Kategori</th>
                    <th>Harga / Hari</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($accounts)): ?>
                    <tr>
                        <td colspan="7" style="text-align: center; color: var(--text-muted);">Tidak ada data akun game.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($accounts as $acc): ?>
                        <tr>
                            <td><strong style="color: var(--primary); font-family: monospace; font-size: 1rem;"><?= htmlspecialchars($acc['kode_unit']) ?></strong></td>
                            <td><strong><?= htmlspecialchars($acc['nama_game']) ?></strong></td>
                            <td><?= htmlspecialchars($acc['nama_akun']) ?></td>
                            <td>
                                <?php foreach ($acc['categories'] as $c): ?>
                                    <span class="tag-category"><?= htmlspecialchars($c['nama_kategori']) ?></span>
                                <?php endforeach; ?>
                            </td>
                            <td>Rp <?= number_format($acc['harga_per_hari'], 0, ',', '.') ?></td>
                            <td>
                                <?php if ($acc['status'] === 'available'): ?>
                                    <span class="badge badge-available">Available</span>
                                <?php elseif ($acc['status'] === 'rented'): ?>
                                    <span class="badge badge-rented">Rented</span>
                                <?php else: ?>
                                    <span class="badge badge-inactive">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div style="display: flex; gap: 0.4rem;">
                                    <a href="/admin/accounts/<?= $acc['id'] ?>/edit" class="btn btn-secondary btn-sm">Edit</a>
                                    
                                    <form action="/admin/accounts/<?= $acc['id'] ?>/delete" method="POST" style="display: inline;">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                                        <button type="submit" class="btn btn-danger btn-sm btn-confirm-delete" data-confirm="Apakah Anda yakin ingin menghapus akun [<?= htmlspecialchars($acc['kode_unit']) ?>]?">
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
