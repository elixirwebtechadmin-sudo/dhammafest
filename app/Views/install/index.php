<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex"><title>Set up the website</title><link rel="stylesheet" href="<?= asset_url('admin.css') ?>"></head>
<body class="plain">
<main class="box">
    <h1>Set up the website</h1>
    <p>This takes one step. It creates the database tables, adds the trust’s content and makes your admin account.</p>
    <?php if ($error): ?><p class="alert bad" role="alert"><?= esc($error) ?></p><?php endif ?>
    <?php if (in_array(false, $checks, true)): ?><ul class="checks"><?php foreach ($checks as $label => $ok): ?><li class="<?= $ok ? 'ok' : 'no' ?>"><b><?= $ok ? 'Ready' : 'Missing' ?></b> <?= esc($label) ?></li><?php endforeach ?></ul><?php endif ?>
    <form method="post"><?= csrf_field() ?>
        <h2>Your admin account</h2>
        <label>Your name<input name="name" required maxlength="100" value="<?= esc($old['name'] ?? '', 'attr') ?>" autocomplete="name"></label>
        <label>Email<input name="email" type="email" required maxlength="150" value="<?= esc($old['email'] ?? '', 'attr') ?>" autocomplete="username"></label>
        <label>Password<input name="password" type="password" required minlength="10" maxlength="72" autocomplete="new-password"><small>At least 10 characters.</small></label>
        <label>Password again<input name="password2" type="password" required autocomplete="new-password"></label>
        <h2>Website address</h2>
        <label>Address visitors will type<input name="address" type="url" required value="<?= esc($old['address'] ?? base_url(), 'attr') ?>"><small>Start it with https:// if the site has an SSL certificate.</small></label>
        <h2>Database</h2>
        <label class="check"><input type="radio" name="driver" value="MySQLi" <?= ($old['driver'] ?? '') === 'MySQLi' ? 'checked' : '' ?>> <span>MySQL <small>For normal web hosting. Create an empty database in your hosting panel first.</small></span></label>
        <label class="check"><input type="radio" name="driver" value="SQLite3" <?= ($old['driver'] ?? '') === 'SQLite3' ? 'checked' : '' ?>> <span>SQLite <small>For trying the site on your own computer. Needs no details.</small></span></label>
        <fieldset data-when="driver=MySQLi">
            <label>Database name<input name="database" value="<?= esc($old['database'] ?? '', 'attr') ?>" autocomplete="off"></label>
            <label>Database user<input name="username" value="<?= esc($old['username'] ?? '', 'attr') ?>" autocomplete="off"></label>
            <label>Database password<input name="db_password" type="password" autocomplete="off"></label>
            <label>Server<input name="hostname" value="<?= esc($old['hostname'] ?? 'localhost', 'attr') ?>"><small>Almost always localhost.</small></label>
        </fieldset>
        <button class="primary">Set up the website</button>
    </form>
</main>
<script src="<?= asset_url('admin.js') ?>" defer></script>
</body>
</html>
