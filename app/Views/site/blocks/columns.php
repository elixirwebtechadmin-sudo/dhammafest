<section class="sec sec-<?= esc($colour, 'attr') ?>">
    <div class="wrap">
        <?php if ($heading !== '' || $editing): ?><h2<?= $ed('heading') ?>><?= esc($heading) ?></h2><?php endif ?>
        <div class="cols cols-<?= max(2, min(4, count($items))) ?>">
            <?php foreach ($items as $i => $item): ?>
            <div>
                <?php if ($item['motif'] ?? ''): ?><div class="mural mural-s"><?= motif($item['motif']) ?></div><?php endif ?>
                <h3<?= $ed("items.{$i}.title") ?>><?= esc($item['title'] ?? '') ?></h3>
                <p<?= $ed("items.{$i}.text") ?>><?= nl2br(esc($item['text'] ?? '')) ?></p>
            </div>
            <?php endforeach ?>
        </div>
    </div>
</section>
