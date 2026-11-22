<?php
$stages = \App\Support\Status::orderStages();
$latest = $order['latest_stage'] ?? null;
$index = array_search($latest, $stages, true);
$index = $index === false ? -1 : (int) $index;
$finished = ($order['status'] ?? '') === 'selesai';
?>
<div class="w-full">
    <div class="stepper" aria-hidden="true">
        <?php foreach ($stages as $i => $stage): ?>
            <?php
            $class = $finished || $i < $index ? 'stepper-segment-done' : ($i === $index ? 'stepper-segment-current' : '');
            ?>
            <span class="stepper-segment <?= $class ?>"></span>
        <?php endforeach; ?>
    </div>
    <div class="mt-2 grid grid-cols-5 gap-1 text-center">
        <?php foreach ($stages as $i => $stage): ?>
            <span class="text-[9.5px] font-medium leading-tight <?= $finished || $i <= $index ? 'text-maroon' : 'text-muted/60' ?>"><?= e(\App\Support\Status::label('progress', $stage)) ?></span>
        <?php endforeach; ?>
    </div>
</div>
