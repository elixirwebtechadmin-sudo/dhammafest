<section class="page-title"><div class="wrap"><div><h1><?= esc($entry['title']) ?></h1><p class="lead"><?= esc($entry['summary'] ?? '') ?></p></div></div></section>
<section class="sec sec-plain"><div class="wrap"><?= view('site/photo_grid', ['photos' => $entry['photos'] ?? []], ['saveData' => false, 'debug' => false]) ?></div></section>
