<div style="margin-bottom: 2rem; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem;">
    <div>
        <h1 style="font-size: 2rem; margin-bottom: 0.3rem;">Katalog Akun Game</h1>
        <p style="color: var(--text-muted);">Cari dan sewa akun game impianmu secara aman dan cepat.</p>
    </div>
</div>

<!-- Search & Filter Form -->
<div class="glass-card" style="margin-bottom: 2rem; padding: 1.25rem;">
    <form action="/catalog" method="GET" style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: center;">
        <div style="flex: 1; min-width: 240px;">
            <input type="text" name="search" class="form-control" placeholder="Cari berdasarkan nama game atau akun (contoh: Mobile Legends)..." value="<?= htmlspecialchars($search) ?>">
        </div>

        <div style="min-width: 180px;">
            <select name="category" class="form-control">
                <option value="">Semua Kategori</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= $selectedCategory == $cat['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['nama_kategori']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            🔍 Cari Akun
        </button>
        <?php if (!empty($search) || !empty($selectedCategory)): ?>
            <a href="/catalog" class="btn btn-secondary">Reset Filter</a>
        <?php endif; ?>
    </form>
</div>

<!-- Game Cards Grid -->
<?php if (empty($accounts)): ?>
    <div class="glass-card" style="text-align: center; padding: 3rem 1rem;">
        <div style="font-size: 3rem; margin-bottom: 0.5rem;">🔍</div>
        <h3>Tidak Ada Akun Ditemukan</h3>
        <p style="color: var(--text-muted); margin-top: 0.5rem;">Coba ubah kata kunci pencarian atau kategori yang dipilih.</p>
    </div>
<?php else: ?>
    <div class="grid-cards">
        <?php foreach ($accounts as $account): ?>
            <div class="game-card">
                <div class="card-header-banner">
                    <div class="game-icon-box">🎮</div>
                    <div class="card-badge-status">
                        <?php if ($account['status'] === 'available'): ?>
                            <span class="badge badge-available">Available</span>
                        <?php elseif ($account['status'] === 'rented'): ?>
                            <span class="badge badge-rented">Rented</span>
                        <?php else: ?>
                            <span class="badge badge-inactive">Inactive</span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="card-body">
                    <h3 class="game-title"><?= htmlspecialchars($account['nama_game']) ?></h3>
                    <div class="account-unit-code">UNIT: <?= htmlspecialchars($account['kode_unit']) ?></div>
                    <div style="font-size: 0.9rem; color: #cbd5e1; margin-bottom: 0.8rem; font-weight: 500;">
                        <?= htmlspecialchars($account['nama_akun']) ?>
                    </div>

                    <div class="category-tags">
                        <?php if (!empty($account['categories'])): ?>
                            <?php foreach ($account['categories'] as $cat): ?>
                                <span class="tag-category"><?= htmlspecialchars($cat['nama_kategori']) ?></span>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <span class="tag-category">General</span>
                        <?php endif; ?>
                    </div>

                    <div class="card-price-row">
                        <div>
                            <span class="price-tag">Rp <?= number_format($account['harga_per_hari'], 0, ',', '.') ?></span>
                            <span class="price-unit">/ hari</span>
                        </div>
                        
                        <a href="/accounts/<?= $account['id'] ?>" class="btn btn-primary btn-sm">
                            Detail & Rental
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
        <div class="pagination">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="/catalog?search=<?= urlencode($search) ?>&category=<?= $selectedCategory ?>&page=<?= $i ?>" 
                   class="page-item <?= $currentPage == $i ? 'active' : '' ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
        </div>
    <?php endif; ?>
<?php endif; ?>
