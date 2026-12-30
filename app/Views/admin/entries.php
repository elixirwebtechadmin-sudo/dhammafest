<?= $this->extend('admin/layout') ?><?= $this->section('main') ?>
<div class="bar"><h1><?= esc($title) ?></h1><a class="btn primary" href="<?= site_url("admin/content/{$type}/new") ?>">Add <?= esc(lcfirst($def['one'])) ?></a></div>
<?php if (! $entries): ?><p class="empty">Nothing here yet. Add the first <?= esc(lcfirst($def['one'])) ?>.</p><?php else: ?>
<?php if (! $def['dated']): ?><p class="muted">Drag a row, or use the arrows, to change the order on the site.</p><?php endif ?>
<table class="list"<?= $def['dated'] ? '' : ' data-order="' . site_url("admin/content/{$type}/order") . '"' ?>><tbody>
<?php foreach ($entries as $e): ?>
<tr data-id="<?= $e['id'] ?>">
    <?php if (! $def['dated']): ?><td class="grip"><span aria-hidden="true">⠿</span><button type="button" data-move="-1" aria-label="Move <?= esc($e['title'], 'attr') ?> up">↑</button><button type="button" data-move="1" aria-label="Move <?= esc($e['title'], 'attr') ?> down">↓</button></td><?php endif ?>
    <td><a class="strong" href="<?= site_url("admin/content/{$type}/{$e['id']}") ?>"><?= esc($e['title']) ?></a><?php if ($e['role'] ?? $e['summary'] ?? ''): ?><small><?= esc($e['role'] ?? $e['summary']) ?></small><?php endif ?></td>
    <?php if ($def['dated']): ?><td><?= nice_date($e['entry_date']) ?></td><?php endif ?>
    <td><?= $e['status'] === 'published' ? '<span class="tag ok">Published</span>' : '<span class="tag">Draft</span>' ?></td>
    <td class="acts"><a href="<?= site_url("admin/content/{$type}/{$e['id']}") ?>">Edit</a><form method="post" action="<?= site_url("admin/content/{$type}/{$e['id']}/delete") ?>" data-confirm="Delete “<?= esc($e['title'], 'attr') ?>” for good? This cannot be undone."><?= csrf_field() ?><button class="danger">Delete</button></form></td>
</tr>
<?php endforeach ?></tbody></table><?php endif ?>
<?= $this->endSection() ?>
