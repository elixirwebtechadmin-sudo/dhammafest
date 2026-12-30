<?php
$reports = array_reverse($entries->published('report'));
$rows    = [];
foreach (array_reverse($reports) as $r) {
    foreach ($r['figures'] ?? [] as $f) {
        $rows[$f['label']][$r['id']] = $f['number'];
    }
}
$rows = array_filter($rows, static fn ($r) => count($r) > 1) + $rows;
?>
<section class="sec sec-plain">
    <div class="wrap">
        <h2<?= $ed('heading') ?>><?= esc($heading) ?></h2>
        <?php if ($text !== '' || $editing): ?><p class="lead"<?= $ed('text') ?>><?= nl2br(esc($text)) ?></p><?php endif ?>
        <div class="table-scroll" tabindex="0" role="region" aria-label="<?= esc($heading ?: 'Year by year', 'attr') ?>">
            <table class="compare">
                <thead><tr><th scope="col">What was counted</th><?php foreach ($reports as $r): ?><th scope="col"><?= esc($r['title']) ?></th><?php endforeach ?></tr></thead>
                <tbody>
                    <?php foreach ($rows as $label => $years): ?>
                    <tr><th scope="row"><?= esc($label) ?></th><?php foreach ($reports as $r): ?><td><?= isset($years[$r['id']]) ? esc($years[$r['id']]) : '<span class="none"><span aria-hidden="true">–</span><span class="sr">no figure</span></span>' ?></td><?php endforeach ?></tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
