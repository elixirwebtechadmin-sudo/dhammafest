<?php
$groups = config('ContentTypes')->groups;
$byGroup = [];
foreach ($entries->published('programme') as $p) {
    if ($group === '' || ($p['group'] ?? '') === $group) {
        $byGroup[$p['group'] ?? ''][] = $p;
    }
}
?>
<section class="sec sec-plain programmes">
    <div class="wrap">
        <?php if ($heading !== '' || $editing): ?><h2<?= $ed('heading') ?>><?= esc($heading) ?></h2><?php endif ?>
        <?php if ($text !== ''): ?><p class="lead"<?= $ed('text') ?>><?= nl2br(esc($text)) ?></p><?php endif ?>
        <?php foreach ($groups as $key => $name): if (empty($byGroup[$key])) { continue; } ?>
        <div class="prog-group">
            <h3><?= esc($name) ?></h3>
            <ul>
                <?php foreach ($byGroup[$key] as $p): ?>
                <li><a href="<?= esc(site_url('programmes/' . $p['slug']), 'attr') ?>">
                    <span class="mural mural-s"><?= motif($p['motif'] ?? '') ?></span>
                    <span><strong><?= esc($p['title']) ?></strong><?= esc($p['summary'] ?? '') ?></span>
                </a></li>
                <?php endforeach ?>
            </ul>
        </div>
        <?php endforeach ?>
    </div>
</section>
