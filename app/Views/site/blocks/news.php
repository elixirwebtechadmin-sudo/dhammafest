<?php $posts = $entries->published('post', $limit); if ($posts || $editing || $limit === 0): ?>
<section class="sec sec-plain">
    <div class="wrap">
        <?php if ($heading !== '' || $editing): ?><h2<?= $ed('heading') ?>><?= esc($heading) ?></h2><?php endif ?>
        <?php if (! $posts): ?><p class="hint">Nothing has been posted yet.</p><?php endif ?>
        <ul class="news">
            <?php foreach ($posts as $p): $photo = media_url($p['image'] ?? ''); ?>
            <li><a href="<?= esc(site_url('news/' . $p['slug']), 'attr') ?>">
                <?php if ($photo): ?><img src="<?= esc($photo, 'attr') ?>" alt="" loading="lazy"><?php endif ?>
                <span class="when"><?= ($p['kind'] ?? '') === 'event' ? 'Event on ' : '' ?><?= esc(nice_date($p['entry_date'])) ?><?= ($p['place'] ?? '') ? ', ' . esc($p['place']) : '' ?></span>
                <strong><?= esc($p['title']) ?></strong><span><?= esc($p['summary'] ?? '') ?></span>
            </a></li>
            <?php endforeach ?>
        </ul>
    </div>
</section>
<?php endif ?>
