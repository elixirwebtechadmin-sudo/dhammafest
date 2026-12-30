<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex"><title>Sign in</title><link rel="icon" href="<?= asset_url('icon.svg') ?>"><link rel="stylesheet" href="<?= asset_url('admin.css') ?>"></head>
<body class="plain"><main class="box">
    <h1>Sign in</h1><p><?= esc(setting('name')) ?> website</p>
    <?php if ($n = session()->getFlashdata('notice')): ?><p class="alert good" role="status"><?= esc($n) ?></p><?php endif ?>
    <?php if ($error): ?><p class="alert bad" role="alert"><?= esc($error) ?></p><?php endif ?>
    <form method="post"><?= csrf_field() ?><label>Email<input type="email" name="email" required value="<?= esc($email, 'attr') ?>" autocomplete="username" autofocus></label><label>Password<input type="password" name="password" required autocomplete="current-password"></label><button class="primary">Sign in</button></form>
    <p><a href="<?= base_url() ?>">Go to the website</a></p>
</main></body></html>
