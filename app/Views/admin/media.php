<?= $this->extend('admin/layout') ?><?= $this->section('main') ?>
<h1>Photos and files</h1>
<div class="drop" data-drop><p><b>Drop photos or PDFs here</b></p><label class="btn primary">Choose files<input class="sr" type="file" multiple accept="image/jpeg,image/png,image/webp,image/gif,application/pdf"></label><p class="muted">Large photos are made smaller automatically, and location data is removed.</p><p data-status role="status"></p></div>
<ul class="media">
<?php foreach ($files as $f): ?><li>
    <a href="<?= esc(media_url($f['path']), 'attr') ?>" target="_blank" rel="noopener"><?php if (str_starts_with($f['mime'], 'image/')): ?><img src="<?= esc(media_url($f['path']), 'attr') ?>" alt="" loading="lazy"><?php else: ?><span class="pdf">PDF</span><?php endif ?><span><?= esc($f['name']) ?></span></a>
    <form method="post" action="<?= site_url("admin/media/{$f['id']}/delete") ?>" data-confirm="Delete “<?= esc($f['name'], 'attr') ?>” for good? This cannot be undone."><?= csrf_field() ?><button class="danger">Delete</button></form>
</li><?php endforeach ?></ul>
<script type="application/json" id="form-config"><?= json_encode($form, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?></script>
<?= $this->endSection() ?>
