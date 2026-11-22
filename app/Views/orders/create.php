<?php
$fabricLabels = ['pelanggan' => 'Bahan dari pelanggan', 'penjahit' => 'Bahan dari penjahit'];
$workLabels = ['jahit_saja' => 'Jahit saja', 'pola_potong_jahit' => 'Pola, potong, dan jahit'];
$depositPercent = max(1, min(100, setting_int('dp_percent', 30)));
$threshold = setting_int('permak_full_payment_threshold', 100000);
$estimateDeposit = \App\Services\OrderPolicy::depositAmount((int) $service['price_min'], (string) $service['category']);
?>
<section class="border-b border-line bg-surface">
    <div class="container-page py-6 lg:py-8">
        <nav class="flex flex-wrap items-center gap-1.5 text-[11.5px] text-muted" aria-label="Breadcrumb">
            <a href="<?= url('/cari') ?>" class="hover:text-maroon">Cari penjahit</a>
            <span>/</span>
            <a href="<?= url('/penjahit/' . $tailor['id']) ?>" class="hover:text-maroon"><?= e($tailor['business_name']) ?></a>
            <span>/</span>
            <span class="text-maroon">Buat pesanan</span>
        </nav>
        <div class="mt-4 flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="eyebrow">Pesanan baru</p>
                <h1 class="display-page mt-2"><?= e($service['name']) ?></h1>
                <p class="mt-2 max-w-2xl text-[13.5px] leading-relaxed text-muted">
                    Isi kebutuhan jahitan dengan jelas. Penjahit akan meninjau permintaan, lalu mengajukan harga final untuk Anda setujui.
                </p>
            </div>
            <a href="<?= url('/penjahit/' . $tailor['id']) ?>" class="btn btn-sm btn-outline"><?= icon('arrow-left', 'h-4 w-4') ?> Kembali ke profil</a>
        </div>
    </div>
</section>

