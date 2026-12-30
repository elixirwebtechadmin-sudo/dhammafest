<section class="sec sec-tint">
    <div class="wrap split">
        <div>
            <h2<?= $ed('heading') ?>><?= esc($heading) ?></h2>
            <?php if ($text !== '' || $editing): ?><p<?= $ed('text') ?>><?= nl2br(esc($text)) ?></p><?php endif ?>
        </div>
        <ul class="report-list">
            <?php foreach ($entries->published('report') as $r): $file = media_url($r['file'] ?? ''); ?>
            <li>
                <h3><a href="<?= esc(site_url('reports/' . $r['slug']), 'attr') ?>">Annual report <?= esc($r['title']) ?></a></h3>
                <p><?= esc($r['summary'] ?? '') ?></p>
                <?php if ($file): ?><a class="more" href="<?= esc($file, 'attr') ?>" download>Download the <?= esc($r['title']) ?> report (PDF)</a><?php endif ?>
            </li>
            <?php endforeach ?>
        </ul>
    </div>
</section>
