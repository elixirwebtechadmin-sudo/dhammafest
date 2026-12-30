<section class="sec sec-<?= esc($colour, 'attr') ?> action">
    <div class="wrap">
        <div>
            <h2<?= $ed('heading') ?>><?= esc($heading) ?></h2>
            <?php if ($text !== '' || $editing): ?><p<?= $ed('text') ?>><?= nl2br(esc($text)) ?></p><?php endif ?>
        </div>
        <?= buttons($buttons, $editing ? $ed : null) ?>
    </div>
</section>
