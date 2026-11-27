<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/branding.php';

$pageTitle = 'CyberRakshak | Report Cyber Crime. Stay Protected.';
$activePage = 'home';

// Real database statistics only (never fabricated)
$stats = [
    'total_complaints' => 0,
    'resolved_complaints' => 0,
    'active_investigations' => 0,
    'registered_users' => 0,
];
$statsLive = false;

$conn = db();
if ($conn instanceof mysqli) {
    try {
        $res = $conn->query(
            "SELECT
                COUNT(*) AS total_complaints,
                SUM(CASE WHEN status = 'Resolved' THEN 1 ELSE 0 END) AS resolved_complaints,
                SUM(CASE WHEN status IN ('Under Review', 'In Progress', 'Under Investigation') THEN 1 ELSE 0 END) AS active_investigations
             FROM complaints"
        );
        if ($row = $res->fetch_assoc()) {
            $stats['total_complaints'] = (int)($row['total_complaints'] ?? 0);
            $stats['resolved_complaints'] = (int)($row['resolved_complaints'] ?? 0);
            $stats['active_investigations'] = (int)($row['active_investigations'] ?? 0);
        }

        $resUsers = $conn->query("SELECT COUNT(*) AS cnt FROM users WHERE status = 'active'");
        if ($uRow = $resUsers->fetch_assoc()) {
            $stats['registered_users'] = (int)($uRow['cnt'] ?? 0);
        }
        $statsLive = true;
    } catch (Throwable $e) {
        error_log('[CyberRakshak Landing Stats] ' . $e->getMessage());
    }
}

require_once __DIR__ . '/includes/public_header.php';
?>

<!-- Hero Section -->
<section class="hero container">
    <div class="row align-items-center w-100 g-4">
        <div class="col-lg-6 hero-content">
            <span class="badge-custom">
                <span class="status-dot"></span>
                Cyber Crime Reporting &amp; Protection Portal
            </span>

            <h1>
                Report Cyber Crime.<br>
                <span>Stay Protected.</span>
            </h1>

            <p>
                CyberRakshak gives citizens a secure, transparent platform to report online financial fraud,
                identity theft, phishing, and digital harassment with protected evidence handling and real-time case tracking.
            </p>

            <div class="hero-buttons">
                <a href="<?php echo e(url($loggedInUser ? 'user/report-crime.php' : 'login.php')); ?>" class="btn-primary-custom">
                    <i class="fa-solid fa-shield-halved"></i> Report Cyber Crime <i class="fa-solid fa-arrow-right"></i>
                </a>
                <a href="<?php echo e(url($loggedInUser ? 'user/track-complaint.php' : 'register.php')); ?>" class="btn-secondary-custom">
                    <i class="fa-solid fa-magnifying-glass-location"></i>
                    <?php echo $loggedInUser ? 'Track Complaint' : 'Create Citizen Account'; ?>
                </a>
            </div>

            <div class="hero-trust">
                <span><i class="fa-solid fa-lock text-info"></i> Prepared SQL &amp; Hashed Passwords</span>
                <span><i class="fa-solid fa-file-shield text-info"></i> Protected Evidence Vault</span>
                <span><i class="fa-solid fa-bell text-info"></i> Live Status Alerts</span>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="shield-box" id="shieldBox">
                <div class="shield-glow"></div>
                <div class="shield-ring"></div>
                <div class="shield-ring shield-ring-inner"></div>
                <img
                    src="<?php echo e(url('assets/images/shield.png')); ?>"
                    class="shield-img"
                    id="shieldImg"
                    alt="CyberRakshak Security Shield"
                >
            </div>
        </div>
    </div>
</section>

<!-- Live Portal Statistics (Real DB Values Only) -->
<section class="info-section pt-2 pb-5">
    <div class="container">
        <div class="text-center mb-4">
            <span class="section-label">REAL-TIME PORTAL METRICS</span>
            <h2 class="section-heading">Live Portal <span>Statistics</span></h2>
            <p class="section-subtext">
                Figures below reflect actual records currently stored in the CyberRakshak database.
                <?php if (!$statsLive): ?>
                    <span class="text-warning">(Database not connected yet — showing 0 until setup is completed.)</span>
                <?php endif; ?>
            </p>
        </div>

        <div class="row g-4 mt-1">
            <div class="col-6 col-lg-3">
                <div class="glass-card glass-card-hover stat-highlight-card">
                    <div class="stat-value"><?php echo number_format($stats['total_complaints']); ?></div>
                    <div class="small text-secondary fw-medium">Total Complaints Filed</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="glass-card glass-card-hover stat-highlight-card">
                    <div class="stat-value"><?php echo number_format($stats['active_investigations']); ?></div>
                    <div class="small text-secondary fw-medium">Under Investigation</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="glass-card glass-card-hover stat-highlight-card">
                    <div class="stat-value"><?php echo number_format($stats['resolved_complaints']); ?></div>
                    <div class="small text-secondary fw-medium">Cases Resolved</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="glass-card glass-card-hover stat-highlight-card">
                    <div class="stat-value"><?php echo number_format($stats['registered_users']); ?></div>
                    <div class="small text-secondary fw-medium">Registered Citizens</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About CyberRakshak -->
