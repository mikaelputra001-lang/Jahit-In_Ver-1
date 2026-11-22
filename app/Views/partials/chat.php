<?php
$isCustomer = (int) ($meId ?? 0) === (int) ($order['customer_id'] ?? 0);
$action = $isCustomer ? '/pesanan/' . $order['id'] . '/pesan' : '/penjahit/pesanan/' . $order['id'] . '/pesan';
$messages = $order['messages'] ?? [];
$otherName = $isCustomer ? $order['business_name'] : $order['customer_name'];
?>
<section id="diskusi" class="card overflow-hidden">
    <div class="flex items-center justify-between gap-3 border-b border-line px-5 py-4">
        <div>
            <h2 class="font-display text-[18px] font-semibold text-maroon">Diskusi pesanan</h2>
            <p class="text-[11.5px] text-muted">Gunakan ruang ini untuk detail ukuran, bahan, dan penjadwalan.</p>
        </div>
        <span class="hidden items-center gap-1.5 text-[11px] text-muted sm:flex"><?= icon('lock', 'h-3.5 w-3.5') ?> Hanya peserta pesanan</span>
    </div>
    <div class="p-4 sm:p-5">
        <div class="mb-4 rounded-lg border border-gold/30 bg-gold/10 px-3 py-2 text-[11.5px] leading-relaxed text-maroon">
            Jangan membagikan alamat lengkap, kode kedatangan, atau dokumen pribadi melalui chat sebelum diperlukan. Lokasi pasti hanya dibuka setelah pesanan diterima.
        </div>
        <div
            class="flex max-h-[380px] flex-col gap-3 overflow-y-auto rounded-xl bg-cream/60 p-3"
            data-chat
            data-last-id="<?= (int) ($messages ? end($messages)['id'] : 0) ?>"
            data-me="<?= (int) ($meId ?? 0) ?>"
            data-poll-url="<?= url(($isCustomer ? '/pesanan/' : '/penjahit/pesanan/') . $order['id'] . '/pesan-poll') ?>"
        >
            <div data-chat-thread class="flex flex-col gap-3">
                <?php if (!$messages): ?>
                    <p class="py-6 text-center text-[12.5px] text-muted" data-chat-empty>Belum ada pesan. Mulai dengan menyapa dan konfirmasi kebutuhan jahitan.</p>
                <?php else: ?>
                    <p class="hidden py-6 text-center text-[12.5px] text-muted" data-chat-empty>Belum ada pesan.</p>
                <?php endif; ?>
                <?php foreach ($messages as $message): ?>
                    <?php $mine = (int) $message['sender_id'] === (int) ($meId ?? 0); ?>
                    <div class="flex <?= $mine ? 'justify-end' : 'justify-start' ?>" data-message-id="<?= (int) $message['id'] ?>">
                        <div class="max-w-[85%] px-4 py-2.5 text-[13px] <?= $mine ? 'rounded-2xl rounded-br-md bg-maroon text-white' : 'rounded-2xl rounded-bl-md border border-line bg-surface text-ink' ?>">
                            <p class="mb-1 text-[10px] font-semibold <?= $mine ? 'text-cream/65' : 'text-muted' ?>"><?= $mine ? 'Anda' : e($otherName) ?></p>
                            <p class="whitespace-pre-line leading-relaxed"><?= e($message['body']) ?></p>
                            <p class="mt-1 text-[10px] <?= $mine ? 'text-right text-cream/55' : 'text-muted' ?>"><?= e(date('H:i', strtotime((string) $message['created_at']))) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <form action="<?= url($action) ?>" method="post" class="mt-1 flex items-end gap-2">
                <?= csrf_field() ?>
                <label class="sr-only" for="chat-body">Tulis pesan</label>
                <textarea id="chat-body" name="body" rows="1" maxlength="1000" class="textarea !min-h-[44px] flex-1 resize-none !py-2.5" placeholder="Tulis pesan untuk <?= e($otherName) ?>…" required></textarea>
                <button type="submit" class="btn btn-secondary btn-sm !h-[44px] !w-[44px] !p-0" aria-label="Kirim pesan"><?= icon('send', 'h-4 w-4') ?></button>
            </form>
        </div>
    </div>
</section>
