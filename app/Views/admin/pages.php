<?= $this->extend('admin/layout') ?><?= $this->section('main') ?>
<h1>Pages</h1>
<form class="inline" method="post" action="<?= site_url('admin/pages/new') ?>"><?= csrf_field() ?><label>Name of the new page<input name="title" required maxlength="150"></label><button class="primary">Create page</button></form>
<table class="list"><thead><tr><th>Page</th><th>Address</th><th>Status</th><th><span class="sr">Actions</span></th></tr></thead><tbody>
<?php foreach ($pages as $p): $url = $p['slug'] === 'home' ? '/' : '/' . $p['slug']; ?>
<tr>
    <td><a class="strong" href="<?= site_url('admin/pages/' . $p['id']) ?>"><?= esc($p['title']) ?></a></td><td><?= esc($url) ?></td>
    <td><?= $p['live'] === null ? '<span class="tag">Not published</span>' : ($p['draft'] !== $p['live'] ? '<span class="tag warn">Unpublished changes</span>' : '<span class="tag ok">Published</span>') ?></td>
    <td class="acts">
        <a href="<?= site_url('admin/pages/' . $p['id']) ?>">Edit</a>
        <?php if ($p['live'] !== null): ?><a href="<?= esc(link_to_url($url), 'attr') ?>" target="_blank" rel="noopener">View</a><?php endif ?>
        <form method="post" action="<?= site_url("admin/pages/{$p['id']}/copy") ?>"><?= csrf_field() ?><button>Copy</button></form>
        <?php if ($p['live'] !== null && $p['slug'] !== 'home'): ?><form method="post" action="<?= site_url("admin/pages/{$p['id']}/unpublish") ?>" data-confirm="Hide “<?= esc($p['title'], 'attr') ?>” from visitors?"><?= csrf_field() ?><button>Unpublish</button></form><?php endif ?>
        <?php if (! in_array($p['slug'], $fixed, true)): ?><form method="post" action="<?= site_url("admin/pages/{$p['id']}/delete") ?>" data-confirm="Delete “<?= esc($p['title'], 'attr') ?>” for good? This cannot be undone."><?= csrf_field() ?><button class="danger">Delete</button></form><?php endif ?>
    </td>
</tr>
<?php endforeach ?></tbody></table>
<?= $this->endSection() ?>
