<?php
$pageTitle = 'About';
$pageDesc  = 'About Subhabrata Khara — MTech CSE, Assistant Professor, Freelance Web Developer and IEEE Author.';
include __DIR__ . '/includes/header.php';
?>

<section class="page-head">
  <div class="wrap">
    <div class="eyebrow">01 · About</div>
    <h1>Educator,<br>developer &amp;<br>researcher.</h1>
    <p>A Computer Science postgraduate building production-ready web systems, teaching the next generation, and publishing applied security research.</p>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="grid-2">
      <div>
        <p class="about-p">I'm a Computer Science postgraduate from <strong>Haldia Institute of Technology</strong> (MTech, CSE — CGPA 9.34) with a strong background in web development, cloud platforms, databases, and applied research.</p>
        <p class="about-p muted">Since 2023 I've worked as a <strong>freelance technology consultant</strong>, delivering 10+ production-ready websites and portals for international conferences, colleges, and businesses worldwide — handling everything from requirement gathering to live deployment.</p>
        <p class="about-p muted">In April 2025 I joined <strong>IFSE as an Assistant Professor</strong>, supporting lab-based technical training and helping students build strong computing foundations.</p>
        <p class="about-p muted">My research focuses on IoT security and healthcare data privacy — resulting in an <strong>IEEE-published paper</strong> on securing healthcare data using IoMT.</p>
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

    <!-- EDUCATION + SKILLS -->
    <div class="grid-2" style="margin-top:80px;">
      <div>
        <div class="mini-label">Education</div>
        <div style="display:flex;flex-direction:column;gap:14px;">
          <div class="edu-card">
            <div><div class="t">M.Tech — Computer Science Engineering</div><div class="s">Haldia Institute of Technology, Haldia</div></div>
            <div style="text-align:right;flex-shrink:0;"><div class="yr">2023–25</div><div class="gpa">9.34</div></div>
          </div>
          <div class="edu-card">
            <div><div class="t">B.Tech — Computer Science (CSBS)</div><div class="s">Sister Nivedita University, Kolkata</div></div>
            <div style="text-align:right;flex-shrink:0;"><div class="yr">2019–23</div><div class="gpa">8.79</div></div>
          </div>
        </div>
      </div>
      <div>
        <div class="mini-label">Technical Skills</div>
        <div class="skill-group">
          <div class="gt">Languages</div>
          <div class="chips"><span class="chip">Java</span><span class="chip">HTML</span><span class="chip">CSS</span></div>
        </div>
        <div class="skill-group">
          <div class="gt">Tools &amp; Platforms</div>
          <div class="chips"><span class="chip">Google Cloud</span><span class="chip">WordPress</span><span class="chip">AutoCAD</span><span class="chip">MATLAB</span></div>
        </div>
        <div class="skill-group">
          <div class="gt">Database &amp; Deployment</div>
          <div class="chips"><span class="chip">MySQL</span><span class="chip">Cloud Hosting</span><span class="chip">Domain / SSL</span><span class="chip">Production Support</span></div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
