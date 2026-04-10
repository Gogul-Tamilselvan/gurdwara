<?php
$page_title = 'Gurpurb Calendar 2026';
include 'includes/header.php';

$gurpurbs = [
    ['date' => 'January 13, 2026',    'event' => 'Lohri',                          'special' => false],
    ['date' => 'January 31, 2026',    'event' => 'Guru Har Rai Jayanti',            'special' => false],
    ['date' => 'March 4, 2026',       'event' => 'Hola Mohalla Begins',             'special' => false],
    ['date' => 'March 6, 2026',       'event' => 'Hola Mohalla Concludes',          'special' => false],
    ['date' => 'March 17, 2026',      'event' => 'Guru Har Rai Gur Gaddi',          'special' => false],
    ['date' => 'March 19, 2026',      'event' => 'Guru Amar Das Gur Gaddi',         'special' => false],
    ['date' => 'March 22, 2026',      'event' => 'Guru Angad Dev Jyoti Jot',        'special' => false],
    ['date' => 'March 23, 2026',      'event' => 'Guru Hargobind Singh Jyoti Jot',  'special' => false],
    ['date' => 'April 1, 2026',       'event' => 'Guru Har Krishan Singh Jyoti Jot','special' => false],
    ['date' => 'April 1, 2026',       'event' => 'Guru Tegh Bahadur Gur Gaddi',     'special' => false],
    ['date' => 'April 7, 2026',       'event' => 'Guru Tegh Bahadur Jayanti',       'special' => false],
    ['date' => 'April 9, 2026',       'event' => 'Guru Arjan Dev Jayanti',          'special' => false],
    ['date' => 'April 14, 2026',      'event' => 'Baisakhi 🎉',                     'special' => true],
    ['date' => 'April 18, 2026',      'event' => 'Guru Angad Dev Jayanti',          'special' => false],
    ['date' => 'April 30, 2026',      'event' => 'Guru Amar Das Jayanti',           'special' => false],
    ['date' => 'May 10, 2026',        'event' => 'Guru Hargobind Singh Gur Gaddi',  'special' => false],
    ['date' => 'June 18, 2026',       'event' => 'Guru Arjan Dev Jyoti Jot',        'special' => false],
    ['date' => 'June 30, 2026',       'event' => 'Guru Hargobind Singh Jayanti',    'special' => false],
    ['date' => 'August 7, 2026',      'event' => 'Guru Har Krishan Singh Jayanti',  'special' => false],
    ['date' => 'September 12, 2026',  'event' => 'Guru Granth Sahib Jayanti',       'special' => false],
    ['date' => 'September 13, 2026',  'event' => 'Guru Arjan Dev Gur Gaddi',        'special' => false],
    ['date' => 'September 14, 2026',  'event' => 'Guru Ram Das Jyoti Jot',          'special' => false],
    ['date' => 'September 24, 2026',  'event' => 'Guru Ram Das Gur Gaddi',          'special' => false],
    ['date' => 'September 26, 2026',  'event' => 'Guru Amar Das Jyoti Jot',         'special' => false],
    ['date' => 'October 1, 2026',     'event' => 'Guru Angad Dev Gur Gaddi',        'special' => false],
    ['date' => 'October 5, 2026',     'event' => 'Guru Nanak Dev Jyoti Jot',        'special' => false],
    ['date' => 'October 27, 2026',    'event' => 'Guru Ram Das Jayanti',            'special' => false],
    ['date' => 'November 3, 2026',    'event' => 'Guru Har Krishan Singh Gur Gaddi','special' => false],
    ['date' => 'November 3, 2026',    'event' => 'Guru Har Rai Jyoti Jot',          'special' => false],
    ['date' => 'November 11, 2026',   'event' => 'Guru Granth Sahib Gur Gaddi',     'special' => false],
    ['date' => 'November 14, 2026',   'event' => 'Guru Gobind Singh Jyoti Jot',     'special' => false],
    ['date' => 'November 24, 2026',   'event' => 'Guru Nanak Dev Jayanti 🎉',       'special' => true],
    ['date' => 'December 12, 2026',   'event' => 'Guru Gobind Singh Gur Gaddi',     'special' => false],
    ['date' => 'December 14, 2026',   'event' => 'Guru Tegh Bahadur Jyoti Jot',     'special' => false],
];
?>

<div class="page-wrapper">

    <div class="page-hero">
        <p class="page-hero-label">Holy Observances</p>
        <h1>Gurpurb Calendar 2026</h1>
        <p>Dates of significance for the Sikh community, celebrated by Gurdwaras around the world.</p>
        <p style="margin-top:10px;font-size:0.85rem;letter-spacing:2px;font-style:normal;">☬ May Waheguru Bless Us All ☬</p>
    </div>

    <div class="content-panel">

        <p>Below is the list of Gurpurbs participated in by many Gurdwaras around the world. If any member wishes to take on <strong>sewa</strong> for a particular Gurpurb, they can <a href="contact.php" style="color:var(--gold-dark);">contact the Committee</a> to get more information.</p>

        <div class="gold-divider">☬ &nbsp; ✦ &nbsp; ☬</div>

        <table class="gurus-table" style="margin-top:10px;">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Gurpurb / Occasion</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($gurpurbs as $g): ?>
                <tr <?php echo $g['special'] ? 'style="background:rgba(200,153,10,0.15);"' : ''; ?>>
                    <td style="font-weight:<?php echo $g['special'] ? '700' : '400'; ?>;color:var(--gold-dark);white-space:nowrap;">
                        <?php echo htmlspecialchars($g['date']); ?>
                    </td>
                    <td style="font-weight:<?php echo $g['special'] ? '700' : '400'; ?>;">
                        <?php echo htmlspecialchars($g['event']); ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="gold-divider">☬ &nbsp; ✦ &nbsp; ☬</div>

        <div style="background:rgba(200,153,10,0.07);border:2px solid var(--gold-mid);padding:28px 30px;text-align:center;">
            <h3 style="font-family:'Cinzel',serif;font-size:1.1rem;color:var(--dark-brown);font-weight:700;margin-bottom:10px;">Take on Sewa for a Gurpurb</h3>
            <p style="color:var(--text-dark);font-size:1rem;line-height:1.7;margin-bottom:16px;">If you or your family would like to volunteer sewa for any of these occasions, please contact the Committee.</p>
            <a href="contact.php" style="display:inline-block;padding:12px 32px;background:linear-gradient(135deg,var(--gold-dark),var(--gold-mid));color:var(--dark-brown);font-family:'Cinzel',serif;font-size:0.78rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;text-decoration:none;">Contact the Committee</a>
        </div>

    </div>

    <div class="cta-banner">
        <h3>Join Us for Any Gurpurb</h3>
        <p>All are welcome at our Gurpurb celebrations. Come and share in the blessings.</p>
        <div class="cta-buttons">
            <a href="services.php" class="cta-btn primary">View Services</a>
            <a href="contact.php" class="cta-btn secondary">Contact Us</a>
        </div>
    </div>

</div>

<?php include 'includes/footer.php'; ?>
