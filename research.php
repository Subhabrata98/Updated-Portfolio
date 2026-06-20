<?php
$pageTitle = 'Research';
$pageDesc  = 'IEEE-published research by Subhabrata Khara on securing healthcare data using IoMT (ICCMC 2025).';
include __DIR__ . '/includes/header.php';
?>

<section class="page-head">
  <div class="wrap">
    <div class="eyebrow">04 · Research &amp; publications</div>
    <h1>Securing<br>healthcare data<br>with IoMT.</h1>
    <p>Peer-reviewed research at the intersection of cybersecurity, IoT and healthcare — published by IEEE.</p>
  </div>
</section>

<section class="section section--dark">
  <div class="wrap">
    <div class="paper-card">
      <div class="paper-top">
        <div style="display:flex;align-items:center;gap:14px;">
          <span class="tag-ieee">IEEE</span>
          <span style="font-family:var(--mono);font-size:11px;letter-spacing:.5px;color:rgba(243,241,234,0.7);">Peer reviewed · Published 2025</span>
        </div>
        <span style="font-family:var(--mono);font-size:13px;color:rgba(243,241,234,0.5);">ICCMC 2025</span>
      </div>
      <h2>Securing Healthcare Data using <b>IoMT</b></h2>
      <p style="font-family:var(--mono);font-size:13px;color:rgba(243,241,234,0.7);margin:0 0 26px;">Subhabrata Khara <span style="color:rgba(243,241,234,0.4);">et al.</span></p>
      <p style="font-size:15px;line-height:1.85;color:rgba(243,241,234,0.78);margin:0 0 30px;max-width:880px;">Safeguarding the security and confidentiality of medical data is vital in today's healthcare landscape. This study introduces a hybrid framework that combines encryption and steganography to protect sensitive medical information. Using the Fernet symmetric encryption algorithm, medical data is securely encrypted before being embedded into digital images via Least Significant Bit (LSB) and edge-based data hiding — keeping encrypted data imperceptible while preserving image quality for diagnostic purposes. The framework addresses data integrity, confidentiality, and resilience against attacks, making it highly suitable for electronic health records (EHRs) and telemedicine, achieving robust security with high embedding capacity and minimal distortion.</p>

      <div class="paper-meta">
        <div class="m"><div class="mk">Publisher</div><div class="mv">IEEE</div></div>
        <div class="m"><div class="mk">Conference</div><div class="mv">ICCMC 2025</div></div>
        <div class="m"><div class="mk">Domain</div><div class="mv">Cybersecurity · IoT · Healthcare</div></div>
        <div class="m"><div class="mk">Status</div><div class="mv" style="color:var(--accent);">● Published</div></div>
      </div>

      <div class="dark-chips" style="margin-bottom:30px;">
        <span class="dark-chip">IoMT</span><span class="dark-chip">Fernet Encryption</span><span class="dark-chip">LSB Steganography</span><span class="dark-chip">Data Privacy</span><span class="dark-chip">EHR</span>
      </div>
      <div style="display:flex;flex-wrap:wrap;gap:12px;align-items:center;">
        <a href="https://doi.org/10.1109/ICCMC65190.2025.11140712" target="_blank" rel="noopener" class="btn btn--accent">View paper →</a>
        <span style="font-family:var(--mono);font-size:12px;color:rgba(243,241,234,0.55);">DOI: 10.1109/ICCMC65190.2025.11140712</span>
      </div>
    </div>

    <!-- METHODOLOGY -->
    <div class="mini-label" style="margin:64px 0 24px;">Research methodology</div>
    <div class="method-grid">
      <div class="method"><div class="i">/ 01</div><div class="t">Problem Scope</div><p>Secured sensitive medical data in IoMT environments — EHRs, telemedicine streams, and connected devices vulnerable to interception.</p></div>
      <div class="method"><div class="i">/ 02</div><div class="t">Hybrid Framework</div><p>Combined Fernet symmetric encryption with steganography — encrypting data, then embedding it invisibly in images via LSB and edge-based hiding.</p></div>
      <div class="method"><div class="i">/ 03</div><div class="t">Key Results</div><p>Robust dual-layer security with high embedding capacity and minimal image distortion — medical images stay diagnostically usable.</p></div>
      <div class="method"><div class="i">/ 04</div><div class="t">IEEE Publication</div><p>Published at ICCMC 2025. Meets stringent healthcare data regulations (HIPAA-aligned) for hospitals and remote patient monitoring.</p></div>
    </div>

    <!-- FUTURE -->
    <div class="mini-label" style="margin:56px 0 24px;">Future directions</div>
    <div class="method-grid">
      <div class="method"><div class="i" style="text-transform:uppercase;letter-spacing:1px;font-size:10px;">Security</div><p style="color:rgba(243,241,234,0.7);">Deep learning-based steganalysis detection resistance.</p></div>
      <div class="method"><div class="i" style="text-transform:uppercase;letter-spacing:1px;font-size:10px;">AI / ML</div><p style="color:rgba(243,241,234,0.7);">AI/ML anomaly detection in real-time IoMT streams.</p></div>
      <div class="method"><div class="i" style="text-transform:uppercase;letter-spacing:1px;font-size:10px;">Privacy</div><p style="color:rgba(243,241,234,0.7);">Federated learning for privacy-preserving medical AI.</p></div>
      <div class="method"><div class="i" style="text-transform:uppercase;letter-spacing:1px;font-size:10px;">Blockchain</div><p style="color:rgba(243,241,234,0.7);">Blockchain-based audit trails for EHR systems.</p></div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
