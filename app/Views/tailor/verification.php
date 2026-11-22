<section class="border-b border-line bg-surface">
    <div class="container-page py-6 lg:py-8">
        <p class="eyebrow">Panel penjahit</p>
        <h1 class="display-page mt-2">Verifikasi penjahit</h1>
        <p class="mt-2 max-w-2xl text-[13.5px] leading-relaxed text-muted">Unggah dokumen identitas dan tempat usaha. Admin akan meninjau sebelum akun dapat menerima pesanan. Semua data adalah data demo.</p>
    </div>
</section>

<section class="container-page py-7">
    <div class="grid gap-5 lg:grid-cols-[1fr_360px]">
        <div class="space-y-5">
            <div class="card card-padded">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 class="font-display text-[22px] font-semibold text-maroon">Status verifikasi</h2>
                        <p class="mt-1 text-[12px] text-muted">Status saat ini: <?= e(\App\Support\Status::label('verification', $tailor['verification_status'])) ?></p>
                    </div>
                    <?= status_badge($tailor['verification_status'], 'verification') ?>
                </div>
                <?php if (!empty($tailor['verification_note'])): ?>
                    <div class="mt-4 rounded-xl border border-danger/20 bg-danger/5 p-4 text-[12.5px]">
                        <p class="font-semibold text-maroon">Catatan admin:</p>
                        <p class="mt-1 text-ink/80"><?= e($tailor['verification_note']) ?></p>
                    </div>
                <?php endif; ?>
                <?php if ($tailor['verification_status'] === 'approved'): ?>
                    <p class="mt-4 text-[13px] text-success">Akun Anda sudah terverifikasi dan dapat menerima pesanan.</p>
                <?php endif; ?>
            </div>

            <div class="card card-padded">
                <h2 class="font-display text-[22px] font-semibold text-maroon">Dokumen terunggah</h2>
                <?php if (!$documents): ?>
                    <div class="empty-state mt-4">
                        <p class="text-[13px] text-muted">Belum ada dokumen. Unggah identitas dan tempat usaha.</p>
                    </div>
                <?php else: ?>
                    <div class="mt-4 space-y-3">
                        <?php foreach ($documents as $document): ?>
                            <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-line bg-surface px-4 py-3">
                                <div class="min-w-0">
                                    <p class="font-sans text-[13.5px] font-semibold text-maroon"><?= e($document['type'] === 'identitas' ? 'Identitas' : 'Tempat usaha') ?></p>
                                    <p class="mt-0.5 text-[11px] text-muted"><?= e($document['original_name'] ?: $document['file_path']) ?> · <?= e(format_date($document['created_at'])) ?></p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <?= status_badge($document['status'], 'verification') ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start">
            <div class="card card-padded">
                <h2 class="font-display text-[22px] font-semibold text-maroon">Unggah dokumen</h2>
                <?php if ($tailor['verification_status'] === 'approved'): ?>
                    <p class="mt-3 text-[12px] text-muted">Akun sudah terverifikasi. Dokumen tambahan tidak diperlukan.</p>
                <?php else: ?>
                    <form method="post" action="<?= url('/penjahit/verifikasi') ?>" enctype="multipart/form-data" class="mt-4 space-y-4">
                        <?= csrf_field() ?>
                        <div>
                            <label class="label" for="type">Jenis dokumen <span class="text-danger">*</span></label>
                            <select id="type" name="type" class="select" required>
                                <option value="identitas">Identitas (KTP/SIM)</option>
                                <option value="tempat_usaha">Tempat usaha</option>
                            </select>
                        </div>
                        <div>
                            <label class="label" for="document">Berkas <span class="text-danger">*</span></label>
                            <input id="document" name="document" type="file" class="input !py-2.5" required>
                            <p class="hint">JPG, PNG, WebP, atau PDF.</p>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block btn-sm">Unggah dokumen</button>
                    </form>
                <?php endif; ?>
            </div>
            <div class="notice !text-[11.5px]">
                <strong class="text-maroon">Demo:</strong> berkas contoh disimpan di folder privat dan hanya dapat diakses admin.
            </div>
        </aside>
    </div>
</section>
