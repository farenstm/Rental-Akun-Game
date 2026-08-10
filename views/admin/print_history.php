<!-- Filter Controls (Hidden during print) -->
<div class="no-print" style="margin-bottom: 2rem;">
    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem;">
        <div>
            <h1 style="font-size: 2rem; margin-bottom: 0.3rem;">Laporan & Cetak Riwayat Rental</h1>
            <p style="color: var(--text-muted);">Halaman khusus untuk melihat dan mencetak dokumen laporan riwayat rental anggota.</p>
        </div>

        <button onclick="window.print()" class="btn btn-primary" style="padding: 0.8rem 1.6rem; font-size: 1rem;">
            🖨️ Cetak Laporan Riwayat
        </button>
    </div>

    <div class="glass-card" style="padding: 1.25rem;">
        <form action="/admin/print-history" method="GET" style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: center;">
            <div style="min-width: 200px;">
                <label class="form-label" style="margin-bottom: 0.2rem;">Filter Anggota:</label>
                <select name="user_id" class="form-control">
                    <option value="">Semua Anggota</option>
                    <?php foreach ($members as $m): ?>
                        <option value="<?= $m['id'] ?>" <?= $selectedUserId == $m['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($m['name']) ?> (<?= htmlspecialchars($m['email']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div style="min-width: 160px;">
                <label class="form-label" style="margin-bottom: 0.2rem;">Filter Status:</label>
                <select name="status" class="form-control">
                    <option value="">Semua Status</option>
                    <option value="active" <?= $selectedStatus === 'active' ? 'selected' : '' ?>>Aktif</option>
                    <option value="returned" <?= $selectedStatus === 'returned' ? 'selected' : '' ?>>Dikembalikan</option>
                    <option value="late" <?= $selectedStatus === 'late' ? 'selected' : '' ?>>Terlambat</option>
                </select>
            </div>

            <div style="flex: 1; min-width: 200px;">
                <label class="form-label" style="margin-bottom: 0.2rem;">Kata Kunci Search:</label>
                <input type="text" name="search" class="form-control" placeholder="Game / Kode Unit / Nama..." value="<?= htmlspecialchars($search) ?>">
            </div>

            <div style="margin-top: 1.3rem;">
                <button type="submit" class="btn btn-primary btn-sm">Terapkan Filter</button>
                <?php if (!empty($selectedUserId) || !empty($selectedStatus) || !empty($search)): ?>
                    <a href="/admin/print-history" class="btn btn-secondary btn-sm">Reset</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<!-- Printable Header Document -->
<div class="print-header" style="text-align: center; margin-bottom: 2rem; border-bottom: 2px solid #00f2fe; padding-bottom: 1rem;">
    <h1 style="font-size: 2rem; color: #ffffff; font-family: var(--font-heading); margin-bottom: 0.3rem;">
        🎮 GAMERENT — LAPORAN RIWAYAT RENTAL ANGGOTA
    </h1>
    <p style="font-size: 0.9rem; color: var(--text-muted);">
        Dicetak pada: <strong><?= date('d F Y H:i:s') ?></strong> 
        <?php if ($selectedMember): ?>
            | Anggota: <strong><?= htmlspecialchars($selectedMember['name']) ?> (<?= htmlspecialchars($selectedMember['email']) ?>)</strong>
        <?php else: ?>
            | Anggota: <strong>Semua Anggota</strong>
        <?php endif; ?>
    </p>
</div>

<!-- Report Table -->
<div class="table-responsive">
    <table class="data-table" style="width: 100%;">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Anggota</th>
                <th>Email</th>
                <th>Kode Akun</th>
                <th>Nama Game</th>
                <th>Tanggal Mulai</th>
                <th>Tanggal Jatuh Tempo</th>
                <th>Tanggal Pengembalian</th>
                <th>Durasi</th>
                <th>Total Harga</th>
                <th>Denda</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($rentals)): ?>
                <tr>
                    <td colspan="12" style="text-align: center; padding: 2rem;">Tidak ada data riwayat rental yang sesuai dengan filter.</td>
                </tr>
            <?php else: ?>
                <?php $no = 1; foreach ($rentals as $r): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><strong><?= htmlspecialchars($r['user_name']) ?></strong></td>
                        <td><?= htmlspecialchars($r['user_email']) ?></td>
                        <td><strong style="color: var(--primary); font-family: monospace;"><?= htmlspecialchars($r['kode_unit']) ?></strong></td>
                        <td><?= htmlspecialchars($r['nama_game']) ?></td>
                        <td><?= date('d/m/Y', strtotime($r['tanggal_mulai'])) ?></td>
                        <td><?= date('d/m/Y', strtotime($r['tanggal_jatuh_tempo'])) ?></td>
                        <td><?= $r['tanggal_pengembalian'] ? date('d/m/Y', strtotime($r['tanggal_pengembalian'])) : '-' ?></td>
                        <td><?= $r['durasi'] ?> Hari</td>
                        <td>Rp <?= number_format($r['total_harga'], 0, ',', '.') ?></td>
                        <td style="color: <?= $r['jumlah_denda'] > 0 ? '#ef4444' : 'inherit' ?>;">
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
            <?php endif; ?>
        </tbody>
    </table>
</div>

<div style="margin-top: 3rem; display: flex; justify-content: flex-end;" class="print-signature">
    <div style="text-align: center; min-width: 220px;">
        <p style="font-size: 0.9rem; margin-bottom: 4rem;">Penanggung Jawab / Admin,</p>
        <p style="font-weight: 700; border-bottom: 1px solid #ffffff; padding-bottom: 0.3rem;">( Administrator GameRent )</p>
    </div>
</div>
