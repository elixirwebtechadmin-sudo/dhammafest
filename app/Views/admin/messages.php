<?= $this->extend('admin/layout') ?><?= $this->section('main') ?>
<div class="bar"><h1>Messages</h1><?php if ($messages): ?><a class="btn" href="<?= site_url('admin/messages/export') ?>">Download all for Excel (CSV)</a><?php endif ?></div>
<nav class="tabs" aria-label="Kind of message"><?php foreach (['' => 'All'] + App\Controllers\Admin\Messages::KINDS as $k => $n): ?><a href="<?= site_url('admin/messages') . ($k ? '?kind=' . $k : '') ?>"<?= $kind === $k ? ' aria-current="page"' : '' ?>><?= $n ?></a><?php endforeach ?></nav>
<?php if (! $messages): ?><p class="empty">No messages yet. Anything sent through the site’s forms will appear here.</p><?php else: ?>
<table class="list"><tbody><?php foreach ($messages as $m): ?><tr class="<?= $m['is_read'] ? '' : 'new' ?>"><td><a class="strong" href="<?= site_url('admin/messages/' . $m['id']) ?>"><?= esc($m['name']) ?></a><small><?= esc(mb_strimwidth($m['message'] ?? '', 0, 110, '…')) ?></small></td><td><?= esc(App\Controllers\Admin\Messages::KINDS[$m['kind']] ?? '') ?></td><td><?= nice_date($m['created_at']) ?></td><td><?= $m['is_read'] ? '' : '<b class="badge">New</b>' ?></td></tr><?php endforeach ?></tbody></table>
<?= $pager->links() ?><?php endif ?>
<?= $this->endSection() ?>
