<?php $albums = $entries->published('album', $limit); if ($albums || $editing || $limit === 0): ?>
<section class="sec sec-plain">
    <div class="wrap">
        <?php if ($heading !== '' || $editing): ?><h2<?= $ed('heading') ?>><?= esc($heading) ?></h2><?php endif ?>
        <?php if (! $albums): ?><p class="hint">No albums have been added yet.</p><?php endif ?>
        <ul class="news">
            <?php foreach ($albums as $a): $photo = media_url($a['photos'][0]['image'] ?? ''); ?>
            <li><a href="<?= esc(site_url('gallery/' . $a['slug']), 'attr') ?>">
                <?php if ($photo): ?><img src="<?= esc($photo, 'attr') ?>" alt="" loading="lazy"><?php endif ?>
                <strong><?= esc($a['title']) ?></strong><span><?= esc($a['summary'] ?? '') ?></span>
            </a></li>
            <?php endforeach ?>
        </ul>
    </div>
</section>
<?php endif ?>
