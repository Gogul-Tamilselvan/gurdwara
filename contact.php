<?php
$page_title = 'Contact Us';

// Handle form submission
$success = false;
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim(htmlspecialchars($_POST['full_name'] ?? ''));
    $email   = trim(htmlspecialchars($_POST['email'] ?? ''));
    $phone   = trim(htmlspecialchars($_POST['phone'] ?? ''));
    $msg_body = trim(htmlspecialchars($_POST['message'] ?? ''));

    if ($name && $email && $msg_body) {
        // In production, use mail() or an SMTP library here
        // mail('gtbgurdwara@yahoo.com', 'Website Enquiry from ' . $name, $msg_body, 'From: ' . $email);
        $success = true;
    } else {
        $error = 'Please fill in all required fields.';
    }
}

include 'includes/header.php';
?>

<div class="page-wrapper">

    <div class="page-hero">
        <p class="page-hero-label">Get In Touch</p>
        <h1>Contact Us</h1>
        <p>We'd love to hear from you. Reach out with any questions, or come visit us in person.</p>
        <p style="margin-top:10px;font-size:0.85rem;letter-spacing:2px;font-style:normal;">☬ 32 St. Andrews Drive, Glasgow G41 5SG ☬</p>
    </div>

    <div class="content-panel">

        <?php if ($success): ?>
        <div style="background:rgba(200,153,10,0.15);border:2px solid var(--gold-mid);padding:20px;text-align:center;margin-bottom:24px;">
            <strong>☬ Waheguru Ji Ka Khalsa! ☬</strong><br>
            Thank you, <?php echo htmlspecialchars($_POST['full_name']); ?>. Your message has been received. We will get back to you within 2 business days.
        </div>
        <?php endif; ?>

        <?php if ($error): ?>
        <div style="background:rgba(200,0,0,0.08);border:2px solid #c00;padding:16px;text-align:center;margin-bottom:24px;color:#8B0000;">
            <?php echo $error; ?>
        </div>
        <?php endif; ?>

        <h2>Our Details</h2>

        <div class="contact-grid">
            <div class="contact-info-box">
                <h3>📍 Address</h3>
                <p>
                    Shri Guru Tegh Bahadur Gurdwara<br>
                    SGTB Education &amp; Cultural Charity<br>
                    32 St. Andrews Drive,<br>
                    Glasgow G41 5SG, UK
                </p>
            </div>
            <div class="contact-info-box">
                <h3>✉️ Email</h3>
                <p>
                    <strong>Gurdwara:</strong><br>
                    <a href="mailto:gtbgurdwara@yahoo.com">gtbgurdwara@yahoo.com</a><br><br>
                    <strong>Charity:</strong><br>
                    <a href="mailto:sgtbcharity@yahoo.com">sgtbcharity@yahoo.com</a>
                </p>
            </div>
            <div class="contact-info-box">
                <h3>🕰️ Services</h3>
                <p>
                    Daily services Monday to Saturday<br><br>
                    Full Diwan every Sunday<br>
                    12:00 PM – 2:00 PM<br><br>
                    All are welcome.
                </p>
            </div>
            <div class="contact-info-box">
                <h3>🗺️ Find Us</h3>
                <p>
                    We are located in the south side of Glasgow.<br><br>
                    <a href="https://maps.google.com/?q=32+St+Andrews+Drive,+Glasgow+G41+5SG" target="_blank" style="color:var(--gold-dark);">View on Google Maps →</a>
                </p>
            </div>
        </div>

        <div class="gold-divider">☬ &nbsp; ✦ &nbsp; ☬</div>

        <h2>Send a Message</h2>
        <p>Use the form below to send us a message directly. We aim to respond within 2 business days.</p>

        <form method="POST" action="contact.php" class="contact-form" style="margin-top:20px;">
            <div class="form-group">
                <label for="full_name">Full Name *</label>
                <input type="text" id="full_name" name="full_name" placeholder="Your full name" required value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label for="email">Email Address *</label>
                <input type="email" id="email" name="email" placeholder="your@email.com" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone" placeholder="Optional" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label for="message">Message *</label>
                <textarea id="message" name="message" placeholder="Write your message here..." required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
            </div>
            <button type="submit" class="submit-btn">Send Message ✉️</button>
        </form>

    </div>

    <div class="cta-banner">
        <h3>Come and Visit Us</h3>
        <p>The Gurdwara is open every day. You are always welcome.</p>
        <div class="cta-buttons">
            <a href="services.php" class="cta-btn primary">View Service Times</a>
            <a href="donations.php" class="cta-btn secondary">Make a Donation</a>
        </div>
    </div>

</div>

<?php include 'includes/footer.php'; ?>
