<?php
$rows = array_filter(['Account name' => setting('bank_account_name'), 'Account number' => setting('bank_account_number'), 'Bank and branch' => setting('bank_name'), 'IFSC' => setting('bank_ifsc'), 'UPI ID' => setting('upi_id')]);
$qr   = media_url(setting('upi_qr'));
?>
<?php if ($rows || $qr || $editing): ?>
<section class="sec sec-tint">
    <div class="wrap split">
        <div>
            <h2<?= $ed('heading') ?>><?= esc($heading) ?></h2>
            <?php if ($text !== '' || $editing): ?><p<?= $ed('text') ?>><?= nl2br(esc($text)) ?></p><?php endif ?>
        </div>
        <div>
            <?php if (! $rows && ! $qr): ?><p class="hint">This section stays hidden from visitors until you add bank or UPI details in Settings.</p><?php endif ?>
            <dl class="facts"><?php foreach ($rows as $label => $value): ?><div><dt><?= esc($label) ?></dt><dd class="copyable"><?= esc($value) ?></dd></div><?php endforeach ?></dl>
            <?php if ($qr): ?><img class="qr" src="<?= esc($qr, 'attr') ?>" alt="UPI QR code"><?php endif ?>
        </div>
    </div>
</section>
<?php endif ?>
