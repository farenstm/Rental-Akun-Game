<div style="margin-bottom: 2rem;">
    <h1 style="font-size: 2rem; margin-bottom: 0.3rem;">Halo, <?= htmlspecialchars($user['name']) ?> 👋</h1>
    <p style="color: var(--text-muted);">Selamat datang di Dashboard Anggota GameRent.</p>
</div>

<!-- Stats Banner -->
<div class="grid-stats" style="margin-bottom: 2.5rem;">
    <div class="stat-card">
        <div class="stat-title">Rental Aktif Saya</div>
        <div class="stat-value" style="color: var(--primary);"><?= $activeCount ?> / <?= $maxLimit ?></div>
        <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 0.3rem;">Maksimal 2 rental bersamaan</div>
    </div>

    <div class="stat-card">
        <div class="stat-title">Sisa Slot Rental</div>
        <div class="stat-value" style="color: <?= $remainingSlots > 0 ? '#34d399' : '#ef4444' ?>;">
            <?= $remainingSlots ?> Slot
        </div>
        <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 0.3rem;">
            <?= $remainingSlots > 0 ? 'Anda masih dapat merental akun' : 'Batas maksimal rental tercapai' ?>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-title">Total Denda Dikenakan</div>
        <div class="stat-value" style="color: <?= $totalFines > 0 ? '#f59e0b' : '#34d399' ?>;">
            Rp <?= number_format($totalFines, 0, ',', '.') ?>
        </div>
        <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 0.3rem;">Total denda keterlambatan</div>
    </div>
</div>

<!-- Active Rentals List -->
<div class="glass-card" style="margin-bottom: 2rem;">
    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.2rem;">
        <h2>🎮 Akun yang Sedang Dirental</h2>
        <a href="/catalog" class="btn btn-primary btn-sm">+ Rental Akun Baru</a>
    </div>

    <?php if (empty($activeRentals)): ?>
        <div style="text-align: center; padding: 2.5rem 1rem; color: var(--text-muted);">
            <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">🎮</div>
            <p>Anda belum memiliki akun game yang sedang dirental.</p>
            <a href="/catalog" class="btn btn-primary" style="margin-top: 1rem;">Jelajahi Katalog Game</a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Kode Unit</th>
                        <th>Nama Game</th>
                        <th>Nama Akun</th>
                        <th>Tanggal Mulai</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($activeRentals as $rental): ?>
                        <tr>
                            <td><strong style="color: var(--primary);"><?= htmlspecialchars($rental['kode_unit']) ?></strong></td>
                            <td><?= htmlspecialchars($rental['nama_game']) ?></td>
                            <td><?= htmlspecialchars($rental['nama_akun']) ?></td>
                            <td><?= date('d M Y', strtotime($rental['tanggal_mulai'])) ?></td>
                            <td><strong style="color: #fcd34d;"><?= date('d M Y', strtotime($rental['tanggal_jatuh_tempo'])) ?></strong></td>
                            <td><span class="badge badge-rented">Aktif Dirental</span></td>
                            <td>
                                <a href="/my-rentals/<?= $rental['id'] ?>" class="btn btn-secondary btn-sm">Detail & Data Login</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div style="margin-top: 1rem; padding: 0.8rem; background: rgba(245, 158, 11, 0.1); border: 1px solid rgba(245, 158, 11, 0.3); border-radius: var(--radius-sm); font-size: 0.85rem; color: #fcd34d;">
            ℹ️ <strong>Catatan Pengembalian:</strong> Untuk mengembalikan akun game, silakan hubungi Admin GameRent. Admin yang akan memproses pengembalian akun secara resmi.
        </div>
    <?php endif; ?>
</div>
