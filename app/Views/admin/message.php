<?= $this->extend('admin/layout') ?><?= $this->section('main') ?>
<p><a href="<?= site_url('admin/messages') ?>">Back to messages</a></p>
<h1><?= esc($m['name']) ?></h1>
<div class="card">
    <dl class="detail">
        <div><dt>Kind</dt><dd><?= esc(App\Controllers\Admin\Messages::KINDS[$m['kind']] ?? '') ?></dd></div><div><dt>Received</dt><dd><?= nice_date($m['created_at']) ?>, <?= date('g:i a', strtotime($m['created_at'])) ?></dd></div>
        <?php if ($m['email']): ?><div><dt>Email</dt><dd><a href="mailto:<?= esc($m['email'], 'attr') ?>"><?= esc($m['email']) ?></a></dd></div><?php endif ?>
        <?php if ($m['phone']): ?><div><dt>Phone</dt><dd><a href="tel:<?= esc(preg_replace('/[^\d+]/', '', $m['phone']), 'attr') ?>"><?= esc($m['phone']) ?></a></dd></div><?php endif ?>
        <?php foreach (json_decode($m['details'] ?? '', true) ?: [] as $k => $v): ?><div><dt><?= esc($k) ?></dt><dd><?= esc($v) ?></dd></div><?php endforeach ?>
    </dl>
    <p><?= nl2br(esc($m['message'] ?? '')) ?></p>
</div>
<form method="post" action="<?= site_url("admin/messages/{$m['id']}/delete") ?>" data-confirm="Delete this message for good? This cannot be undone."><?= csrf_field() ?><button class="danger">Delete message</button></form>
<?= $this->endSection() ?>
