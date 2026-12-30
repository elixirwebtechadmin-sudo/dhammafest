<?= $this->extend('admin/layout') ?><?= $this->section('main') ?>
<h1>Your account</h1><p><?= esc($user['name']) ?>, <?= esc($user['email']) ?></p>
<h2>Change your password</h2>
<form method="post" class="card"><?= csrf_field() ?>
    <label>Current password<input type="password" name="old" required autocomplete="current-password"></label><label>New password<input type="password" name="new" required minlength="10" maxlength="72" autocomplete="new-password"><small>At least 10 characters.</small></label><label>New password again<input type="password" name="again" required autocomplete="new-password"></label>
    <button class="primary">Change password</button></form>
<?= $this->endSection() ?>
