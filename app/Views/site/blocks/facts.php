<section class="sec sec-<?= esc($colour, 'attr') ?>">
    <div class="wrap split">
        <h2<?= $ed('heading') ?>><?= esc($heading) ?></h2>
        <dl class="facts">
            <?php foreach ($items as $i => $item): ?>
            <div><dt<?= $ed("items.{$i}.label") ?>><?= esc($item['label'] ?? '') ?></dt><dd<?= $ed("items.{$i}.text") ?>><?= nl2br(esc($item['text'] ?? '')) ?></dd></div>
            <?php endforeach ?>
        </dl>
    </div>
</section>
