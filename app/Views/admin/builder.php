<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex">
    <meta name="csrf" content="<?= csrf_hash() ?>">
    <title>Editing <?= esc($page['title']) ?></title>
    <link rel="icon" href="<?= asset_url('icon.svg') ?>">
    <link rel="stylesheet" href="<?= asset_url('admin.css') ?>">
    <script src="<?= asset_url('admin.js') ?>" defer></script><script src="<?= asset_url('builder.js') ?>" defer></script>
</head>
<body class="builder">
<header class="b-top">
    <a href="<?= site_url('admin/pages') ?>">Pages</a>
    <h1 id="b-title"><?= esc($page['title']) ?></h1>
    <span id="b-status" role="status"></span>
    <div class="b-tools">
        <button type="button" id="undo" title="Undo (Ctrl+Z)">Undo</button><button type="button" id="redo" title="Redo (Ctrl+Y)">Redo</button>
        <span class="seg" role="group" aria-label="Preview size"><button type="button" data-width="" aria-pressed="true">Desktop</button><button type="button" data-width="820" aria-pressed="false">Tablet</button><button type="button" data-width="390" aria-pressed="false">Phone</button></span>
        <button type="button" id="page-settings">Page settings</button>
        <a id="view" class="btn" target="_blank" rel="noopener" href="#">View live</a>
        <button type="button" id="publish" class="primary">Publish</button>
    </div>
</header>
<div class="b-body">
    <aside class="b-panel">
        <div class="b-tabs" role="group" aria-label="Panel"><button type="button" data-tab="add" aria-pressed="false">Add section</button><button type="button" data-tab="order" aria-pressed="true">Sections on page</button></div>
        <div id="panel"></div>
    </aside>
    <div class="b-stage"><iframe id="frame" title="Page preview" src="<?= site_url("admin/pages/{$page['id']}/canvas") ?>"></iframe></div>
</div>
<form id="discard" method="post" action="<?= site_url("admin/pages/{$page['id']}/discard") ?>"><?= csrf_field() ?></form>
<script type="application/json" id="form-config"><?= json_encode($config, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?></script>
</body>
</html>
