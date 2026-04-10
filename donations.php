<?php
$page_title = 'Donations';

// Handle donation form submission
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['amount'])) {
    $amount = floatval($_POST['amount']);
    $name = htmlspecialchars($_POST['donor_name'] ?? '');
    $email = htmlspecialchars($_POST['donor_email'] ?? '');
    // In production, integrate with payment gateway here
    $message = '<div style="background:rgba(200,153,10,0.15);border:2px solid var(--gold-mid);padding:20px;text-align:center;margin:20px 0;"><strong>Thank you, ' . ($name ?: 'dear donor') . '!</strong> Your donation of £' . number_format($amount, 2) . ' is being processed. For live donations please use the bank transfer details below or contact us directly.</div>';
}

include 'includes/header.php';
?>

<div class="page-wrapper">

    <div class="page-hero">
        <p class="page-hero-label">Building Fund Appeal</p>
        <h1>Donations</h1>
        <p>Help us build a new Gurdwara Sahib for the Sikh community of Glasgow.</p>
    </div>

    <div class="content-panel">

        <?php if ($message): echo $message; endif; ?>

        <h2>Building Fund Appeal</h2>
        <p>The Shri Guru Tegh Bahadur Gurdwara has served the Sikh community of Glasgow for over 50 years from our home at 32 St Andrew's Drive. We are now embarking on an exciting new chapter — the construction of a new, purpose-built Gurdwara Sahib that will serve the community for generations to come.</p>

        <p>Your generous donations will go directly towards this building fund. Every contribution, however large or small, brings us closer to our goal. As a contributor to Shri Guru Tegh Bahadur Gurdwara, we ensure your donation goes directly towards the seva and langar of the community.</p>

        <div class="gold-divider">☬ &nbsp; ✦ &nbsp; ☬</div>

        <h2>Donate Online</h2>
        <p>Select an amount below and fill in your details. We will contact you to confirm your donation. For secure online payments, please use our bank transfer details.</p>

        <form method="POST" action="donations.php">
            <div class="donation-grid">
                <button type="button" class="donation-btn" onclick="setAmount(10)">£10</button>
                <button type="button" class="donation-btn" onclick="setAmount(25)">£25</button>
                <button type="button" class="donation-btn" onclick="setAmount(50)">£50</button>
                <button type="button" class="donation-btn" onclick="setAmount(100)">£100</button>
                <button type="button" class="donation-btn" onclick="setAmount(250)">£250</button>
                <button type="button" class="donation-btn" onclick="document.getElementById('custom_amount').focus()">Custom</button>
            </div>

            <div class="form-group" style="margin-top:16px;">
                <label for="custom_amount">Amount (£)</label>
                <input type="number" id="custom_amount" name="amount" min="1" step="0.01" placeholder="Enter amount" required>
            </div>

            <div class="form-group">
                <label for="donor_name">Your Name</label>
                <input type="text" id="donor_name" name="donor_name" placeholder="Full Name">
            </div>

            <div class="form-group">
                <label for="donor_email">Email Address</label>
                <input type="email" id="donor_email" name="donor_email" placeholder="your@email.com">
            </div>

            <button type="submit" class="submit-btn">Donate Now ☬</button>
        </form>

        <div class="gold-divider">☬ &nbsp; ✦ &nbsp; ☬</div>

        <h2>Bank Transfer</h2>
        <p>You can donate directly via bank transfer to the Gurdwara's account:</p>

        <div class="bank-details">
            <h3>Shri Guru Tegh Bahadur Gurdwara</h3>
            <p>
                <strong>Bank:</strong> Bank of Scotland<br>
                <strong>Sort Code:</strong> 80-22-60<br>
                <strong>Account Number:</strong> 19495566<br>
                <strong>Reference:</strong> Your Name / Building Fund
            </p>
        </div>

        <div class="gold-divider">☬ &nbsp; ✦ &nbsp; ☬</div>

        <h2>Updates on Our New Building Project</h2>
        <p>We will be giving regular updates as progress is made, both on this website and our Facebook page, on the new Gurdwara Sahib. We are grateful for every act of generosity from our community and supporters worldwide.</p>

        <p style="font-style:italic;text-align:center;color:var(--gold-dark);margin-top:16px;">Waheguru Ji Ka Khalsa, Waheguru Ji Ki Fateh ☬</p>

    </div>

    <div class="cta-banner">
        <h3>Every Contribution Matters</h3>
        <p>Your seva helps build a home for the Sikh community of Glasgow for generations to come.</p>
        <div class="cta-buttons">
            <a href="contact.php" class="cta-btn primary">Contact Us</a>
            <a href="services.php" class="cta-btn secondary">Join Our Services</a>
        </div>
    </div>

</div>

<script>
function setAmount(val) {
    document.getElementById('custom_amount').value = val;
    document.querySelectorAll('.donation-btn').forEach(b => b.classList.remove('selected'));
    event.target.classList.add('selected');
}
</script>

<?php include 'includes/footer.php'; ?>
