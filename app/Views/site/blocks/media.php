<?php $photo = media_url($image); ?>
<section class="sec sec-<?= esc($colour, 'attr') ?>">
    <div class="wrap beside beside-<?= esc($side, 'attr') ?>">
        <div class="prose">
            <h2<?= $ed('heading') ?>><?= esc($heading) ?></h2>
            <?= rich($body) ?>
            <?= buttons($buttons, $editing ? $ed : null) ?>
        </div>
        <?php if ($photo): ?><img src="<?= esc($photo, 'attr') ?>" alt="" loading="lazy">
        <?php else: ?><div class="mural"><?= motif($motif) ?></div><?php endif ?>
    </div>
</section>
