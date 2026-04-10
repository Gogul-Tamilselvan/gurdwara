<?php
$page_title = 'Welcome';
include 'includes/header.php';
?>

<div class="page-wrapper">

    <!-- Hero -->
    <div class="hero-section">
        <div class="hero-image-col">
            <!-- Guru portrait placeholder - replace with actual image -->
            <div style="width:100%;height:100%;background:linear-gradient(180deg,#1a0f00 0%,#2C1A00 100%);display:flex;align-items:center;justify-content:center;">
                <span style="font-size:5rem;opacity:0.4;">☬</span>
            </div>
        </div>
        <div class="hero-text-col">
            <p class="hero-small-text">Welcome To</p>
            <div class="hero-divider"></div>
            <div class="hero-ornament">✦ ✦ ✦</div>
            <h1 class="hero-title">
                Guru<br>
                Tegh Bahadur Gurdwara
                <span>Glasgow</span>
            </h1>
            <div class="hero-ornament">✦ ✦ ✦</div>
            <div class="hero-divider"></div>
            <p class="hero-small-text">Est. Late 1960s &nbsp;|&nbsp; Glasgow, Scotland</p>
        </div>
    </div>

    <!-- Welcome Content -->
    <div class="content-panel">
        <h2>Welcome to Shri Guru Tegh Bahadur Gurdwara</h2>

        <p>The Gurdwara Sahib is also referred to as a Sikh Temple, where Sikhs come to congregate and practice their faith. The Sikh Religion revolves around three fundamental core beliefs, one of them is to remember and believe in One God. Secondly, to earn an honest living and thirdly to share a proportion of these earnings within the community and with the needy and disadvantaged (no matter which background they are from). The Sikh religion teaches the equality of all human beings.</p>

        <p>Anyone can come to the Sikh Temple — there is no restriction against any religion or caste. Religious programmes are conducted on a daily basis and cultural learning is held on Sundays.</p>

        <p>The Gurdwara Sahib has a religious priest (Granthi Ji) who conducts religious duties, and a dedicated committee that manages the affairs of the temple.</p>

        <p>Shri Guru Tegh Bahadur Gurdwara opened at <strong>32 St Andrew's Drive</strong> in the late 1960s, founded by the Bhat Sikh Community. For over 50 years, the local Sikh community has been congregating here every Sunday, serving langar to all who come.</p>

        <div class="gold-divider">☬ &nbsp; ✦ &nbsp; ☬</div>

        <h2>The Heart of Our Faith</h2>
        <p>The Sikh Religion revolves around three fundamental core beliefs that guide every aspect of life in our community:</p>

        <div class="principles-grid">
            <div class="principle-box">
                <div class="principle-num">1</div>
                <h4>Naam Japna</h4>
                <p>Remember and believe in One God. Meditate on the divine name at all times.</p>
            </div>
            <div class="principle-box">
                <div class="principle-num">2</div>
                <h4>Kirat Karni</h4>
                <p>Earn an honest living through hard work, truthfulness, and righteousness.</p>
            </div>
            <div class="principle-box">
                <div class="principle-num">3</div>
                <h4>Vand Chakhna</h4>
                <p>Share a proportion of your earnings within the community and with those in need.</p>
            </div>
        </div>
    </div>

    <!-- Three Section Cards -->
    <div class="cards-section">
        <div class="card">
            <span class="card-icon">🛕</span>
            <h3>Sikhism</h3>
            <p>Explore the teachings of the ten Sikh Gurus, the Guru Granth Sahib Ji, and the Five Ks of Sikhism.</p>
            <a href="sikhism.php" class="card-btn">Learn More</a>
        </div>
        <div class="card">
            <span class="card-icon">☬</span>
            <h3>Services / Gurpurbs</h3>
            <p>View our daily prayer schedule, Sunday Diwan, and the full Gurpurb calendar for 2026.</p>
            <a href="services.php" class="card-btn">Learn More</a>
        </div>
        <div class="card">
            <span class="card-icon">📚</span>
            <h3>Education</h3>
            <p>Punjabi language classes, Harmonium, and Tabla lessons for children and adults every Sunday.</p>
            <a href="education.php" class="card-btn">Learn More</a>
        </div>
    </div>

    <!-- Explore All Pages -->
    <div class="content-panel" style="border-top:2px solid var(--gold-mid);">
        <h2>Explore</h2>
        <div class="explore-grid">
            <a href="sikhism.php" class="explore-card">
                <span class="explore-icon">☬</span>
                <h3>Sikhism</h3>
                <p>Learn about the Gurus, Guru Granth Sahib Ji, and Sikh teachings.</p>
                <span class="explore-link">Discover More →</span>
            </a>
            <a href="services.php" class="explore-card">
                <span class="explore-icon">🕰️</span>
                <h3>Services &amp; Gurpurbs</h3>
                <p>Daily prayer times, Sunday Diwan, and Gurpurb calendar.</p>
                <span class="explore-link">View Schedule →</span>
            </a>
            <a href="education.php" class="explore-card">
                <span class="explore-icon">📚</span>
                <h3>Education</h3>
                <p>Punjabi classes, Kirtan lessons, and cultural programmes.</p>
                <span class="explore-link">Learn More →</span>
            </a>
            <a href="donations.php" class="explore-card">
                <span class="explore-icon">🙏</span>
                <h3>Donations</h3>
                <p>Help us build a new Gurdwara Sahib in Glasgow.</p>
                <span class="explore-link">Donate Today →</span>
            </a>
            <a href="contact.php" class="explore-card">
                <span class="explore-icon">📍</span>
                <h3>Contact Us</h3>
                <p>Find us at 32 St. Andrews Drive, Glasgow G41 5SG.</p>
                <span class="explore-link">Get In Touch →</span>
            </a>
            <a href="services.php" class="explore-card">
                <span class="explore-icon">🛕</span>
                <h3>The Gurdwara</h3>
                <p>Learn about our history, langar kitchen, and first visit guide.</p>
                <span class="explore-link">Discover More →</span>
            </a>
        </div>
    </div>

    <!-- CTA -->
    <div class="cta-banner">
        <h3>Open to All — Come and Join Us</h3>
        <p>The Gurdwara Sahib welcomes everyone. Experience the warmth of our community, share in Langar, and explore the teachings of the Gurus.</p>
        <div class="cta-buttons">
            <a href="contact.php" class="cta-btn primary">Get Directions</a>
            <a href="donations.php" class="cta-btn secondary">Support Our Cause</a>
        </div>
    </div>

</div>

<?php include 'includes/footer.php'; ?>
