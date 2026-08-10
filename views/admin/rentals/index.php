<div style="margin-bottom: 2rem; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem;">
    <div>
        <h1 style="font-size: 2rem; margin-bottom: 0.3rem;">Rental & Pengembalian</h1>
        <p style="color: var(--text-muted);">Kelola seluruh transaksi peminjaman akun game dan proses pengembalian.</p>
    </div>

    <a href="/admin/print-history" class="btn btn-primary">
        🖨️ Cetak Riwayat Rental
    </a>
</div>

<!-- Stats Bar -->
<div class="grid-stats" style="margin-bottom: 2rem;">
    <div class="stat-card">
        <div class="stat-title">Rental Aktif</div>
        <div class="stat-value" style="color: #34d399;"><?= $stats['active'] ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-title">Sudah Dikembalikan</div>
        <div class="stat-value" style="color: #93c5fd;"><?= $stats['returned'] ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-title">Terlambat Kembali</div>
        <div class="stat-value" style="color: #fca5a5;"><?= $stats['late'] ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-title">Total Denda</div>
        <div class="stat-value" style="color: #fcd34d;">Rp <?= number_format($stats['total_fines'], 0, ',', '.') ?></div>
    </div>
</div>

<!-- Filter Box -->
<div class="glass-card" style="margin-bottom: 1.5rem; padding: 1.25rem;">
    <form action="/admin/rentals" method="GET" style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: center;">
        <div style="flex: 1; min-width: 240px;">
            <input type="text" name="search" class="form-control" placeholder="Cari nama anggota, email, kode unit, atau nama game..." value="<?= htmlspecialchars($search) ?>">
        </div>

        <div style="min-width: 160px;">
            <select name="status" class="form-control">
                <option value="">Semua Status</option>
                <option value="active" <?= $selectedStatus === 'active' ? 'selected' : '' ?>>Aktif</option>
                <option value="returned" <?= $selectedStatus === 'returned' ? 'selected' : '' ?>>Dikembalikan</option>
                <option value="late" <?= $selectedStatus === 'late' ? 'selected' : '' ?>>Terlambat</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary btn-sm">Filter</button>
        <?php if (!empty($search) || !empty($selectedStatus)): ?>
            <a href="/admin/rentals" class="btn btn-secondary btn-sm">Reset</a>
        <?php endif; ?>
    </form>
</div>

<!-- Table -->
<div class="glass-card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Anggota</th>
                    <th>Kode Unit</th>
                    <th>Game & Akun</th>
                    <th>Tgl Mulai</th>
                    <th>Jatuh Tempo</th>
                    <th>Tgl Kembali</th>
                    <th>Durasi</th>
                    <th>Total Biaya</th>
                    <th>Denda</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($rentals)): ?>
                    <tr>
                        <td colspan="12" style="text-align: center; color: var(--text-muted);">Tidak ada transaksi rental.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($rentals as $r): ?>
                        <tr>
                            <td>#<?= $r['id'] ?></td>
                            <td>
                                <div><strong><?= htmlspecialchars($r['user_name']) ?></strong></div>
                                <div style="font-size: 0.8rem; color: var(--text-muted);"><?= htmlspecialchars($r['user_email']) ?></div>
                            </td>
                            <td><strong style="color: var(--primary);"><?= htmlspecialchars($r['kode_unit']) ?></strong></td>
                            <td>
                                <div><strong><?= htmlspecialchars($r['nama_game']) ?></strong></div>
                                <div style="font-size: 0.8rem; color: var(--text-muted);"><?= htmlspecialchars($r['nama_akun']) ?></div>
                            </td>
                            <td><?= date('d M Y', strtotime($r['tanggal_mulai'])) ?></td>
                            <td><strong style="color: #fcd34d;"><?= date('d M Y', strtotime($r['tanggal_jatuh_tempo'])) ?></strong></td>
                            <td><?= $r['tanggal_pengembalian'] ? date('d M Y', strtotime($r['tanggal_pengembalian'])) : '-' ?></td>
                            <td><?= $r['durasi'] ?> Hari</td>
                            <td>Rp <?= number_format($r['total_harga'], 0, ',', '.') ?></td>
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
                            <td>
                                <?php if ($r['status'] === 'active'): ?>
                                    <a href="/admin/rentals/<?= $r['id'] ?>/return" class="btn btn-warning btn-sm">Proses Pengembalian</a>
                                <?php else: ?>
                                    <a href="/my-rentals/<?= $r['id'] ?>" class="btn btn-secondary btn-sm">Detail</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
