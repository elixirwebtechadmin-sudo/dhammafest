<?php $photo = media_url($entry['image'] ?? ''); $group = config('ContentTypes')->groups[$entry['group'] ?? ''] ?? ''; ?>
<section class="page-title"><div class="wrap"><div><h1><?= esc($entry['title']) ?></h1><p class="lead"><?= esc($entry['summary'] ?? '') ?></p></div><?= motif($entry['motif'] ?? '') ?></div></section>
<section class="sec sec-plain"><div class="wrap article">
    <div class="prose"><?php if ($photo): ?><img src="<?= esc($photo, 'attr') ?>" alt=""><?php endif ?><?= rich($entry['body'] ?? '') ?></div>
    <?php if ($years): ?><aside><h2>In numbers</h2><?php foreach ($years as $year => $rows): ?><h3><?= esc($year) ?></h3><?= view('site/ledger', ['rows' => $rows], ['saveData' => false, 'debug' => false]) ?><?php endforeach ?></aside><?php endif ?>
</div></section>
<?php if ($others): ?><section class="sec sec-tint programmes"><div class="wrap"><div class="prog-group"><h2>Also in <?= esc(lcfirst($group)) ?></h2><ul>
    <?php foreach ($others as $p): ?><li><a href="<?= esc(site_url('programmes/' . $p['slug']), 'attr') ?>"><span class="mural mural-s"><?= motif($p['motif'] ?? '') ?></span><span><strong><?= esc($p['title']) ?></strong><?= esc($p['summary'] ?? '') ?></span></a></li><?php endforeach ?>
</ul></div></div></section><?php endif ?>
