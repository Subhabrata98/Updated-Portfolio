<?php
$pageTitle = 'Contact';
$pageDesc  = 'Get in touch with Subhabrata Khara.';
require_once __DIR__ . '/includes/config.php';

define('GMAIL_PASS', '');  


$sent = false; $error = '';
$vName = $vEmail = $vSubject = $vMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $vName    = trim($_POST['name'] ?? '');
  $vEmail   = trim($_POST['email'] ?? '');
  $vSubject = trim($_POST['subject'] ?? '');
  $vMessage = trim($_POST['message'] ?? '');

  if ($vName === '' || $vEmail === '' || $vMessage === '') {
    $error = 'Please fill in your name, email and message.';
  } elseif (!filter_var($vEmail, FILTER_VALIDATE_EMAIL)) {
    $error = 'Please enter a valid email address.';
  } else {

    
    $mailerOk = false;
    if (file_exists(__DIR__ . '/includes/PHPMailer/PHPMailer.php')) {
      require_once __DIR__ . '/includes/PHPMailer/Exception.php';
      require_once __DIR__ . '/includes/PHPMailer/PHPMailer.php';
      require_once __DIR__ . '/includes/PHPMailer/SMTP.php';

      $mail = new PHPMailer\PHPMailer\PHPMailer(true);
      try {
        
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = $SITE['email'];          
        $mail->Password   = GMAIL_PASS;              
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';

       
        $mail->setFrom($SITE['email'], 'Portfolio Contact Form');
        $mail->addAddress($SITE['email'], $SITE['name']);
        $mail->addReplyTo($vEmail, $vName);

        
        $mail->isHTML(false);
        $mail->Subject = 'Portfolio: ' . ($vSubject !== '' ? $vSubject : 'New enquiry');
        $mail->Body    = "Name: {$vName}\nEmail: {$vEmail}\n\n{$vMessage}\n";

        $mail->send();
        $mailerOk = true;
        $sent     = true;
        $vName = $vEmail = $vSubject = $vMessage = '';
      } catch (Exception $e) {
        
      }
    }


    if (!$mailerOk) {
      $to      = $SITE['email'];
      $subject = 'Portfolio: ' . ($vSubject !== '' ? $vSubject : 'New enquiry');
      $body    = "Name: {$vName}\nEmail: {$vEmail}\n\n{$vMessage}\n";
      $headers  = "From: {$vName} <no-reply@" . ($_SERVER['SERVER_NAME'] ?? 'localhost') . ">\r\n";
      $headers .= "Reply-To: {$vEmail}\r\n";
      $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

      if (@mail($to, $subject, $body, $headers)) {
        $sent  = true;
        $vName = $vEmail = $vSubject = $vMessage = '';
      } else {
        $error = 'Could not send right now. Please email me directly at ' . $SITE['email'] . '.';
      }
    }
  }
}

include __DIR__ . '/includes/header.php';
?>

<section class="page-head">
  <div class="wrap">
    <div class="eyebrow">07 · Contact</div>
    <h1>Let's build<br>something.</h1>
    <p>Freelance project, teaching opportunity, research collaboration, or full-time role — I usually reply within 24 hours.</p>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="grid-2">
      <div>
        <div style="display:flex;flex-direction:column;gap:12px;margin-bottom:34px;">
          <a class="contact-link" href="mailto:<?= e($SITE['email']) ?>"><span><span class="k">Email</span><span class="v"><?= e($SITE['email']) ?></span></span><span class="arr">↗</span></a>
          <a class="contact-link" href="tel:<?= e($SITE['phone_raw']) ?>"><span><span class="k">Phone</span><span class="v"><?= e($SITE['phone']) ?></span></span><span class="arr">↗</span></a>
          <a class="contact-link" href="<?= e($SITE['linkedin']) ?>" target="_blank" rel="noopener"><span><span class="k">LinkedIn</span><span class="v">linkedin.com/in/subhabrata-khara</span></span><span class="arr">↗</span></a>
          <a class="contact-link" href="<?= e($SITE['github']) ?>" target="_blank" rel="noopener"><span><span class="k">GitHub</span><span class="v">github.com/Subhabrata98</span></span><span class="arr">↗</span></a>
        </div>
        <div class="mini-label" style="text-transform:uppercase;letter-spacing:1px;margin-bottom:14px;">Available for</div>
        <div class="chips">
          <span class="chip">Freelance web dev</span>
          <span class="chip">WordPress / CMS</span>
          <span class="chip">Research collaboration</span>
          <span class="chip">Full-time roles</span>
        </div>
      </div>

      <form class="cform" method="post" action="contact.php#form" id="form">
        <?php if ($sent): ?>
          <div class="alert ok">✓ Thanks — your message has been sent. I'll be in touch soon.</div>
        <?php elseif ($error !== ''): ?>
          <div class="alert err"><?= e($error) ?></div>
        <?php endif; ?>
        <div class="field">
          <label for="cname">Full name *</label>
          <input id="cname" name="name" type="text" required placeholder="Your full name" value="<?= e($vName) ?>">
        </div>
        <div class="field">
          <label for="cemail">Email *</label>
          <input id="cemail" name="email" type="email" required placeholder="your@email.com" value="<?= e($vEmail) ?>">
        </div>
        <div class="field">
          <label for="csubject">Subject</label>
          <input id="csubject" name="subject" type="text" placeholder="Freelance project / Collaboration / Job…" value="<?= e($vSubject) ?>">
        </div>
        <div class="field">
          <label for="cmessage">Message *</label>
          <textarea id="cmessage" name="message" required rows="5" placeholder="Tell me about your project, opportunity, or question…"><?= e($vMessage) ?></textarea>
        </div>
        <button type="submit" class="btn-full" style="border-radius:100px;">Send message →</button>
        <p class="note">Sent securely to my inbox. I never share your details.</p>
      </form>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>