<?php
$report = $entries->published('report', 1)[0] ?? null;
$rows   = $report['figures'] ?? [];
$rows   = $limit ? array_slice($rows, 0, $limit) : $rows;
?>
<section class="sec sec-tint">
    <div class="wrap split">
        <div>
            <h2<?= $ed('heading') ?>><?= esc($heading) ?></h2>
            <?php if ($text !== '' || $editing): ?><p<?= $ed('text') ?>><?= nl2br(esc($text)) ?></p><?php endif ?>
            <?= buttons($buttons, $editing ? $ed : null) ?>
        </div>
        <?php if ($rows): ?><?= view('site/ledger', ['rows' => $rows], ['saveData' => false, 'debug' => false]) ?>
        <?php elseif ($editing): ?><p class="hint">Add figures to an annual report and they will appear here.</p><?php endif ?>
    </div>
</section>
