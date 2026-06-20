<?php
$pageTitle = 'Work';
$pageDesc  = 'Web projects by Subhabrata Khara — conference portals, college websites, client systems and published research.';
include __DIR__ . '/includes/header.php';

$types = ['All', 'Conference', 'Education', 'Web Portal', 'Research'];
?>

<section class="page-head">
  <div class="wrap">
    <div class="eyebrow">03 · Selected work</div>
    <h1>Conference portals,<br>college sites &amp;<br>client systems.</h1>
    <p>A selection of live websites, portals and published research delivered end-to-end for real-world clients.</p>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="filters">
      <?php foreach ($types as $t): ?>
        <button type="button" class="filter-btn<?= $t === 'All' ? ' active' : '' ?>" data-filter="<?= e($t) ?>">
          <?= $t === 'All' ? 'All · ' . count($PROJECTS) : e($t) ?>
        </button>
      <?php endforeach; ?>
    </div>

    <div class="grid-projects">
      <?php foreach ($PROJECTS as $p): ?>
        <article class="proj" data-proj-type="<?= e($p['type']) ?>">
          <div class="top">
            <span class="type"><?= e($p['type']) ?></span>
            <span class="yr"><?= e($p['year']) ?></span>
          </div>
          <h3><?= e($p['title']) ?></h3>
          <p><?= e($p['desc']) ?></p>
          <div class="tags">
            <?php foreach ($p['tags'] as $tag): ?>
              <span class="chip-sm"><?= e($tag) ?></span>
            <?php endforeach; ?>
          </div>
          <div class="foot">
            <?php if (!empty($p['status'])): ?>
              <span class="status"><span class="d"></span><?= e($p['status']) ?></span>
            <?php endif; ?>
            <?php if (!empty($p['private'])): ?>
              <span class="priv">Private system</span>
            <?php endif; ?>
            <?php if (!empty($p['link'])): ?>
              <a class="link" href="<?= e($p['link']) ?>" target="_blank" rel="noopener"><?= e($p['linkLabel']) ?> ↗</a>
            <?php endif; ?>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <p style="font-family:var(--mono);font-size:12px;color:var(--muted);text-align:center;margin-top:40px;">More projects being added · live demos available on <a href="contact.php" style="color:var(--accent);text-decoration:none;">request →</a></p>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
