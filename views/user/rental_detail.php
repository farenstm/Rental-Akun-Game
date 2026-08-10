<div style="margin-bottom: 1.5rem;">
    <a href="/my-rentals" style="color: var(--text-muted); font-size: 0.9rem;">← Kembali ke Riwayat Rental</a>
</div>

<div class="glass-card" style="max-width: 720px; margin: 0 auto;">
    <div style="display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid var(--border-color); padding-bottom: 1rem; margin-bottom: 1.5rem;">
        <div>
            <h2 style="font-size: 1.5rem;">Detail Transaksi Rental #<?= $rental['id'] ?></h2>
            <div style="font-size: 0.85rem; color: var(--text-muted);">Dirental pada: <?= date('d M Y H:i', strtotime($rental['created_at'])) ?></div>
        </div>

        <div>
            <?php if ($rental['status'] === 'active'): ?>
                <span class="badge badge-rented" style="font-size: 0.9rem;">Rental Aktif</span>
            <?php elseif ($rental['status'] === 'returned'): ?>
                <span class="badge badge-returned" style="font-size: 0.9rem;">Sudah Dikembalikan</span>
            <?php elseif ($rental['status'] === 'late'): ?>
                <span class="badge badge-late" style="font-size: 0.9rem;">Dikembalikan Terlambat</span>
            <?php endif; ?>
        </div>
    </div>

    <!-- Game Account Info -->
    <div style="margin-bottom: 1.5rem;">
        <h4 style="color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.5rem;">Informasi Akun Game:</h4>
        <div style="padding: 1rem; background: rgba(15, 23, 42, 0.6); border-radius: var(--radius-sm); border: 1px solid var(--border-color);">
            <div style="font-size: 1.2rem; font-weight: 700; color: #fff;"><?= htmlspecialchars($rental['nama_game']) ?></div>
            <div style="color: var(--primary); font-family: var(--font-heading); font-size: 0.9rem; font-weight: 600;">
                Kode Unit: <?= htmlspecialchars($rental['kode_unit']) ?>
            </div>
            <div style="font-size: 0.95rem; color: #cbd5e1; margin-top: 0.3rem;"><?= htmlspecialchars($rental['nama_akun']) ?></div>
        </div>
    </div>

    <!-- Login Credentials (Only for Active Rentals) -->
    <?php if ($rental['status'] === 'active'): ?>
        <div style="margin-bottom: 1.5rem; padding: 1.2rem; background: rgba(0, 242, 254, 0.08); border: 1px solid rgba(0, 242, 254, 0.3); border-radius: var(--radius-sm);">
            <h4 style="color: var(--primary); margin-bottom: 0.8rem; display: flex; align-items: center; gap: 0.5rem;">
                🔑 Data Akses Login Akun Game
            </h4>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; font-size: 0.95rem;">
                <div>
                    <span style="color: var(--text-muted); font-size: 0.85rem; display: block;">Username / ID:</span>
                    <strong style="color: #fff; font-family: monospace; font-size: 1rem;"><?= htmlspecialchars($rental['username_akun']) ?></strong>
                </div>
                <div>
                    <span style="color: var(--text-muted); font-size: 0.85rem; display: block;">Password:</span>
                    <strong style="color: #fff; font-family: monospace; font-size: 1rem;"><?= htmlspecialchars($rental['password_akun'] ?: 'Diberikan terpisah') ?></strong>
                </div>
            </div>
            <p style="font-size: 0.8rem; color: var(--text-muted); margin-top: 0.8rem;">
                ⚠️ Harap jaga kerahasiaan data login ini dan dilarang mengubah data akun/password!
            </p>
        </div>
    <?php endif; ?>

    <!-- Rental Dates & Financial Breakdown -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
        <div>
            <h4 style="color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase; margin-bottom: 0.5rem;">Jadwal Rental:</h4>
            <ul style="list-style: none; font-size: 0.9rem; display: flex; flex-direction: column; gap: 0.4rem;">
                <li><strong>Tanggal Mulai:</strong> <?= date('d F Y', strtotime($rental['tanggal_mulai'])) ?></li>
                <li><strong>Jatuh Tempo:</strong> <?= date('d F Y', strtotime($rental['tanggal_jatuh_tempo'])) ?></li>
                <li><strong>Tanggal Pengembalian:</strong> <?= $rental['tanggal_pengembalian'] ? date('d F Y', strtotime($rental['tanggal_pengembalian'])) : 'Belum Dikembalikan' ?></li>
                <li><strong>Durasi:</strong> <?= $rental['durasi'] ?> Hari</li>
            </ul>
        </div>

        <div>
            <h4 style="color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase; margin-bottom: 0.5rem;">Rincian Biaya:</h4>
            <ul style="list-style: none; font-size: 0.9rem; display: flex; flex-direction: column; gap: 0.4rem;">
                <li><strong>Harga / Hari:</strong> Rp <?= number_format($rental['harga_per_hari'], 0, ',', '.') ?></li>
                <li><strong>Total Biaya Rental:</strong> Rp <?= number_format($rental['total_harga'], 0, ',', '.') ?></li>
                <li><strong>Denda Keterlambatan:</strong> <span style="color: <?= $rental['jumlah_denda'] > 0 ? '#ef4444' : '#fff' ?>;">Rp <?= number_format($rental['jumlah_denda'], 0, ',', '.') ?></span></li>
            </ul>
        </div>
    </div>

    <!-- Admin Return Notice -->
    <?php if ($rental['status'] === 'active'): ?>
        <div style="padding: 1rem; background: rgba(245, 158, 11, 0.1); border: 1px solid rgba(245, 158, 11, 0.3); border-radius: var(--radius-sm); font-size: 0.85rem; color: #fcd34d;">
            📞 <strong>Ingin mengembalikan akun ini?</strong><br>
            Sesuai aturan sistem, pengembalian akun diproses langsung oleh Admin. Silakan hubungi Admin GameRent untuk menyelesaikan proses pengembalian.
        </div>
    <?php endif; ?>
</div>
