<section class="sec sec-<?= esc($colour, 'attr') ?> slogan">
    <div class="wrap">
        <blockquote>
            <p<?= $ed('text') ?>><?= nl2br(esc($text)) ?></p>
            <?php if ($source !== '' || $editing): ?><footer<?= $ed('source') ?>><?= esc($source) ?></footer><?php endif ?>
        </blockquote>
    </div>
</section>
