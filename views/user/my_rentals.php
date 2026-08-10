<div style="margin-bottom: 2rem;">
    <h1 style="font-size: 2rem; margin-bottom: 0.3rem;">Riwayat Rental Saya</h1>
    <p style="color: var(--text-muted);">Daftar seluruh transaksi rental akun game yang pernah dan sedang Anda lakukan.</p>
</div>

<div class="glass-card">
    <?php if (empty($rentals)): ?>
        <div style="text-align: center; padding: 3rem 1rem; color: var(--text-muted);">
            <div style="font-size: 3rem; margin-bottom: 0.5rem;">📜</div>
            <h3>Belum Ada Riwayat Rental</h3>
            <p style="margin-top: 0.5rem;">Anda belum pernah merental akun game apapun.</p>
            <a href="/catalog" class="btn btn-primary" style="margin-top: 1rem;">Sewa Akun Sekarang</a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Kode Unit</th>
                        <th>Game & Akun</th>
                        <th>Tgl Mulai</th>
                        <th>Jatuh Tempo</th>
                        <th>Tgl Kembali</th>
                        <th>Total Harga</th>
                        <th>Denda</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rentals as $r): ?>
                        <tr>
                            <td>#<?= $r['id'] ?></td>
                            <td><strong style="color: var(--primary);"><?= htmlspecialchars($r['kode_unit']) ?></strong></td>
                            <td>
                                <div><strong><?= htmlspecialchars($r['nama_game']) ?></strong></div>
                                <div style="font-size: 0.85rem; color: var(--text-muted);"><?= htmlspecialchars($r['nama_akun']) ?></div>
                            </td>
                            <td><?= date('d M Y', strtotime($r['tanggal_mulai'])) ?></td>
                            <td><?= date('d M Y', strtotime($r['tanggal_jatuh_tempo'])) ?></td>
                            <td><?= $r['tanggal_pengembalian'] ? date('d M Y', strtotime($r['tanggal_pengembalian'])) : '-' ?></td>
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
                                <?php else: ?>
                                    <span class="badge badge-inactive"><?= $r['status'] ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="/my-rentals/<?= $r['id'] ?>" class="btn btn-secondary btn-sm">Detail</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
