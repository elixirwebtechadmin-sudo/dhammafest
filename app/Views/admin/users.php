<?= $this->extend('admin/layout') ?><?= $this->section('main') ?>
<h1>People who can sign in</h1>
<table class="list"><thead><tr><th>Name</th><th>Can do</th><th>Last signed in</th><th><span class="sr">Actions</span></th></tr></thead><tbody><?php foreach ($users as $u): ?><tr><td><b><?= esc($u['name']) ?></b><small><?= esc($u['email']) ?></small></td><td><?= $u['role'] === 'admin' ? 'Everything' : 'Pages, content and messages' ?></td><td><?= nice_date($u['last_login']) ?: 'Never' ?></td><td class="acts"><?php if ($u['id'] != App\Models\UserModel::$current['id']): ?><form method="post" action="<?= site_url("admin/users/{$u['id']}/delete") ?>" data-confirm="Remove <?= esc($u['name'], 'attr') ?>? They will be signed out at once."><?= csrf_field() ?><button class="danger">Remove</button></form><?php else: ?>You<?php endif ?></td></tr><?php endforeach ?></tbody></table>
<h2>Add a person</h2>
<form method="post" action="<?= site_url('admin/users/save') ?>" class="card"><?= csrf_field() ?>
    <label>Name<input name="name" required maxlength="100" autocomplete="off"></label><label>Email<input type="email" name="email" required maxlength="150" autocomplete="off"></label>
    <label>First password<input type="password" name="password" required minlength="10" maxlength="72" autocomplete="new-password"><small>At least 10 characters. Ask them to change it after signing in.</small></label>
    <label>Can do<select name="role"><option value="editor">Pages, content and messages</option><option value="admin">Everything, including settings and people</option></select></label>
    <button class="primary">Add person</button></form>
<?= $this->endSection() ?>
