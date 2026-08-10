<div style="margin-bottom: 1.5rem;">
    <a href="/catalog" style="color: var(--text-muted); font-size: 0.9rem;">← Kembali ke Katalog</a>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 2rem; align-items: start;">
    <!-- Account Information Card -->
    <div class="glass-card">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem;">
            <span class="account-unit-code" style="font-size: 1rem;">UNIT CODE: <?= htmlspecialchars($account['kode_unit']) ?></span>
            <?php if ($account['status'] === 'available'): ?>
                <span class="badge badge-available">Available</span>
            <?php elseif ($account['status'] === 'rented'): ?>
                <span class="badge badge-rented">Sedang Dirental</span>
            <?php else: ?>
                <span class="badge badge-inactive">Tidak Aktif</span>
            <?php endif; ?>
        </div>

        <h1 style="font-size: 2.2rem; margin-bottom: 0.3rem;"><?= htmlspecialchars($account['nama_game']) ?></h1>
        <h3 style="color: var(--primary); font-weight: 500; margin-bottom: 1.2rem;"><?= htmlspecialchars($account['nama_akun']) ?></h3>

        <div class="category-tags" style="margin-bottom: 1.5rem;">
            <?php foreach ($account['categories'] as $cat): ?>
                <span class="tag-category" style="font-size: 0.85rem; padding: 0.3rem 0.8rem;">
                    🏷️ <?= htmlspecialchars($cat['nama_kategori']) ?>
                </span>
            <?php endforeach; ?>
        </div>

        <div style="padding: 1.2rem; background: rgba(15, 23, 42, 0.6); border-radius: var(--radius-sm); border: 1px solid var(--border-color); margin-bottom: 1.5rem;">
            <div style="font-size: 0.85rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em; font-weight: 600;">Harga Rental</div>
            <div style="font-size: 2rem; font-family: var(--font-heading); font-weight: 800; color: #ffffff; margin-top: 0.2rem;">
                Rp <?= number_format($account['harga_per_hari'], 0, ',', '.') ?> <span style="font-size: 0.9rem; font-weight: 400; color: var(--text-muted);">/ hari</span>
            </div>
        </div>

        <div style="margin-bottom: 1.5rem;">
            <h4 style="margin-bottom: 0.5rem; color: var(--text-muted);">Deskripsi Akun:</h4>
            <p style="white-space: pre-line; color: #cbd5e1; font-size: 0.95rem; line-height: 1.7;">
                <?= htmlspecialchars($account['deskripsi'] ?: 'Tidak ada deskripsi.') ?>
            </p>
        </div>
    </div>

    <!-- Rental Form Card -->
    <div class="glass-card">
        <h2 style="margin-bottom: 1.2rem;">Form Sewa Akun</h2>

        <?php if ($userActiveRentals >= $maxRentals): ?>
            <div class="alert alert-error" style="flex-direction: column; align-items: flex-start;">
                <strong>⚠️ Batas Maksimal Rental Tercapai!</strong>
                <p style="font-size: 0.9rem; margin-top: 0.3rem;">
                    Anda saat ini memiliki <strong><?= $userActiveRentals ?> rental aktif</strong>. Maksimal rental bersamaan adalah <?= $maxRentals ?> akun. 
                    Silakan hubungi Admin untuk mengembalikan salah satu akun terlebih dahulu sebelum membuat rental baru.
                </p>
            </div>
            <a href="/my-rentals" class="btn btn-secondary" style="width: 100%;">Lihat Rental Aktif Saya</a>

        <?php elseif ($account['status'] !== 'available'): ?>
            <div class="alert alert-error">
                ⚠️ Maaf, akun game ini sedang dirental oleh user lain atau status tidak aktif.
            </div>
            <a href="/catalog" class="btn btn-secondary" style="width: 100%;">Pilih Akun Lain</a>

        <?php else: ?>
            <form action="/rentals" method="POST">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                <input type="hidden" name="game_account_id" value="<?= $account['id'] ?>">

                <div class="form-group">
                    <label class="form-label" for="rental_start_date">Tanggal Mulai Rental</label>
                    <input type="date" id="rental_start_date" name="tanggal_mulai" class="form-control" 
                           value="<?= date('Y-m-d') ?>" min="<?= date('Y-m-d') ?>" data-price="<?= $account['harga_per_hari'] ?>" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="rental_end_date">Tanggal Pengembalian (Rencana Selesai)</label>
                    <input type="date" id="rental_end_date" name="tanggal_jatuh_tempo" class="form-control" 
                           value="<?= date('Y-m-d', strtotime('+1 day')) ?>" min="<?= date('Y-m-d') ?>" required>
                    <small style="color: var(--text-muted); font-size: 0.8rem; display: block; margin-top: 0.3rem;">
                        ⚡ Maksimal durasi rental adalah <strong>5 hari</strong>.
                    </small>
                </div>

                <div style="padding: 1rem; background: rgba(0, 242, 254, 0.05); border: 1px solid rgba(0, 242, 254, 0.2); border-radius: var(--radius-sm); margin-bottom: 1.5rem;">
                    <div style="display: flex; justify-content: space-between; font-size: 0.9rem; margin-bottom: 0.4rem; color: var(--text-muted);">
                        <span>Durasi Rental:</span>
                        <strong id="rental_duration_days" style="color: #fff;">1 Hari</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; font-size: 1.1rem; font-weight: 700; color: #fff;">
                        <span>Total Biaya:</span>
                        <span id="rental_total_price" style="color: var(--primary);">Rp <?= number_format($account['harga_per_hari'], 0, ',', '.') ?></span>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.8rem;">
                    🚀 Konfirmasi Rental Sekarang
                </button>
            </form>
        <?php endif; ?>
    </div>
</div>
