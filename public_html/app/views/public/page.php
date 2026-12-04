<?php /** @var array $page */ ?>
<section class="page-head">
  <div class="wrap">
    <nav class="crumbs" aria-label="Brotkrumen"><a href="/">Start</a><span aria-hidden="true">/</span><span aria-current="page"><?= e($page['title']) ?></span></nav>
    <h1><?= e($page['title']) ?></h1>
    <?php if ($page['intro'] !== ''): ?><p class="lead"><?= e($page['intro']) ?></p><?php endif; ?>
  </div>
</section>
<section class="section">
  <div class="wrap prose">
    <?php if ($page['media_id'] && media_row((int) $page['media_id'])): ?>
      <div class="detail-media"><?= media_img((int) $page['media_id'], null, '', '(min-width: 900px) 70vw, 100vw') ?></div>
    <?php endif; ?>
    <?= paragraphs($page['body']) ?>
  </div>
</section>
