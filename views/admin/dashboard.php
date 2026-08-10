<div style="margin-bottom: 2rem;">
    <h1 style="font-size: 2rem; margin-bottom: 0.3rem;">Dashboard Admin</h1>
    <p style="color: var(--text-muted);">Ringkasan statistik dan manajemen Sistem Rental Akun Game.</p>
</div>

<!-- Admin Stat Cards Grid -->
<div class="grid-stats" style="margin-bottom: 2.5rem;">
    <div class="stat-card">
        <div class="stat-title">Total Anggota</div>
        <div class="stat-value"><?= $totalMembers ?></div>
        <a href="/admin/members" style="font-size: 0.8rem; color: var(--primary);">Kelola Anggota →</a>
    </div>

    <div class="stat-card">
        <div class="stat-title">Total Akun Game</div>
        <div class="stat-value"><?= $totalAccounts ?></div>
        <a href="/admin/accounts" style="font-size: 0.8rem; color: var(--primary);">Kelola Akun →</a>
    </div>

    <div class="stat-card">
        <div class="stat-title">Total Kategori</div>
        <div class="stat-value"><?= $totalCategories ?></div>
        <a href="/admin/categories" style="font-size: 0.8rem; color: var(--primary);">Kelola Kategori →</a>
    </div>

    <div class="stat-card">
        <div class="stat-title">Rental Aktif</div>
        <div class="stat-value" style="color: #34d399;"><?= $rentalStats['active'] ?></div>
        <a href="/admin/rentals?status=active" style="font-size: 0.8rem; color: #34d399;">Lihat Rental Aktif →</a>
    </div>

    <div class="stat-card">
        <div class="stat-title">Rental Selesai</div>
        <div class="stat-value" style="color: #93c5fd;"><?= $rentalStats['completed'] ?></div>
        <span style="font-size: 0.8rem; color: var(--text-muted);">Dikembalikan</span>
    </div>

    <div class="stat-card">
        <div class="stat-title">Rental Terlambat</div>
        <div class="stat-value" style="color: #fca5a5;"><?= $rentalStats['late'] ?></div>
        <span style="font-size: 0.8rem; color: var(--text-muted);">Terlewat tenggat</span>
    </div>

    <div class="stat-card" style="grid-column: span 2;">
        <div class="stat-title">Total Denda Terkumpul</div>
        <div class="stat-value" style="color: #fcd34d;">Rp <?= number_format($rentalStats['total_fines'], 0, ',', '.') ?></div>
        <a href="/admin/print-history" style="font-size: 0.8rem; color: #fcd34d;">Cetak Laporan Riwayat →</a>
    </div>
</div>

<!-- Recent Rentals Table -->
<div class="glass-card">
    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.2rem;">
        <h2>📊 Transaksi Rental Terbaru</h2>
        <a href="/admin/rentals" class="btn btn-secondary btn-sm">Lihat Semua Rental</a>
    </div>

    <?php if (empty($recentRentals)): ?>
        <p style="color: var(--text-muted); text-align: center; padding: 2rem;">Belum ada transaksi rental.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Anggota</th>
                        <th>Kode Unit</th>
                        <th>Nama Game</th>
                        <th>Tgl Mulai</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentRentals as $r): ?>
                        <tr>
                            <td>#<?= $r['id'] ?></td>
                            <td>
                                <div><strong><?= htmlspecialchars($r['user_name']) ?></strong></div>
                                <div style="font-size: 0.8rem; color: var(--text-muted);"><?= htmlspecialchars($r['user_email']) ?></div>
                            </td>
                            <td><strong style="color: var(--primary);"><?= htmlspecialchars($r['kode_unit']) ?></strong></td>
                            <td><?= htmlspecialchars($r['nama_game']) ?></td>
                            <td><?= date('d M Y', strtotime($r['tanggal_mulai'])) ?></td>
                            <td><strong style="color: #fcd34d;"><?= date('d M Y', strtotime($r['tanggal_jatuh_tempo'])) ?></strong></td>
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
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
