<?php $photo = media_url($image); ?>
<section class="sec sec-plain<?= $wide ? ' sec-wide' : '' ?>">
    <figure class="<?= $wide ? '' : 'wrap' ?>">
        <?php if ($photo): ?><img src="<?= esc($photo, 'attr') ?>" alt="<?= esc($caption, 'attr') ?>" loading="lazy">
        <?php elseif ($editing): ?><p class="hint">Choose a photo in the panel on the left.</p><?php endif ?>
        <?php if ($caption !== '' || $editing): ?><figcaption<?= $ed('caption') ?>><?= esc($caption) ?></figcaption><?php endif ?>
    </figure>
</section>