<section class="container-page py-7">
    <div class="grid gap-5 lg:grid-cols-[1fr_360px]">
        <form method="post" action="<?= url('/pesan/layanan/' . $service['id']) ?>" enctype="multipart/form-data" class="space-y-5">
            <?= csrf_field() ?>

            <div class="card card-padded">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 class="font-display text-[22px] font-semibold text-maroon">Kebutuhan jahitan</h2>
                        <p class="mt-1 text-[12px] text-muted">Rincian yang lengkap membantu penjahit memberi harga yang tepat.</p>
                    </div>
                    <span class="badge badge-maroon"><?= e(\App\Support\Status::serviceCategory($service['category'])) ?></span>
                </div>

                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <span class="label">Sumber bahan <span class="text-danger">*</span></span>
                        <div class="grid gap-2 sm:grid-cols-2">
                            <?php foreach ($fabrics as $scheme): ?>
                                <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-line bg-surface px-4 py-3 transition hover:border-maroon/35 has-[:checked]:border-maroon has-[:checked]:bg-cream/60">
                                    <input type="radio" name="fabric_source" value="<?= e($scheme) ?>" class="mt-0.5 accent-maroon" required <?= old('fabric_source', $fabrics[0] ?? 'pelanggan') === $scheme ? 'checked' : '' ?>>
                                    <span>
                                        <span class="block text-[13px] font-semibold text-maroon"><?= e($fabricLabels[$scheme] ?? $scheme) ?></span>
                                        <span class="mt-0.5 block text-[11.5px] leading-relaxed text-muted">
                                            <?= $scheme === 'penjahit' ? 'Penjahit menyediakan bahan. Harga final akan mencakup bahan.' : 'Anda menyiapkan bahan sendiri dan menyerahkannya ke penjahit.' ?>
                                        </span>
                                    </span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                        <p class="hint">Sumber bahan wajib dipilih agar penjahit tahu siapa yang menyiapkan kain.</p>
                    </div>

                    <div class="sm:col-span-2">
                        <span class="label">Lingkup pekerjaan <span class="text-danger">*</span></span>
                        <div class="grid gap-2 sm:grid-cols-2">
                            <?php foreach ($works as $scheme): ?>
                                <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-line bg-surface px-4 py-3 transition hover:border-maroon/35 has-[:checked]:border-maroon has-[:checked]:bg-cream/60">
                                    <input type="radio" name="work_scope" value="<?= e($scheme) ?>" class="mt-0.5 accent-maroon" required <?= old('work_scope', $works[0] ?? 'pola_potong_jahit') === $scheme ? 'checked' : '' ?>>
                                    <span>
                                        <span class="block text-[13px] font-semibold text-maroon"><?= e($workLabels[$scheme] ?? $scheme) ?></span>
                                        <span class="mt-0.5 block text-[11.5px] leading-relaxed text-muted">
                                            <?= $scheme === 'jahit_saja' ? 'Pola dan potongan sudah disiapkan pelanggan. Penjahit hanya menjahit.' : 'Penjahit membuat pola, memotong bahan, lalu menjahit.' ?>
                                        </span>
                                    </span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="sm:col-span-2">
                        <label class="label" for="notes">Jelaskan kebutuhan jahitan <span class="text-danger">*</span></label>
                        <textarea id="notes" name="notes" rows="5" minlength="10" maxlength="2000" class="textarea" required placeholder="Contoh: kemeja lengan panjang untuk kerja, kerah biasa, sedikit longgar di pinggang. Mohon konfirmasi model sebelum dipotong."><?= e(old('notes')) ?></textarea>
                        <p class="hint">Minimal 10 karakter. Sebutkan model, preferensi ukuran, dan hal yang harus dihindari.</p>
                    </div>

                    <div>
                        <label class="label" for="measurement_id">Ukuran badan tersimpan</label>
                        <select id="measurement_id" name="measurement_id" class="select">
                            <option value="">Belum memilih — penjahit akan mengukur ulang</option>
                            <?php foreach ($measurements as $measurement): ?>
                                <option value="<?= (int) $measurement['id'] ?>" <?= (string) old('measurement_id') === (string) $measurement['id'] ? 'selected' : '' ?>>
                                    <?= e($measurement['label']) ?> · diperbarui <?= e(format_date($measurement['updated_at'])) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <p class="hint">Salinan ukuran disimpan pada pesanan ini. <a href="<?= url('/ukuran') ?>" class="link">Kelola ukuran</a></p>
                    </div>

                    <div>
                        <label class="label" for="reference_image">Foto referensi model <span class="font-normal text-muted">(opsional)</span></label>
                        <input id="reference_image" name="reference_image" type="file" accept="image/jpeg,image/png,image/webp" class="input !py-2.5" data-preview="#reference-preview">
                        <div id="reference-preview"></div>
                        <p class="hint">JPG, PNG, atau WebP. Gambar disimpan sebagai berkas demo lokal.</p>
                    </div>

                    <div class="sm:col-span-2">
                        <label class="label" for="fabric_photo">Foto bahan <span class="font-normal text-muted">(opsional)</span></label>
                        <input id="fabric_photo" name="fabric_photo" type="file" accept="image/jpeg,image/png,image/webp" class="input !py-2.5" data-preview="#fabric-preview">
                        <div id="fabric-preview"></div>
                        <p class="hint">Membantu penjahit menilai tekstur dan warna bahan sebelum menerima pesanan.</p>
                    </div>
                </div>
            </div>

            <div class="notice">
                <strong class="text-maroon">Harga belum final.</strong> Rentang harga layanan adalah perkiraan. Penjahit wajib mengajukan harga final, dan Anda dapat menyetujuinya sebelum melakukan pembayaran awal.
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3">
                <p class="text-[11px] text-muted">Dengan mengirim, Anda memahami bahwa ini adalah pesanan demo Rilis 1.</p>
                <button type="submit" class="btn btn-primary btn-lg">Kirim pesanan <?= icon('arrow-right', 'h-4 w-4') ?></button>
            </div>
        </form>

        <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start">
            <div class="card overflow-hidden">
                <div class="h-1.5 bg-maroon"></div>
                <div class="p-5">
                    <div class="flex items-center gap-3">
                        <span class="avatar"><?= e(initials($tailor['business_name'])) ?></span>
                        <div class="min-w-0">
                            <a href="<?= url('/penjahit/' . $tailor['id']) ?>" class="block truncate font-display text-[20px] font-semibold text-maroon hover:underline"><?= e($tailor['business_name']) ?></a>
                            <p class="mt-0.5 flex items-center gap-1 text-[11.5px] text-muted"><?= icon('location', 'h-3.5 w-3.5') ?> <?= e($tailor['city']) ?></p>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center gap-2 text-[12px]">
                        <span class="flex text-gold-deep"><?= stars((float) ($tailor['rating'] ?? 0), 'h-4 w-4') ?></span>
                        <span class="font-semibold text-maroon"><?= number_format((float) ($tailor['rating'] ?? 0), 1, ',', '.') ?></span>
                        <span class="text-muted">(<?= (int) ($tailor['review_count'] ?? 0) ?> ulasan demo)</span>
                    </div>
                    <div class="mt-4 space-y-2 border-t border-line pt-4 text-[12.5px]">
                        <div class="flex items-center justify-between gap-3"><span class="text-muted">Layanan</span><span class="max-w-[170px] text-right font-semibold text-maroon"><?= e($service['name']) ?></span></div>
                        <div class="flex items-center justify-between gap-3"><span class="text-muted">Rentang harga</span><span class="font-semibold text-maroon"><?= format_rupiah_range((int) $service['price_min'], (int) $service['price_max']) ?></span></div>
                        <div class="flex items-center justify-between gap-3"><span class="text-muted">Estimasi</span><span class="font-semibold text-maroon"><?= (int) $service['estimated_days'] ?> hari kerja</span></div>
                    </div>
                </div>
            </div>

            <div class="card card-padded">
                <h2 class="font-sans text-[13.5px] font-semibold text-maroon">Perkiraan pembayaran</h2>
                <p class="mt-1 text-[11.5px] leading-relaxed text-muted">Contoh bila harga final disetujui pada batas bawah rentang layanan.</p>
                <dl class="mt-4 space-y-2 text-[12.5px]">
                    <div class="flex items-center justify-between gap-3"><dt class="text-muted">Harga layanan (contoh)</dt><dd class="font-semibold text-maroon"><?= format_rupiah((int) $service['price_min']) ?></dd></div>
                    <div class="flex items-center justify-between gap-3"><dt class="text-muted">Pembayaran awal</dt><dd class="font-semibold text-maroon"><?= format_rupiah($estimateDeposit) ?></dd></div>
                    <div class="flex items-center justify-between gap-3"><dt class="text-muted">Sisa setelah DP</dt><dd class="font-semibold text-maroon"><?= format_rupiah(max(0, (int) $service['price_min'] - $estimateDeposit)) ?></dd></div>
                </dl>
                <p class="mt-3 text-[10.5px] leading-relaxed text-muted">
                    DP <?= $depositPercent ?>% dari harga final, dibulatkan ke ribuan. Permak sampai <?= format_rupiah($threshold) ?> dibayar penuh. Jumlah pasti muncul setelah harga final disetujui.
                </p>
            </div>

            <div class="notice !text-[11.5px]">
                <strong class="text-maroon">Dana ditahan.</strong> Pembayaran pelanggan ditahan platform sampai pesanan selesai atau sengketa diputuskan. Penjahit tidak menerima dana di muka.
            </div>

            <div class="card card-padded">
                <h2 class="font-sans text-[13.5px] font-semibold text-maroon">Yang terjadi setelah dikirim</h2>
                <ol class="mt-3 space-y-3">
                    <?php foreach ([
                        ['1', 'Penjahit meninjau kebutuhan', 'Penjahit dapat bertanya melalui diskusi pesanan.'],
                        ['2', 'Harga final diajukan', 'Anda melihat nominal, estimasi hari, dan catatan penjahit.'],
                        ['3', 'Anda setujui dan bayar DP', 'Pengerjaan dimulai setelah pembayaran awal berhasil.'],
                    ] as [$number, $title, $description]): ?>
                        <li class="flex gap-3">
                            <span class="grid h-6 w-6 flex-none place-items-center rounded-full bg-maroon text-[11px] font-bold text-cream"><?= $number ?></span>
                            <span>
                                <span class="block text-[12.5px] font-semibold text-maroon"><?= e($title) ?></span>
                                <span class="mt-0.5 block text-[11px] leading-relaxed text-muted"><?= e($description) ?></span>
                            </span>
                        </li>
                    <?php endforeach; ?>
                </ol>
            </div>
        </aside>
    </div>
</section>
