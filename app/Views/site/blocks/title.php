<section class="page-title">
    <div class="wrap">
        <div>
            <h1<?= $ed('title') ?>><?= esc($title) ?></h1>
            <?php if ($text !== '' || $editing): ?><p class="lead"<?= $ed('text') ?>><?= nl2br(esc($text)) ?></p><?php endif ?>
        </div>
        <?php if ($motif !== ''): ?><?= motif($motif) ?><?php endif ?>
    </div>
</section>
