<?php $photo = media_url($entry['image'] ?? ''); ?>
<section class="page-title"><div class="wrap"><div><h1><?= esc($entry['title']) ?></h1><p class="lead"><?= ($entry['kind'] ?? '') === 'event' ? 'Event on ' : '' ?><?= esc(nice_date($entry['entry_date'])) ?><?= ($entry['place'] ?? '') ? ', ' . esc($entry['place']) : '' ?></p></div></div></section>
<section class="sec sec-plain"><div class="wrap article"><div class="prose"><?php if ($photo): ?><img src="<?= esc($photo, 'attr') ?>" alt=""><?php endif ?><?= rich($entry['body'] ?? '') ?></div></div></section>