<section id="about" class="info-section">
    <div class="container">
        <div class="glass-card p-4 p-lg-5">
            <div class="row align-items-center g-4">
                <div class="col-lg-7 text-start">
                    <span class="section-label">ABOUT CYBERRAKSHAK</span>
                    <h2 class="section-heading">Built for Fast, Accountable <span>Cyber Incident Reporting</span></h2>
                    <p class="text-secondary mb-3">
                        CyberRakshak bridges the gap between affected citizens and cyber investigation teams.
                        Every report receives a unique tracking reference number, tamper-evident status history, and encrypted session handling.
                    </p>
                    <p class="text-secondary mb-4">
                        Supporting documents and screenshots are validated strictly against executable threats and stored outside public web roots.
                    </p>
                    <a href="<?php echo e(url('about.php')); ?>" class="btn-secondary-custom">
                        Learn More About Our Architecture <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
                <div class="col-lg-5">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="glass-card p-3 h-100 text-start">
                                <i class="fa-solid fa-fingerprint text-info fs-4 mb-2"></i>
                                <h6 class="text-white mb-1">Unique Reference ID</h6>
                                <p class="xsmall text-secondary mb-0">Instant `CR-` tracking ID generated per incident.</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="glass-card p-3 h-100 text-start">
                                <i class="fa-solid fa-vault text-info fs-4 mb-2"></i>
                                <h6 class="text-white mb-1">Private Evidence</h6>
                                <p class="xsmall text-secondary mb-0">Role-checked downloads, no direct public access.</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="glass-card p-3 h-100 text-start">
                                <i class="fa-solid fa-clock-rotate-left text-info fs-4 mb-2"></i>
                                <h6 class="text-white mb-1">Full Audit Trail</h6>
                                <p class="xsmall text-secondary mb-0">Every status update &amp; admin remark logged.</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="glass-card p-3 h-100 text-start">
                                <i class="fa-solid fa-user-shield text-info fs-4 mb-2"></i>
                                <h6 class="text-white mb-1">Role Separation</h6>
                                <p class="xsmall text-secondary mb-0">Isolated citizen &amp; administrator portals.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section id="services" class="info-section">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-label">WHAT WE COVER</span>
            <h2 class="section-heading">Our Cyber Protection <span>Services</span></h2>
            <p class="section-subtext">
                Structured intake and investigation workflows tailored to the most critical cyber crime categories.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="service-card">
                    <div class="service-icon-box"><i class="fa-solid fa-money-bill-transfer"></i></div>
                    <h3>Financial &amp; UPI Fraud</h3>
                    <p>Report unauthorized bank transfers, fake UPI payment requests, investment scams, and wallet fraud with loss documentation.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="service-card">
                    <div class="service-icon-box"><i class="fa-solid fa-fish"></i></div>
                    <h3>Phishing &amp; Fake Links</h3>
                    <p>Submit suspicious banking SMS, cloned portals, credential harvesting emails, and malicious attachments for review.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="service-card">
                    <div class="service-icon-box"><i class="fa-solid fa-id-card-clip"></i></div>
                    <h3>Identity Theft</h3>
                    <p>Report impersonation, unauthorized SIM/KYC misuse, stolen government IDs, and fraudulent accounts created in your name.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="service-card">
                    <div class="service-icon-box"><i class="fa-solid fa-comments"></i></div>
                    <h3>Social Media Harassment</h3>
                    <p>Document account hijacking, extortion, defamation, and abusive campaigns across social platforms safely.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="service-card">
                    <div class="service-icon-box"><i class="fa-solid fa-user-secret"></i></div>
                    <h3>Cyberstalking</h3>
                    <p>Log persistent digital monitoring, threats, and unauthorized tracking with timestamps and suspect identifiers.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="service-card">
                    <div class="service-icon-box"><i class="fa-solid fa-radar"></i></div>
                    <h3>Real-Time Case Tracking</h3>
                    <p>Monitor investigation progress, read official investigator remarks, and receive instant status notifications.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How It Works -->
