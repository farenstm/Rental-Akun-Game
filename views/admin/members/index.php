<div style="margin-bottom: 2rem; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem;">
    <div>
        <h1 style="font-size: 2rem; margin-bottom: 0.3rem;">Manajemen Anggota / User</h1>
        <p style="color: var(--text-muted);">Kelola data akun pengguna, profil anggota, role, dan transaksi rental pengguna.</p>
    </div>

    <a href="/admin/members/create" class="btn btn-primary">
        ➕ Tambah Anggota Baru
    </a>
</div>

<div class="glass-card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama & Email</th>
                    <th>Role</th>
                    <th>No. Telepon</th>
                    <th>Rental Aktif</th>
                    <th>Tanggal Terdaftar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($members)): ?>
                    <tr>
                        <td colspan="7" style="text-align: center; color: var(--text-muted);">Belum ada anggota terdaftar.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($members as $m): ?>
                        <tr>
                            <td>#<?= $m['id'] ?></td>
                            <td>
                                <div><strong style="color: #fff;"><?= htmlspecialchars($m['name']) ?></strong></div>
                                <div style="font-size: 0.85rem; color: var(--text-muted);"><?= htmlspecialchars($m['email']) ?></div>
                            </td>
                            <td>
                                <span class="user-badge <?= $m['role'] === 'admin' ? 'role-admin' : '' ?>">
                                    <?= strtoupper($m['role']) ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($m['phone'] ?: '-') ?></td>
                            <td>
                                <span class="badge <?= $m['active_rentals'] > 0 ? 'badge-rented' : 'badge-available' ?>">
                                    <?= $m['active_rentals'] ?> / <?= MAX_ACTIVE_RENTALS ?> Aktif
                                </span>
                            </td>
                            <td><?= date('d M Y', strtotime($m['created_at'])) ?></td>
                            <td>
                                <div style="display: flex; gap: 0.4rem;">
                                    <a href="/admin/members/<?= $m['id'] ?>" class="btn btn-secondary btn-sm">Detail</a>
                                    <a href="/admin/members/<?= $m['id'] ?>/edit" class="btn btn-secondary btn-sm">Edit</a>

                                    <?php if ($m['id'] !== $currentUser['id']): ?>
                                        <form action="/admin/members/<?= $m['id'] ?>/delete" method="POST" style="display: inline;">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                                            <button type="submit" class="btn btn-danger btn-sm btn-confirm-delete" data-confirm="Apakah Anda yakin ingin menghapus anggota '<?= htmlspecialchars($m['name']) ?>'?">
                                                Hapus
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
