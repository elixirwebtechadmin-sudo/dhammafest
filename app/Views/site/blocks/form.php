<?php
$old    = session()->getFlashdata('form_old') ?? [];
$errors = ($old['kind'] ?? '') === $kind ? (session()->getFlashdata('form_errors') ?? []) : [];
$old    = ($old['kind'] ?? '') === $kind ? $old : [];
$sent   = session()->getFlashdata('form_sent') === $kind;
$val    = static fn (string $k): string => esc($old[$k] ?? '', 'attr');
$field  = static function (string $name, string $label, string $attrs, string $value = '') use ($val, $errors, $kind) {
    $id  = "{$kind}-{$name}";
    $err = $errors[$name] ?? '';

    return "<div class=\"field\"><label for=\"{$id}\">{$label}</label><input id=\"{$id}\" name=\"{$name}\" value=\"" . $val($name) . "\" {$attrs}" . ($err ? " aria-invalid=\"true\" aria-describedby=\"{$id}-e\"" : '') . '>'
        . ($err ? "<p class=\"err\" id=\"{$id}-e\">" . esc($err) . '</p>' : '') . '</div>';
};
?>
<section class="sec sec-tint" id="form-<?= esc($kind, 'attr') ?>">
    <div class="wrap split">
        <div>
            <h2<?= $ed('heading') ?>><?= esc($heading) ?></h2>
            <?php if ($text !== '' || $editing): ?><p<?= $ed('text') ?>><?= nl2br(esc($text)) ?></p><?php endif ?>
        </div>
        <?php if ($sent): ?>
        <p class="sent" role="status">Your message has been sent. We will reply by email or phone.</p>
        <?php else: ?>
        <form method="post" action="<?= site_url('form') ?>" class="form">
            <?= $editing ? '' : csrf_field() ?>
            <input type="hidden" name="kind" value="<?= esc($kind, 'attr') ?>">
            <div class="website" aria-hidden="true"><label>Leave this empty <input name="website" tabindex="-1" autocomplete="off"></label></div>
            <?php if (isset($errors['form'])): ?><p class="err" role="alert"><?= esc($errors['form']) ?></p><?php endif ?>
            <?= $field('name', 'Your name', 'required maxlength="100" autocomplete="name"') ?>
            <?= $field('email', 'Email', 'type="email" maxlength="150" autocomplete="email"') ?>
            <?= $field('phone', 'Phone', 'type="tel" maxlength="20" autocomplete="tel"') ?>
            <?php if ($kind === 'volunteer'): ?>
            <?= $field('place', 'Village or town', 'maxlength="100"') ?>
            <?= $field('skills', 'How you would like to help', 'maxlength="200"') ?>
            <?php elseif ($kind === 'donation'): ?>
            <?= $field('amount', 'Amount you have in mind (₹)', 'inputmode="numeric" maxlength="12"') ?>
            <?= $field('purpose', 'Programme you want to support', 'maxlength="200"') ?>
            <?php endif ?>
            <div class="field wide"><label for="<?= $kind ?>-message">Message</label><textarea id="<?= $kind ?>-message" name="message" rows="5" maxlength="4000"<?= $kind === 'contact' ? ' required' : '' ?>><?= esc($old['message'] ?? '') ?></textarea><?php if (isset($errors['message'])): ?><p class="err"><?= esc($errors['message']) ?></p><?php endif ?></div>
            <p class="wide small">Give an email or a phone number so that we can reply.</p>
            <div class="wide"><button class="btn btn-solid" type="<?= $editing ? 'button' : 'submit' ?>">Send message</button></div>
        </form>
        <?php endif ?>
    </div>
</section>
