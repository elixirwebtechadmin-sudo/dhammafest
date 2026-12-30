<?php $photo = media_url($image); $programmes = $frieze ? $entries->published('programme') : []; ?>
<section class="hero<?= $photo ? ' has-photo' : '' ?><?= $programmes ? ' has-frieze' : '' ?>">
    <div class="wrap hero-in">
        <div class="hero-words">
            <h1<?= $ed('title') ?>><?= nl2br(esc($title)) ?></h1>
            <?php if ($tagline !== '' || $editing): ?><p class="tagline" lang="hi"<?= $ed('tagline') ?>><?= esc($tagline) ?></p><?php endif ?>
            <?php if ($text !== '' || $editing): ?><p class="lead"<?= $ed('text') ?>><?= nl2br(esc($text)) ?></p><?php endif ?>
            <?= buttons($buttons, $editing ? $ed : null) ?>
        </div>
        <?php if ($photo): ?><img class="hero-photo" src="<?= esc($photo, 'attr') ?>" alt=""><?php endif ?>
    </div>
    <?php if ($programmes): ?>
    <nav class="frieze" aria-label="Programmes" tabindex="0">
        <ul>
            <?php foreach ($programmes as $p): ?>
            <li><a href="<?= esc(site_url('programmes/' . $p['slug']), 'attr') ?>"><?= motif($p['motif'] ?? '') ?><span><?= esc($p['title']) ?></span></a></li>
            <?php endforeach ?>
        </ul>
    </nav>
    <?php endif ?>
</section>
