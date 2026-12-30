<?= $this->extend('admin/layout') ?><?= $this->section('main') ?>
<h1>Overview</h1>
<div class="two">
    <section>
        <h2>To finish the site</h2>
        <?php if ($todo): ?><ul class="todo"><?php foreach ($todo as [$t, $u]): ?><li><a href="<?= site_url($u) ?>"><?= esc($t) ?></a></li><?php endforeach ?></ul>
        <?php else: ?><p>Everything is filled in.</p><?php endif ?>
        <?php if ($changed): ?><h2>Changes not published yet</h2><ul class="todo"><?php foreach ($changed as $p): ?><li><a href="<?= site_url('admin/pages/' . $p['id']) ?>"><?= esc($p['title']) ?></a></li><?php endforeach ?></ul><?php endif ?>
    </section>
    <section>
        <h2>Newest messages</h2>
        <?php if (! $messages): ?><p>Messages from the contact, volunteer and donation forms will appear here.</p><?php endif ?>
        <ul class="todo"><?php foreach ($messages as $m): ?><li><a href="<?= site_url('admin/messages/' . $m['id']) ?>"><?= $m['is_read'] ? '' : '<b class="badge">New</b> ' ?><?= esc($m['name']) ?></a> <small><?= esc(App\Controllers\Admin\Messages::KINDS[$m['kind']] ?? '') ?>, <?= nice_date($m['created_at']) ?></small></li><?php endforeach ?></ul>
    </section>
</div>
<?= $this->endSection() ?>
