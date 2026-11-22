<section class="border-b border-line bg-surface">
    <div class="container-page py-6 lg:py-8">
        <p class="eyebrow">Panel penjahit</p>
        <h1 class="display-page mt-2">Portofolio</h1>
        <p class="mt-2 max-w-2xl text-[13.5px] leading-relaxed text-muted">Unggah foto hasil jahitan untuk ditampilkan pada profil publik. Semua data adalah data demo.</p>
    </div>
</section>

<section class="container-page py-7">
    <div class="grid gap-5 lg:grid-cols-[1fr_360px]">
        <div class="space-y-4">
            <?php if (!$portfolios): ?>
                <div class="empty-state">
                    <span class="grid h-14 w-14 place-items-center rounded-full bg-maroon/5 text-maroon"><?= icon('image', 'h-6 w-6') ?></span>
                    <h2 class="mt-4 font-display text-[22px] font-semibold text-maroon">Belum ada portofolio</h2>
                    <p class="mt-2 max-w-md text-[13px] text-muted">Unggah foto hasil jahitan agar pelanggan dapat melihat kualitas kerja Anda.</p>
                </div>
            <?php else: ?>
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <?php foreach ($portfolios as $portfolio): ?>
                        <article class="card overflow-hidden">
                            <img src="<?= media_url($portfolio['image_path']) ?>" alt="<?= e($portfolio['title']) ?>" class="aspect-[4/3] w-full object-cover">
                            <div class="p-4">
                                <h2 class="font-display text-[17px] font-semibold text-maroon"><?= e($portfolio['title']) ?></h2>
                                <?php if (!empty($portfolio['description'])): ?>
                                    <p class="mt-1 text-[11.5px] leading-relaxed text-muted"><?= e($portfolio['description']) ?></p>
                                <?php endif; ?>
                                <form method="post" action="<?= url('/penjahit/portofolio/' . $portfolio['id'] . '/hapus') ?>" class="mt-3" data-confirm="Hapus foto portofolio ini?">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="inline-flex items-center gap-1.5 text-[11.5px] font-semibold text-danger hover:underline"><?= icon('trash', 'h-3.5 w-3.5') ?> Hapus</button>
                                </form>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start">
            <div class="card card-padded">
                <h2 class="font-display text-[22px] font-semibold text-maroon">Tambah portofolio</h2>
                <form method="post" action="<?= url('/penjahit/portofolio') ?>" enctype="multipart/form-data" class="mt-4 space-y-4">
                    <?= csrf_field() ?>
                    <div>
                        <label class="label" for="title">Judul <span class="text-danger">*</span></label>
                        <input id="title" name="title" type="text" class="input" required maxlength="150" placeholder="Kemeja linen biru">
                    </div>
                    <div>
                        <label class="label" for="description">Deskripsi</label>
                        <textarea id="description" name="description" rows="2" maxlength="500" class="textarea" placeholder="Bahan, model, dan detail pengerjaan."></textarea>
                    </div>
                    <div>
                        <label class="label" for="image">Foto hasil <span class="text-danger">*</span></label>
                        <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" class="input !py-2.5" data-preview="#portfolio-preview" required>
                        <div id="portfolio-preview"></div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block btn-sm">Unggah portofolio</button>
                </form>
            </div>
            <div class="notice !text-[11.5px]">
                <strong class="text-maroon">Privasi:</strong> jangan unggah foto yang menampilkan wajah pelanggan tanpa izin.
            </div>
        </aside>
    </div>
</section>
