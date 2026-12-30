<section class="sec sec-plain">
    <div class="wrap">
        <?php if ($heading !== '' || $editing): ?><h2<?= $ed('heading') ?>><?= esc($heading) ?></h2><?php endif ?>
        <?php if (! $items && $editing): ?><p class="hint">Add photos in the panel on the left.</p><?php endif ?>
        <?= view('site/photo_grid', ['photos' => $items], ['saveData' => false, 'debug' => false]) ?>
    </div>
</section>
