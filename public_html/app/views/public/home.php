<?php
/** @var array $services @var array $gallery @var array $testimonials */
$trust = [
    ['clipboard', 'trust1'], ['euro', 'trust2'], ['shield', 'trust3'], ['clock', 'trust4'],
];
$steps = ['step1', 'step2', 'step3', 'step4'];
$heroImg = (int) setting('hero_image');
?>
<?php
$heroOk = $heroImg && media_row($heroImg);
$pics = array_values(array_filter($services, fn($s) => $s['media_id'] && media_row((int) $s['media_id'])));
?>
<section class="hero<?= $heroOk ? ' has-photo' : '' ?>">
  <?php if ($heroOk): ?><div class="hero-bg"><?= media_img($heroImg, null, '', '100vw', false, true) ?></div><?php endif; ?>
  <div class="wrap hero-in">
    <div class="hero-copy">
      <?php if (setting('hero_badge') !== ''): ?><p class="hero-badge"><span><?= e(setting('hero_badge')) ?></span></p><?php endif; ?>
      <h1 class="hero-title"><?= e(setting('hero_title')) ?></h1>
      <p class="hero-text"><?= e(setting('hero_text')) ?></p>
      <div class="hero-actions">
        <?= btn(setting('hero_cta_primary'), '/kontakt#formular', 'primary', 'arrow') ?>
        <?= btn(setting('hero_cta_secondary'), '/leistungen', 'ghost') ?>
      </div>
    </div>
  </div>
</section>

<section class="trust" aria-label="Unsere Vorteile">
  <div class="wrap">
    <ul class="trust-grid">
      <?php foreach ($trust as [$ic, $k]): ?>
        <li>
          <?= icon($ic, 'trust-ic', 34) ?>
          <div><strong><?= e(setting($k . '_title')) ?></strong><span><?= e(setting($k . '_text')) ?></span></div>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<?php foreach ([['bau', 'bau', 'bauleistungen'], ['', 'services', 'leistungen']] as [$grp, $key, $anchor]):
    $list = array_filter($services, fn($s) => $s['grp'] === $grp);
    if (!$list) continue; ?>
<section class="section services" id="<?= $anchor ?>">
  <div class="wrap">
    <header class="section-head">
      <h2><?= e(setting($key . '_title')) ?></h2>
      <p><?= e(setting($key . '_text')) ?></p>
    </header>
    <div class="cards<?= $grp ? ' cards-main' : '' ?>">
      <?php foreach ($list as $s): $has = $s['media_id'] && media_row((int) $s['media_id']); ?>
        <a class="card" href="/leistungen/<?= e($s['slug']) ?>">
          <span class="card-media"><?= $has ? media_img((int) $s['media_id'], null, '', '(min-width: 1000px) 33vw, (min-width: 640px) 50vw, 100vw') : icon($s['icon'], 'card-art', 84) ?></span>
          <span class="card-icon"><?= icon($s['icon'], '', 30) ?></span>
          <span class="card-body">
            <h3><?= e($s['title']) ?></h3>
            <p><?= e($s['short']) ?></p>
            <span class="card-more">Mehr erfahren <?= icon('arrow', '', 18) ?></span>
          </span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endforeach; ?>

<?php if (count($pics) >= 4): /* diagonal photo marquee (after GreficLib "diagonal-marquee", plain CSS) */ ?>
<div class="marquee" aria-hidden="true">
  <div class="marquee-tilt">
    <?php foreach ([$pics, array_reverse($pics)] as $row => $set): ?>
      <div class="marquee-row<?= $row ? ' rev' : '' ?>">
        <?php for ($k = 0; $k < 2; $k++) foreach ($set as $s) echo '<span>' . media_img((int) $s['media_id'], '', '', '320px') . '</span>'; ?>
      </div>
    <?php endforeach; ?>
  </div>
</div>
<?php endif; ?>

<section class="section process" id="ablauf">
  <div class="wrap">
    <header class="section-head section-head-light">
      <h2><?= e(setting('process_title')) ?></h2>
    </header>
    <ol class="steps">
      <?php foreach ($steps as $i => $k): ?>
        <li class="step">
          <span class="step-no" aria-hidden="true"><?= $i + 1 ?></span>
          <h3><?= e(setting($k . '_title')) ?></h3>
          <p><?= e(setting($k . '_text')) ?></p>
        </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<section class="section why">
  <div class="wrap why-grid">
    <div>
      <h2><?= e(setting('why_title')) ?></h2>
      <p class="lead"><?= e(setting('why_text')) ?></p>
      <ul class="checks">
        <?php foreach (lines(setting('why_list')) as $line): ?>
          <li><?= icon('check', 'check-ic', 22) ?><span><?= e($line) ?></span></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <aside class="why-card">
      <h3><?= e(setting('about_title')) ?></h3>
      <?= paragraphs(setting('about_text')) ?>
      <?php if (setting('owner_name') !== ''): ?><p class="owner"><strong><?= e(setting('owner_name')) ?></strong><span>Geschäftsführung</span></p><?php endif; ?>
    </aside>
  </div>
</section>

<?php if ($gallery): ?>
<section class="section gallery-preview">
  <div class="wrap">
    <header class="section-head">
      <h2><?= e(setting('gallery_home_title')) ?></h2>
    </header>
    <ul class="gal-grid gal-grid-sm">
      <?php foreach ($gallery as $g): ?>
        <li><a href="/galerie" aria-label="<?= e($g['title'] ?: 'Zur Galerie') ?>"><?= media_img((int) $g['media_id'], $g['title'] !== '' ? $g['title'] : null, '', '(min-width: 900px) 30vw, 50vw') ?></a></li>
      <?php endforeach; ?>
    </ul>
    <p class="section-more"><?= btn('Zur Galerie', '/galerie', 'ghost-dark', 'arrow') ?></p>
  </div>
</section>
<?php endif; ?>

<?php if ($testimonials): ?>
<section class="section testimonials">
  <div class="wrap">
    <header class="section-head"><h2><?= e(setting('testimonials_title')) ?></h2></header>
    <div class="quote-grid">
      <?php foreach ($testimonials as $t): ?>
        <figure class="quote">
          <blockquote><p><?= nl2br(e($t['text'])) ?></p></blockquote>
          <figcaption><strong><?= e($t['name']) ?></strong><?= $t['place'] !== '' ? ' · ' . e($t['place']) : '' ?></figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if (lines(setting('area_list'))): ?>
<section class="section area">
  <div class="wrap area-grid">
    <div>
      <h2><?= e(setting('area_title')) ?></h2>
      <p class="lead"><?= e(setting('area_text')) ?></p>
      <p><?= btn('Zur Karte & Anfahrt', '/kontakt#karte', 'ghost-dark', 'map') ?></p>
    </div>
    <ul class="chips" aria-label="Einsatzorte">
      <?php foreach (lines(setting('area_list')) as $place): ?><li><?= icon('pin', '', 18) ?><?= e($place) ?></li><?php endforeach; ?>
      <li class="chip-more">und Umgebung</li>
    </ul>
  </div>
</section>

<?php endif; ?>

<section class="cta-band">
  <div class="wrap cta-in">
    <div>
      <h2><?= e(setting('cta_title')) ?></h2>
      <p><?= e(setting('cta_text')) ?></p>
    </div>
    <div class="cta-actions">
      <?= btn('Anfrage senden', '/kontakt#formular', 'light', 'mail') ?>
      <?php if (has_phone()) echo btn('Jetzt anrufen', tel_url(), 'ghost', 'phone'); ?>
    </div>
  </div>
</section>
