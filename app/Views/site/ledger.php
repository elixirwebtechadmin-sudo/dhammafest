<dl class="ledger">
    <?php foreach ($rows as $r): ?>
    <div><dt><?= esc($r['label'] ?? '') ?></dt><dd><?= esc($r['number'] ?? '') ?></dd></div>
    <?php endforeach ?>
</dl>
