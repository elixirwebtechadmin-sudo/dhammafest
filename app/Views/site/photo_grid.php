<div class="photos">
    <?php foreach ($photos as $p): if (! $src = media_url($p['image'] ?? '')) { continue; } ?>
    <a href="<?= esc($src, 'attr') ?>" data-photo><img src="<?= esc($src, 'attr') ?>" alt="<?= esc($p['caption'] ?? '', 'attr') ?>" loading="lazy"><?php if ($p['caption'] ?? ''): ?><span><?= esc($p['caption']) ?></span><?php endif ?></a>
    <?php endforeach ?>
</div>
