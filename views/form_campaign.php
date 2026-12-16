<?php
$modeRevisi = $campaignEdit !== null && $campaignEdit['status_campaign'] === 'Ditolak';
$judulForm = $campaignEdit === null ? 'Buat Campaign' : ($modeRevisi ? 'Revisi Campaign' : 'Edit Campaign');
$judulHalaman = $judulForm;
require __DIR__ . '/layout/header.php';
$nilaiLama = static function (string $nama) use ($old): string {
    return e((string) ($old[$nama] ?? ''));
};
?>
<section class="bagian-halaman">
    <div class="pf-tray">
        <div class="mb-4">
            <h1 class="pf-h1"><?= e($judulForm) ?></h1>
            <p class="pf-subjudul mb-0 mt-1">
                <?= $campaignEdit !== null
                    ? 'Perubahan pada campaign "' . e($campaignEdit['judul']) . '" akan kembali menunggu verifikasi admin.'
                    : 'Campaign baru akan berstatus Pending setelah dikirim.' ?>
            </p>
        </div>

        <?php if ($errors !== []): ?>
            <div class="alert alert-danger" role="alert">
                <p class="fw-semibold mb-1">Periksa kembali data campaign:</p>
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?= e(BASE_URL) ?>/kirim_campaign.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= e(tokenCsrf()) ?>">
            <?php if ($campaignEdit !== null): ?>
                <input type="hidden" name="id_campaign" value="<?= e((string) $campaignEdit['id_campaign']) ?>">
            <?php endif; ?>
            <div class="mb-3">
                <label class="form-label" for="judul">Judul Campaign</label>
                <input class="form-control" type="text" id="judul" name="judul" maxlength="255" required value="<?= $nilaiLama('judul') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label" for="jenis">Jenis Campaign</label>
                <select class="form-select" id="jenis" name="jenis" required>
                    <option value="">Pilih jenis</option>
                    <?php foreach ($daftarJenis as $jenis): ?>
                        <option value="<?= e($jenis) ?>" <?= ($old['jenis'] ?? '') === $jenis ? 'selected' : '' ?>><?= e($jenis) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label" for="deskripsi">Deskripsi</label>
                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="5" required><?= $nilaiLama('deskripsi') ?></textarea>
            </div>
            <div class="row g-3">
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="target_dana">Target Dana (Rp)</label>
                    <input class="form-control" type="number" id="target_dana" name="target_dana" min="0.01" step="0.01" required value="<?= $nilaiLama('target_dana') ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="deadline">Deadline</label>
                    <input class="form-control" type="date" id="deadline" name="deadline" min="<?= e(date('Y-m-d')) ?>" required value="<?= $nilaiLama('deadline') ?>">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label" for="dokumen_campaign">Dokumen Campaign</label>
                <input class="form-control" type="file" id="dokumen_campaign" name="dokumen_campaign" accept=".pdf,.jpg,.jpeg,.png" <?= $campaignEdit !== null ? '' : 'required' ?>>
                <div class="form-text">
                    <?= $campaignEdit !== null
                        ? 'Biarkan kosong untuk mempertahankan dokumen yang sudah diunggah. Format PDF/JPG/JPEG/PNG, maksimal 2 MB.'
                        : 'Wajib, format PDF/JPG/JPEG/PNG, maksimal 2 MB.' ?>
                </div>
                <?php if ($campaignEdit !== null && !empty($campaignEdit['dokumen_campaign'])): ?>
                    <div class="form-text">Dokumen saat ini: <?= e($campaignEdit['dokumen_campaign']) ?></div>
                <?php endif; ?>
            </div>
            <div class="mb-4">
                <label class="form-label" for="gambar_campaign">Gambar Campaign (opsional)</label>
                <input class="form-control" type="file" id="gambar_campaign" name="gambar_campaign" accept=".jpg,.jpeg,.png">
                <div class="form-text">Format JPG/JPEG/PNG, maksimal 2 MB.</div>
                <?php if ($campaignEdit !== null && !empty($campaignEdit['gambar_campaign'])): ?>
                    <div class="form-text">Gambar saat ini: <?= e($campaignEdit['gambar_campaign']) ?></div>
                <?php endif; ?>
            </div>
            <div class="d-flex gap-2">
                <button class="btn-pf-cta" type="submit"><?= $campaignEdit !== null ? ($modeRevisi ? 'Simpan Revisi' : 'Simpan Perubahan') : 'Kirim Campaign' ?></button>
                <a class="btn-pf-outline" href="<?= e(BASE_URL) ?>/dashboard_fundraiser.php">Batal</a>
            </div>
        </form>
    </div>
</section>
<?php require __DIR__ . '/layout/footer.php'; ?>
