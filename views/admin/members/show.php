<div style="margin-bottom: 1.5rem;">
    <a href="/admin/members" style="color: var(--text-muted); font-size: 0.9rem;">← Kembali ke Daftar Anggota</a>
</div>

<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 2rem; align-items: start;">
    <!-- Member Profile Summary Card -->
    <div class="glass-card">
        <div style="text-align: center; padding-bottom: 1.2rem; margin-bottom: 1.2rem; border-bottom: 1px solid var(--border-color);">
            <div style="width: 80px; height: 80px; border-radius: 50%; background: var(--primary-gradient); display: flex; align-items: center; justify-content: center; font-size: 2.5rem; color: #000; margin: 0 auto 0.8rem auto;">
                👤
            </div>
            <h2 style="font-size: 1.4rem;"><?= htmlspecialchars($member['full_name'] ?? $member['name']) ?></h2>
            <div style="color: var(--text-muted); font-size: 0.85rem; margin-bottom: 0.6rem;"><?= htmlspecialchars($member['email']) ?></div>
            <span class="user-badge <?= $member['role'] === 'admin' ? 'role-admin' : '' ?>"><?= strtoupper($member['role']) ?></span>
        </div>

        <div style="font-size: 0.9rem; display: flex; flex-direction: column; gap: 0.6rem;">
            <div>
                <span style="color: var(--text-muted); font-size: 0.8rem; display: block;">No. Telepon:</span>
                <strong><?= htmlspecialchars($member['phone'] ?: 'Tidak diisi') ?></strong>
            </div>
            <div>
                <span style="color: var(--text-muted); font-size: 0.8rem; display: block;">Alamat:</span>
                <strong><?= htmlspecialchars($member['address'] ?: 'Tidak diisi') ?></strong>
            </div>
            <div>
                <span style="color: var(--text-muted); font-size: 0.8rem; display: block;">Rental Aktif Saat Ini:</span>
                <span class="badge <?= $activeRentals > 0 ? 'badge-rented' : 'badge-available' ?>">
                    <?= $activeRentals ?> / <?= MAX_ACTIVE_RENTALS ?> Slot
                </span>
            </div>
        </div>

        <div style="margin-top: 1.5rem; display: flex; gap: 0.5rem;">
            <a href="/admin/members/<?= $member['id'] ?>/edit" class="btn btn-secondary btn-sm" style="flex: 1;">Edit Profil</a>
            <a href="/admin/print-history?user_id=<?= $member['id'] ?>" class="btn btn-primary btn-sm" style="flex: 1;">Cetak Riwayat</a>
        </div>
    </div>

    <!-- Rental History Table -->
    <div class="glass-card">
        <h2 style="font-size: 1.3rem; margin-bottom: 1.2rem;">Riwayat Rental Anggota</h2>

        <?php if (empty($rentals)): ?>
            <p style="color: var(--text-muted); text-align: center; padding: 2rem;">Anggota ini belum pernah melakukan rental.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Kode Unit</th>
                            <th>Game & Akun</th>
                            <th>Tgl Mulai</th>
                            <th>Jatuh Tempo</th>
                            <th>Denda</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rentals as $r): ?>
                            <tr>
                                <td><strong style="color: var(--primary);"><?= htmlspecialchars($r['kode_unit']) ?></strong></td>
                                <td>
                                    <div><strong><?= htmlspecialchars($r['nama_game']) ?></strong></div>
                                    <div style="font-size: 0.85rem; color: var(--text-muted);"><?= htmlspecialchars($r['nama_akun']) ?></div>
                                </td>
                                <td><?= date('d M Y', strtotime($r['tanggal_mulai'])) ?></td>
                                <td><?= date('d M Y', strtotime($r['tanggal_jatuh_tempo'])) ?></td>
                                <td style="color: <?= $r['jumlah_denda'] > 0 ? '#ef4444' : 'var(--text-muted)' ?>;">
                                    Rp <?= number_format($r['jumlah_denda'], 0, ',', '.') ?>
                                </td>
                                <td>
                                    <?php if ($r['status'] === 'active'): ?>
                                        <span class="badge badge-rented">Aktif</span>
                                    <?php elseif ($r['status'] === 'returned'): ?>
                                        <span class="badge badge-returned">Dikembalikan</span>
                                    <?php elseif ($r['status'] === 'late'): ?>
                                        <span class="badge badge-late">Terlambat</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
