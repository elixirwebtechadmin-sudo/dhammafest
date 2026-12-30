<?php $mapQuery = setting('map_query'); ?>
<section class="sec sec-plain">
    <div class="wrap split">
        <h2<?= $ed('heading') ?>><?= esc($heading) ?></h2>
        <div>
            <dl class="facts">
                <div><dt>Head office</dt><dd><?= nl2br(esc(setting('address'))) ?></dd></div>
                <?php if ($e = setting('email')): ?><div><dt>Email</dt><dd><a href="mailto:<?= esc($e, 'attr') ?>"><?= esc($e) ?></a></dd></div><?php endif ?>
                <?php if ($p = setting('phone')): ?><div><dt>Phone</dt><dd><a href="tel:<?= esc(preg_replace('/[^\d+]/', '', $p), 'attr') ?>"><?= esc($p) ?></a></dd></div><?php endif ?>
                <?php if ($h = setting('hours')): ?><div><dt>Office hours</dt><dd><?= nl2br(esc($h)) ?></dd></div><?php endif ?>
            </dl>
            <?php if ($map && $mapQuery !== ''): ?><iframe class="map" title="Map" loading="lazy" referrerpolicy="no-referrer" src="https://www.google.com/maps?q=<?= esc(rawurlencode($mapQuery), 'attr') ?>&amp;output=embed"></iframe><?php endif ?>
        </div>
    </div>
</section>
