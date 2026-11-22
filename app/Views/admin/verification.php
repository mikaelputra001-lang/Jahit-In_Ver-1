<section class="border-b border-line bg-surface">
    <div class="container-page py-6 lg:py-8">
        <nav class="flex flex-wrap items-center gap-1.5 text-[11.5px] text-muted" aria-label="Breadcrumb">
            <a href="<?= url('/admin/verifikasi') ?>" class="hover:text-maroon">Verifikasi penjahit</a>
            <span>/</span>
            <span class="text-maroon"><?= e($tailor['business_name']) ?></span>
        </nav>
        <div class="mt-4 flex flex-wrap items-start justify-between gap-3">
            <div>
                <p class="eyebrow">Detail verifikasi</p>
                <h1 class="display-page mt-2"><?= e($tailor['business_name']) ?></h1>
                <p class="mt-2 max-w-2xl text-[13.5px] leading-relaxed text-muted"><?= e($tailor['owner_name']) ?> · <?= e($tailor['city']) ?> · <?= e($tailor['address'] ?? 'Alamat belum diisi') ?></p>
            </div>
            <?= status_badge($tailor['verification_status'], 'verification') ?>
        </div>
    </div>
</section>

<section class="container-page grid gap-5 py-7 lg:grid-cols-[1fr_360px]">
    <div class="space-y-5">
        <div class="card card-padded">
            <h2 class="font-display text-[22px] font-semibold text-maroon">Dokumen</h2>
            <?php if (!$documents): ?>
                <div class="empty-state mt-4"><p class="text-[13px] text-muted">Belum ada dokumen.</p></div>
            <?php else: ?>
                <div class="mt-4 space-y-3">
                    <?php foreach ($documents as $document): ?>
                        <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-line bg-surface px-4 py-3">
                            <div class="min-w-0">
                                <p class="font-sans text-[13.5px] font-semibold text-maroon"><?= e($document['type'] === 'identitas' ? 'Identitas' : 'Tempat usaha') ?></p>
                                <p class="mt-0.5 text-[11px] text-muted"><?= e($document['original_name'] ?: $document['file_path']) ?></p>
                            </div>
                            <div class="flex items-center gap-2">
                                <?= status_badge($document['status'], 'verification') ?>
                                <a href="<?= url('/admin/dokumen/' . $document['id']) ?>" target="_blank" rel="noopener" class="btn btn-sm btn-outline"><?= icon('eye', 'h-4 w-4') ?> Lihat</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="card card-padded">
            <h2 class="font-display text-[22px] font-semibold text-maroon">Layanan yang ditawarkan</h2>
            <?php if (!$services): ?>
                <div class="empty-state mt-4"><p class="text-[13px] text-muted">Belum ada layanan.</p></div>
            <?php else: ?>
                <div class="mt-4 space-y-2">
                    <?php foreach ($services as $service): ?>
                        <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-line bg-surface px-3 py-2.5">
                            <div>
                                <p class="font-sans text-[13px] font-semibold text-maroon"><?= e($service['name']) ?></p>
                                <p class="text-[11px] text-muted"><?= e(\App\Support\Status::serviceCategory($service['category'])) ?> · <?= format_rupiah_range($service['price_min'], $service['price_max']) ?></p>
                            </div>
                            <span class="badge <?= $service['is_active'] ? 'badge-success' : 'badge-neutral' ?>"><?= $service['is_active'] ? 'Aktif' : 'Nonaktif' ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="card card-padded">
            <h2 class="font-display text-[22px] font-semibold text-maroon">Informasi usaha</h2>
            <dl class="mt-4 grid gap-4 sm:grid-cols-2">
                <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Deskripsi</dt><dd class="mt-1 text-[13px] text-ink/80"><?= e($tailor['description'] ?: '—') ?></dd></div>
                <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Jam kerja</dt><dd class="mt-1 text-[13px] text-ink/80"><?= e($tailor['working_hours'] ?: '—') ?></dd></div>
                <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Radius layanan</dt><dd class="mt-1 text-[13px] text-ink/80"><?= e($tailor['service_radius_km']) ?> km</dd></div>
                <div><dt class="text-[10.5px] font-semibold uppercase tracking-wide text-muted">Kunjungan</dt><dd class="mt-1 text-[13px] text-ink/80"><?= $tailor['visit_mode'] ? 'Aktif, radius ' . (int) $tailor['visit_radius_km'] . ' km' : 'Tidak aktif' ?></dd></div>
            </dl>
        </div>
    </div>

    <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start">
        <div class="card card-padded">
            <h2 class="font-display text-[22px] font-semibold text-maroon">Keputusan verifikasi</h2>
            <form method="post" action="<?= url('/admin/verifikasi/' . $tailor['id']) ?>" class="mt-4 space-y-4">
                <?= csrf_field() ?>
                <div>
                    <label class="label" for="decision">Keputusan <span class="text-danger">*</span></label>
                    <select id="decision" name="decision" class="select" required>
                        <option value="approved">Setujui verifikasi</option>
                        <option value="rejected">Tolak verifikasi</option>
                    </select>
                </div>
                <div>
                    <label class="label" for="note">Catatan <span class="font-normal text-muted">(wajib bila ditolak)</span></label>
                    <textarea id="note" name="note" rows="3" maxlength="500" class="textarea" placeholder="Catatan untuk penjahit."></textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-block btn-sm">Simpan keputusan</button>
            </form>
        </div>
        <div class="notice !text-[11.5px]">
            <strong class="text-maroon">Demo:</strong> berkas contoh hanya tersedia untuk admin melalui tautan Lihat.
        </div>
    </aside>
</section>
