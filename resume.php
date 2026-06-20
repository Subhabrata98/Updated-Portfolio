<?php
$pageTitle = 'Résumé';
$pageDesc  = 'Résumé of Subhabrata Khara — MTech CSE, Software Developer, IEEE Author.';
include __DIR__ . '/includes/header.php';
?>

<section class="page-head">
  <div class="wrap">
    <div class="eyebrow">06 · Résumé</div>
    <h1>The full story,<br>on one page.</h1>
    <p>M.Tech Computer Science graduate (9.34 CGPA) with 2+ years building and deploying web applications.</p>
  </div>
</section>

<section class="section section--paper2">
  <div class="wrap">
    <div class="grid-2" style="align-items:center;">
      <div>
        <h2 class="h2" style="margin-bottom:20px;">Download or preview my CV.</h2>
        <p class="lead" style="margin:0 0 34px;max-width:480px;">Proficient in Java, OOP, MySQL and Git-based version control — experienced in requirement analysis, debugging, testing, and cloud deployment across institutional and conference projects.</p>
        <div style="display:flex;flex-wrap:wrap;gap:13px;">
          <a href="<?= e($SITE['cv']) ?>" download class="btn btn--dark">↓ Download PDF</a>
          <a href="<?= e($SITE['cv']) ?>" target="_blank" rel="noopener" class="btn btn--ghost">Open in new tab ↗</a>
        </div>
      </div>
      <div class="glance">
        <div class="mini-label">At a glance</div>
        <div class="row"><span class="k">Current role</span><span class="v">Assistant Professor, IFSE</span></div>
        <div class="row"><span class="k">Freelance since</span><span class="v">2023 · 10+ projects</span></div>
        <div class="row"><span class="k">Highest qualification</span><span class="v">M.Tech CSE · 9.34 CGPA</span></div>
        <div class="row"><span class="k">Publication</span><span class="v">IEEE · ICCMC 2025</span></div>
        <div class="row"><span class="k">Core stack</span><span class="v">Java · PHP · MySQL · GCP</span></div>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
