<div style="margin-bottom: 1.5rem;">
    <a href="/admin/rentals" style="color: var(--text-muted); font-size: 0.9rem;">← Kembali ke Daftar Rental</a>
</div>

<div class="glass-card" style="max-width: 680px; margin: 0 auto;">
    <div style="display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid var(--border-color); padding-bottom: 1rem; margin-bottom: 1.5rem;">
        <div>
            <h1 style="font-size: 1.8rem; margin-bottom: 0.2rem;">Proses Pengembalian Akun</h1>
            <div style="font-size: 0.85rem; color: var(--text-muted);">Transaksi Rental #<?= $rental['id'] ?></div>
        </div>
        <span class="badge badge-rented" style="font-size: 0.9rem;">Rental Aktif</span>
    </div>

    <!-- Details Grid -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.8rem;">
        <div style="padding: 1rem; background: rgba(15, 23, 42, 0.6); border-radius: var(--radius-sm); border: 1px solid var(--border-color);">
            <h4 style="color: var(--text-muted); font-size: 0.8rem; text-transform: uppercase; margin-bottom: 0.5rem;">Data Anggota:</h4>
            <div style="font-size: 1.1rem; font-weight: 700; color: #fff;"><?= htmlspecialchars($rental['user_name']) ?></div>
            <div style="font-size: 0.85rem; color: var(--text-muted);"><?= htmlspecialchars($rental['user_email']) ?></div>
            <div style="font-size: 0.85rem; color: var(--text-muted); margin-top: 0.2rem;">Telp: <?= htmlspecialchars($rental['user_phone'] ?: '-') ?></div>
        </div>

        <div style="padding: 1rem; background: rgba(15, 23, 42, 0.6); border-radius: var(--radius-sm); border: 1px solid var(--border-color);">
            <h4 style="color: var(--text-muted); font-size: 0.8rem; text-transform: uppercase; margin-bottom: 0.5rem;">Akun Game:</h4>
            <div style="font-size: 1.1rem; font-weight: 700; color: #fff;"><?= htmlspecialchars($rental['nama_game']) ?></div>
            <div style="color: var(--primary); font-family: monospace; font-size: 0.9rem; font-weight: 600;">Kode Unit: <?= htmlspecialchars($rental['kode_unit']) ?></div>
            <div style="font-size: 0.85rem; color: var(--text-muted); margin-top: 0.2rem;"><?= htmlspecialchars($rental['nama_akun']) ?></div>
        </div>
    </div>

    <!-- Date Details -->
    <div style="padding: 1rem; background: rgba(255, 255, 255, 0.03); border-radius: var(--radius-sm); border: 1px solid var(--border-color); margin-bottom: 1.8rem; font-size: 0.95rem;">
        <div style="display: flex; justify-content: space-between; margin-bottom: 0.4rem;">
            <span style="color: var(--text-muted);">Tanggal Mulai:</span>
            <strong><?= date('d F Y', strtotime($rental['tanggal_mulai'])) ?></strong>
        </div>
        <div style="display: flex; justify-content: space-between; margin-bottom: 0.4rem;">
            <span style="color: var(--text-muted);">Tanggal Jatuh Tempo:</span>
            <strong style="color: #fcd34d;"><?= date('d F Y', strtotime($rental['tanggal_jatuh_tempo'])) ?></strong>
        </div>
        <div style="display: flex; justify-content: space-between; margin-bottom: 0.4rem;">
            <span style="color: var(--text-muted);">Tarif per Hari:</span>
            <strong>Rp <?= number_format($rental['harga_per_hari'], 0, ',', '.') ?></strong>
        </div>
        <div style="display: flex; justify-content: space-between;">
            <span style="color: var(--text-muted);">Total Biaya Rental:</span>
            <strong style="color: var(--primary);">Rp <?= number_format($rental['total_harga'], 0, ',', '.') ?></strong>
        </div>
    </div>

    <!-- Return Form -->
    <form action="/admin/rentals/<?= $rental['id'] ?>/return" method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label class="form-label" for="tanggal_pengembalian">Input Tanggal Pengembalian Aktual *</label>
            <input type="date" id="tanggal_pengembalian" name="tanggal_pengembalian" class="form-control" 
                   value="<?= date('Y-m-d') ?>" required>
            <small style="color: var(--text-muted); font-size: 0.8rem; display: block; margin-top: 0.4rem;">
                💡 Jika tanggal pengembalian melewati tanggal jatuh tempo (<strong><?= date('d F Y', strtotime($rental['tanggal_jatuh_tempo'])) ?></strong>), sistem akan menghitung denda otomatis sebesar <strong>Rp <?= number_format($defaultFineRate, 0, ',', '.') ?> / hari terlambat</strong>.
            </small>
        </div>

        <button type="submit" class="btn btn-warning" style="width: 100%; padding: 0.8rem; font-size: 1rem;">
            ✅ Memproses Pengembalian & Kembalikan Akun ke 'Available'
        </button>
    </form>
</div>
