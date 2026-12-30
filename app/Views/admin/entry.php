<?= $this->extend('admin/layout') ?><?= $this->section('main') ?>
<p><a href="<?= site_url('admin/content/' . $type) ?>">Back to <?= esc(lcfirst($def['many'])) ?></a></p>
<div class="bar"><h1><?= esc($title) ?></h1><?php if ($view): ?><a href="<?= $view ?>" target="_blank" rel="noopener">View on the site</a><?php endif ?></div>
<form method="post" class="card" data-form><?= csrf_field() ?>
    <label><?= esc($def['titleLabel']) ?><input name="title" required maxlength="150" value="<?= esc($entry['title'], 'attr') ?>"></label>
    <?php if ($def['dated']): ?><label><?= esc($def['dateLabel']) ?><input type="date" name="entry_date" value="<?= esc($entry['entry_date'], 'attr') ?>"></label><?php endif ?>
    <div data-fields></div><input type="hidden" name="data">
    <?php if ($def['path']): ?><label>Web address<input name="slug" value="<?= esc($entry['slug'], 'attr') ?>" maxlength="100" pattern="[a-z0-9\-]*"><small>Small letters, numbers and hyphens. Leave empty to make it from the title.</small></label><?php endif ?>
    <label>Status<select name="status"><option value="published">Published</option><option value="draft" <?= $entry['status'] === 'draft' ? 'selected' : '' ?>>Draft, hidden from visitors</option></select></label>
    <div class="savebar"><button class="primary">Save</button></div>
</form>
<script type="application/json" id="form-config"><?= json_encode($form, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?></script>
<?= $this->endSection() ?>
