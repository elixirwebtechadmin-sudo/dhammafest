<?= $this->extend('admin/layout') ?><?= $this->section('main') ?>
<h1><?= esc($title) ?></h1>
<form method="post" action="<?= site_url($url) ?>" class="card" data-form><?= csrf_field() ?><div data-fields></div><input type="hidden" name="data"><div class="savebar"><button class="primary">Save</button></div></form>
<script type="application/json" id="form-config"><?= json_encode($form, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?></script>
<?= $this->endSection() ?>
