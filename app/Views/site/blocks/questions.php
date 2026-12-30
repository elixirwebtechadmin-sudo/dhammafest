<section class="sec sec-<?= esc($colour, 'attr') ?>">
    <div class="wrap split">
        <h2<?= $ed('heading') ?>><?= esc($heading) ?></h2>
        <div class="questions">
            <?php foreach ($items as $i => $item): ?>
            <details<?= $editing ? ' open' : '' ?>><summary><span<?= $ed("items.{$i}.question") ?>><?= esc($item['question'] ?? '') ?></span></summary><p<?= $ed("items.{$i}.answer") ?>><?= nl2br(esc($item['answer'] ?? '')) ?></p></details>
            <?php endforeach ?>
        </div>
    </div>
</section>
