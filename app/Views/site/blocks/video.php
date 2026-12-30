<?php preg_match('#(?:youtu\.be/|youtube(?:-nocookie)?\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/))([\w-]{11})#', $url, $m); ?>
<section class="sec sec-plain">
    <div class="wrap">
        <?php if ($heading !== '' || $editing): ?><h2<?= $ed('heading') ?>><?= esc($heading) ?></h2><?php endif ?>
        <?php if ($m): ?><div class="video"><iframe src="https://www.youtube-nocookie.com/embed/<?= esc($m[1], 'attr') ?>" title="<?= esc($heading ?: 'Video', 'attr') ?>" loading="lazy" allowfullscreen referrerpolicy="strict-origin-when-cross-origin"></iframe></div>
        <?php elseif ($editing): ?><p class="hint">Paste a YouTube link in the panel on the left.</p><?php endif ?>
    </div>
</section>
