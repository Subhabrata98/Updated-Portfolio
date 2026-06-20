<?php
$pageTitle = 'Home';
$pageDesc  = 'Subhabrata Khara — MTech CSE, Freelance Web Developer, IEEE Author, Assistant Professor based in Nagpur, Maharashtra.';
include __DIR__ . '/includes/header.php';
?>

<header class="hero">
  <div class="ghost" aria-hidden="true">SK</div>
  <div class="inner">
    <div class="status-row">
      <span class="dot"></span>
      <span>Open to opportunities &nbsp;·&nbsp; <?= e($SITE['location']) ?></span>
    </div>
    <h1>Subhabrata<br>Khara<b>.</b></h1>
    <p class="role-line"><?= e($SITE['role']) ?></p>
    <p class="hero-desc">A computer-science postgraduate and educator who builds production-ready web systems — 10+ websites delivered, an IEEE publication, and a 9.34 MTech CGPA.</p>
    <div class="hero-actions">
      <a href="projects.php" class="btn btn--accent">Explore work →</a>
      <a href="<?= e($SITE['cv']) ?>" download class="btn btn--ghost-light">Download résumé</a>
      <a href="contact.php" class="btn btn--ghost-light">Hire me</a>
    </div>
    <div class="hero-social">
      <a href="mailto:<?= e($SITE['email']) ?>">Email</a>
      <a href="<?= e($SITE['linkedin']) ?>" target="_blank" rel="noopener">LinkedIn</a>
      <a href="<?= e($SITE['github']) ?>" target="_blank" rel="noopener">GitHub</a>
      <a href="tel:<?= e($SITE['phone_raw']) ?>"><?= e($SITE['phone']) ?></a>
    </div>
  </div>
</header>

<!-- STATS -->
<section>
  <div class="stats">
    <div class="cell"><div class="big"><span data-count="10">0</span><b>+</b></div><div class="cap">Websites delivered</div></div>
    <div class="cell"><div class="big"><span data-count="2">0</span><b>+</b></div><div class="cap">Years experience</div></div>
    <div class="cell"><div class="big"><span data-count="1">0</span></div><div class="cap">IEEE publication</div></div>
    <div class="cell"><div class="big"><span data-count="9.34" data-dec="2">0</span></div><div class="cap">MTech CGPA</div></div>
  </div>
</section>

<!-- ABOUT TEASER -->
<section class="section">
  <div class="wrap">
    <div class="sec-head"><span class="num">01</span><span class="lbl">About</span><span class="rule"></span></div>
    <div class="grid-2">
      <div>
        <h2 class="h2" style="margin-bottom:34px;">Educator, developer<br>&amp; researcher.</h2>
        <p class="about-p">I'm a Computer Science postgraduate from <strong>Haldia Institute of Technology</strong> (MTech, CSE — CGPA 9.34) with a strong background in web development, cloud platforms, databases, and applied research.</p>
        <p class="about-p muted">Since 2023 I've worked as a <strong>freelance technology consultant</strong>, delivering 10+ production-ready websites and portals for international conferences, colleges, and businesses worldwide.</p>
        <p class="about-p muted">In April 2025 I joined <strong>IFSE as an Assistant Professor</strong>, and my research focuses on IoT security and healthcare data privacy — resulting in an <strong>IEEE-published paper</strong> on securing healthcare data using IoMT.</p>
        <a href="about.php" class="btn btn--ghost" style="margin-top:14px;">More about me →</a>
      </div>
      <div class="card id-card">
        <div class="id-head">
          <div class="badge">SK<b>.</b></div>
          <div>
            <div style="font-size:17px;font-weight:600;letter-spacing:-.3px;"><?= e($SITE['name']) ?></div>
            <div style="font-family:var(--mono);font-size:11px;color:var(--muted);margin-top:3px;letter-spacing:.5px;">MTech CSE · Asst. Professor</div>
          </div>
        </div>
        <div class="id-row"><span class="k">Location</span><span class="v"><?= e($SITE['location']) ?></span></div>
        <div class="id-row"><span class="k">Email</span><span class="v"><a href="mailto:<?= e($SITE['email']) ?>"><?= e($SITE['email']) ?></a></span></div>
        <div class="id-row"><span class="k">Phone</span><span class="v"><a href="tel:<?= e($SITE['phone_raw']) ?>"><?= e($SITE['phone']) ?></a></span></div>
        <div class="id-row"><span class="k">LinkedIn</span><span class="v"><a href="<?= e($SITE['linkedin']) ?>" target="_blank" rel="noopener">subhabrata-khara</a></span></div>
        <div class="id-row"><span class="k">GitHub</span><span class="v"><a href="<?= e($SITE['github']) ?>" target="_blank" rel="noopener">Subhabrata98</a></span></div>
        <div class="id-row"><span class="k">Status</span><span class="v" style="display:flex;align-items:center;gap:7px;justify-content:flex-end;"><span style="width:6px;height:6px;border-radius:50%;background:var(--accent);"></span>Open to opportunities</span></div>
      </div>
    </div>
  </div>
</section>

<!-- CAPABILITIES -->
<section class="section section--paper2">
  <div class="wrap">
    <div class="sec-head"><span class="num">02</span><span class="lbl">What I do</span><span class="rule"></span></div>
    <div class="grid-cards">
      <article class="cap-card">
        <span class="idx">/ 01</span>
        <h3>Web Development</h3>
        <p>Full-cycle website delivery — from design to cloud deployment. Specialising in WordPress, CMS architecture, and database-driven portals for institutions and global clients.</p>
        <div class="chips"><span class="chip-sm">WordPress</span><span class="chip-sm">PHP</span><span class="chip-sm">MySQL</span><span class="chip-sm">HTML / CSS</span></div>
      </article>
      <article class="cap-card">
        <span class="idx">/ 02</span>
        <h3>Cloud &amp; Deployment</h3>
        <p>Production-grade cloud hosting on Google Cloud Platform. Domain config, SSL, backups, and live site maintenance for international conference and college portals.</p>
        <div class="chips"><span class="chip-sm">Google Cloud</span><span class="chip-sm">Domain Config</span><span class="chip-sm">SSL</span><span class="chip-sm">DevOps</span></div>
      </article>
      <article class="cap-card">
        <span class="idx">/ 03</span>
        <h3>Research &amp; Teaching</h3>
        <p>IEEE-published researcher in IoMT security. Currently teaching as Assistant Professor at IFSE — bridging theory and practical system-level understanding for students.</p>
        <div class="chips"><span class="chip-sm">IoMT Security</span><span class="chip-sm">IEEE</span><span class="chip-sm">Teaching</span><span class="chip-sm">MATLAB</span></div>
      </article>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
