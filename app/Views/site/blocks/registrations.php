<section class="sec sec-plain">
    <div class="wrap split">
        <div>
            <h2<?= $ed('heading') ?>><?= esc($heading) ?></h2>
            <?php if ($text !== '' || $editing): ?><p<?= $ed('text') ?>><?= nl2br(esc($text)) ?></p><?php endif ?>
        </div>
        <dl class="facts">
            <?php foreach (json_decode(setting('registrations', '[]'), true) ?: [] as $r): ?>
            <div><dt><?= esc($r['label'] ?? '') ?></dt><dd><?= esc(($r['number'] ?? '') !== '' ? $r['number'] : 'Number available on request') ?></dd></div>
            <?php endforeach ?>
        </dl>
    </div>
</section>
