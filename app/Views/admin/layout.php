<?php $path = trim(service('request')->getUri()->getRoutePath(), '/'); $isAdmin = App\Models\UserModel::isAdmin();
$link = static function (string $to, string $label, string $badge = '') use ($path) { $on = $path === $to || ($to !== 'admin' && str_starts_with($path, $to . '/')); return '<a href="' . site_url($to) . '"' . ($on ? ' aria-current="page"' : '') . '>' . $label . $badge . '</a>'; }; ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex">
    <meta name="csrf" content="<?= csrf_hash() ?>">
    <title><?= esc($title) ?> | Admin</title>
    <link rel="icon" href="<?= asset_url('icon.svg') ?>">
    <link rel="stylesheet" href="<?= asset_url('admin.css') ?>">
    <script src="<?= asset_url('admin.js') ?>" defer></script>
</head>
<body>
<aside class="side">
    <p class="side-name"><?= esc(setting('name')) ?></p>
    <button class="side-btn" type="button" aria-expanded="false">Menu</button>
    <nav aria-label="Admin">
        <?= $link('admin', 'Overview') ?><?= $link('admin/messages', 'Messages', $unread ? ' <b class="badge">' . $unread . '</b>' : '') ?>
        <h2>Content</h2>
        <?= $link('admin/pages', 'Pages') ?><?php foreach (config('ContentTypes')->types as $k => $t): ?><?= $link('admin/content/' . $k, $t['many']) ?><?php endforeach ?><?= $link('admin/media', 'Photos and files') ?>
        <?php if ($isAdmin): ?><h2>Site</h2><?= $link('admin/menu', 'Menu') ?><?= $link('admin/settings', 'Settings') ?><?= $link('admin/users', 'People') ?><?php endif ?>
        <h2>You</h2>
        <?= $link('admin/account', 'Your account') ?>
        <a href="<?= base_url() ?>" target="_blank" rel="noopener">View the site</a>
        <form method="post" action="<?= site_url('admin/logout') ?>"><?= csrf_field() ?><button>Sign out</button></form>
    </nav>
</aside>
<main>
    <?php foreach (['notice' => 'good', 'error' => 'bad'] as $k => $c): if ($t = session()->getFlashdata($k)): ?><p class="alert <?= $c ?>" role="status"><?= esc($t) ?></p><?php endif; endforeach ?>
    <?= $this->renderSection('main') ?>
</main>
</body>
</html>
