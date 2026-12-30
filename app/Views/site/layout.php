<?php $menu = site_menu(); $here = '/' . trim(service('request')->getUri()->getRoutePath(), '/'); $logo = media_url(setting('logo')); $full = trim(setting('name') . ' ' . setting('name_rest')); ?>
<!doctype html>
<html lang="en" data-wall="<?= esc(setting('wall', 'firozi'), 'attr') ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title === '' ? $full : $title . ' | ' . setting('name')) ?></title>
    <meta name="description" content="<?= esc($description, 'attr') ?>">
    <meta property="og:title" content="<?= esc($title ?: $full, 'attr') ?>">
    <meta property="og:description" content="<?= esc($description, 'attr') ?>">
    <meta property="og:type" content="website">
    <?php if ($image ?? ''): ?><meta property="og:image" content="<?= esc($image, 'attr') ?>"><?php endif ?>
    <link rel="canonical" href="<?= esc(current_url(), 'attr') ?>">
    <link rel="icon" href="<?= $logo ? esc($logo, 'attr') : asset_url('icon.svg') ?>">
    <link rel="preload" href="<?= base_url('assets/fonts/yatra-one-latin-400-normal.woff2') ?>" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= asset_url('site.css') ?>">
    <script src="<?= asset_url('site.js') ?>" defer></script>
    <?= $head ?? '' ?>
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
<header class="top">
    <div class="wrap">
        <a class="brand" href="<?= base_url() ?>">
            <?php if ($logo): ?><img src="<?= esc($logo, 'attr') ?>" alt=""><?php else: ?><?= motif('wheel') ?><?php endif ?>
            <span><b><?= esc(setting('name')) ?></b><?= esc(setting('name_rest')) ?></span>
        </a>
        <button class="menu-btn" type="button" aria-expanded="false" aria-controls="menu">Menu</button>
        <nav id="menu" aria-label="Main">
            <?php foreach ($menu as $m): $url = $m['url'] ?? ''; $on = $url === $here || ($url !== '/' && $url !== '' && str_starts_with($here, $url . '/')); ?>
            <a href="<?= esc(link_to_url($url), 'attr') ?>"<?= $on ? ' aria-current="page"' : '' ?><?= $url === '/donate' ? ' class="give"' : '' ?>><?= esc($m['label'] ?? '') ?></a>
            <?php endforeach ?>
        </nav>
    </div>
</header>
<main id="main"><?= $content ?></main>
<footer class="foot">
    <div class="wrap">
        <div><p class="foot-name"><?= esc(setting('name')) ?></p><p><?= esc(setting('name_rest')) ?></p><p><?= esc(setting('footer_text')) ?></p></div>
        <address><?= nl2br(esc(setting('address'))) ?><br><a href="mailto:<?= esc(setting('email'), 'attr') ?>"><?= esc(setting('email')) ?></a><?php if ($p = setting('phone')): ?><br><?= esc($p) ?><?php endif ?></address>
        <nav aria-label="Footer">
            <?php foreach ($menu as $m): ?><a href="<?= esc(link_to_url($m['url'] ?? ''), 'attr') ?>"><?= esc($m['label'] ?? '') ?></a><?php endforeach ?>
            <?php foreach (['facebook' => 'Facebook', 'instagram' => 'Instagram', 'youtube' => 'YouTube', 'whatsapp' => 'WhatsApp'] as $k => $n): if ($u = setting($k)): ?><a href="<?= esc(link_to_url($u), 'attr') ?>" rel="noopener"><?= $n ?></a><?php endif; endforeach ?>
        </nav>
    </div>
</footer>
</body>
</html>
