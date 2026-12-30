<section class="sec sec-<?= esc($colour, 'attr') ?>">
    <div class="wrap split">
        <?php if ($heading !== '' || $editing): ?><h2<?= $ed('heading') ?>><?= esc($heading) ?></h2><?php endif ?>
        <div class="prose"><?= rich($body) ?><?= buttons($buttons, $editing ? $ed : null) ?></div>
    </div>
</section>