<section id="how-it-works" class="info-section">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-label">INCIDENT WORKFLOW</span>
            <h2 class="section-heading">How CyberRakshak <span>Works</span></h2>
            <p class="section-subtext">Four transparent steps from incident submission to resolution.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="glass-card glass-card-hover step-card">
                    <span class="step-number">STEP 01</span>
                    <h5 class="text-white mb-2">Register &amp; Sign In</h5>
                    <p class="small text-secondary mb-0">Create a verified citizen account to manage complaints, receive alerts, and protect your case history.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="glass-card glass-card-hover step-card">
                    <span class="step-number">STEP 02</span>
                    <h5 class="text-white mb-2">Submit Incident &amp; Evidence</h5>
                    <p class="small text-secondary mb-0">Provide crime category, incident date, suspect info, financial impact, and validated screenshots or PDFs.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="glass-card glass-card-hover step-card">
                    <span class="step-number">STEP 03</span>
                    <h5 class="text-white mb-2">Track Reference Number</h5>
                    <p class="small text-secondary mb-0">Use your unique `CR-` reference ID to follow every status transition from Pending to Under Investigation.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="glass-card glass-card-hover step-card">
                    <span class="step-number">STEP 04</span>
                    <h5 class="text-white mb-2">Investigator Updates</h5>
                    <p class="small text-secondary mb-0">Receive official admin remarks and automated notifications whenever your case status changes.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Cyber Safety Awareness -->
<section id="awareness" class="info-section">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-label">PREVENTION FIRST</span>
            <h2 class="section-heading">Cyber Safety <span>Awareness</span></h2>
            <p class="section-subtext">Essential defensive practices to prevent common digital attacks before they happen.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="glass-card p-4 h-100">
                    <div class="text-info fs-3 mb-3"><i class="fa-solid fa-key"></i></div>
                    <h6 class="text-white fw-semibold">Never Share OTP or UPI PIN</h6>
                    <p class="small text-secondary mb-0">UPI PINs and OTPs are only required to authorize outgoing payments or logins—never to receive money.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="glass-card p-4 h-100">
                    <div class="text-info fs-3 mb-3"><i class="fa-solid fa-link-slash"></i></div>
                    <h6 class="text-white fw-semibold">Verify Shortened URLs</h6>
                    <p class="small text-secondary mb-0">Inspect sender domains carefully before entering banking credentials or downloading APK files from messages.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="glass-card p-4 h-100">
                    <div class="text-info fs-3 mb-3"><i class="fa-solid fa-mobile-screen-button"></i></div>
                    <h6 class="text-white fw-semibold">Enable Multi-Factor Auth</h6>
                    <p class="small text-secondary mb-0">Protect email, banking, and social accounts with app-based 2FA and unique strong passwords.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="glass-card p-4 h-100">
                    <div class="text-info fs-3 mb-3"><i class="fa-solid fa-camera"></i></div>
                    <h6 class="text-white fw-semibold">Preserve Digital Evidence</h6>
                    <p class="small text-secondary mb-0">Save transaction IDs, URLs, chat screenshots, and sender numbers immediately before deleting messages.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section id="faq" class="info-section pb-5">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-label">HELP CENTER</span>
            <h2 class="section-heading">Frequently Asked <span>Questions</span></h2>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="accordion cr-accordion" id="cyberFaqAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="true">
                                How do I track my cyber crime complaint after submitting it?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#cyberFaqAccordion">
                            <div class="accordion-body">
                                After submitting a report, CyberRakshak generates a unique reference number (e.g., <code>CR-20261126-XXXXXX</code>).
                                Log in to your dashboard and open <strong>Track Complaint</strong> to search by reference ID and view the full status timeline and admin remarks.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                What evidence file formats are allowed and how are they protected?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#cyberFaqAccordion">
                            <div class="accordion-body">
                                You can upload up to 5 files (maximum 5 MB each) in <code>JPG</code>, <code>JPEG</code>, <code>PNG</code>, <code>WEBP</code>, <code>PDF</code>, or <code>TXT</code> formats.
                                All uploads undergo strict MIME verification, executable files are blocked, and files are stored in a non-public vault accessible only via authenticated download.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                Can I update or add details if I notice a financial fraud right now?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#cyberFaqAccordion">
                            <div class="accordion-body">
                                Submit your report immediately with transaction references and screenshots, and also notify your bank and official national cyber fraud helpline right away to freeze suspicious transfers.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                How can I contact the CyberRakshak support team?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#cyberFaqAccordion">
                            <div class="accordion-body">
                                Use the <a href="<?php echo e(url('contact.php')); ?>" class="text-info">Contact Support</a> page to send a direct message to the administrative team.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/public_footer.php'; ?>
