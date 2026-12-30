<section class="sec sec-plain">
    <div class="wrap split">
        <div>
            <h2<?= $ed('heading') ?>><?= esc($heading) ?></h2>
            <?php if ($text !== '' || $editing): ?><p<?= $ed('text') ?>><?= nl2br(esc($text)) ?></p><?php endif ?>
        </div>
        <ul class="trustees">
            <?php foreach ($entries->published('trustee') as $t): $photo = media_url($t['image'] ?? ''); ?>
            <li>
                <?php if ($photo): ?><img src="<?= esc($photo, 'attr') ?>" alt="" loading="lazy"><?php endif ?>
                <div><h3><?= esc($t['title']) ?></h3><p class="role"><?= esc($t['role'] ?? '') ?></p><?php if ($t['bio'] ?? ''): ?><p><?= nl2br(esc($t['bio'])) ?></p><?php endif ?></div>
            </li>
            <?php endforeach ?>
        </ul>
    </div>
</section>
