<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/branding.php';

$pageTitle = 'About CyberRakshak | Cyber Crime Protection Portal';
$activePage = 'about';

require_once __DIR__ . '/includes/public_header.php';
?>

<section class="info-section pt-5">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-label">OUR MISSION &amp; ARCHITECTURE</span>
            <h1 class="section-heading">Protecting Citizens in the <span>Digital Ecosystem</span></h1>
            <p class="section-subtext">
                CyberRakshak is engineered as a secure, privacy-first cyber crime reporting and incident tracking platform
                combining intuitive citizen workflows with strict security controls.
            </p>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-lg-6">
                <div class="glass-card p-4 p-lg-5 h-100">
                    <h3 class="text-white mb-3"><i class="fa-solid fa-bullseye text-info me-2"></i>Why CyberRakshak Exists</h3>
                    <p class="text-secondary">
                        When online fraud, phishing, or cyber harassment strikes, victims often struggle to organize evidence,
                        remember incident timelines, and track whether action is being taken.
                    </p>
                    <p class="text-secondary mb-0">
                        CyberRakshak simplifies reporting into a structured intake form while maintaining an auditable status history
                        and direct notification channel between citizens and cyber investigators.
                    </p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="glass-card p-4 p-lg-5 h-100">
                    <h3 class="text-white mb-3"><i class="fa-solid fa-shield-virus text-info me-2"></i>Security By Design</h3>
                    <ul class="list-unstyled text-secondary d-grid gap-3 mb-0">
                        <li><i class="fa-solid fa-check text-info me-2"></i><strong>Prepared Statements:</strong> All queries use parameterized MySQLi prepared statements.</li>
                        <li><i class="fa-solid fa-check text-info me-2"></i><strong>Strong Credential Hashing:</strong> Passwords hashed with PHP <code>password_hash()</code>.</li>
                        <li><i class="fa-solid fa-check text-info me-2"></i><strong>CSRF &amp; XSS Hardening:</strong> Constant-time CSRF tokens and strict HTML escaping.</li>
                        <li><i class="fa-solid fa-check text-info me-2"></i><strong>Vaulted Evidence:</strong> Uploads validated by MIME type and isolated from public execution.</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="glass-card p-4 p-lg-5 text-center">
            <h3 class="text-white mb-3">Ready to Report an Incident or Check Your Case?</h3>
            <p class="text-secondary mb-4">Create your citizen account in seconds or reach out through our support channel.</p>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <a href="<?php echo e(url('register.php')); ?>" class="btn-primary-custom">
                    <i class="fa-solid fa-user-plus"></i> Register Now
                </a>
                <a href="<?php echo e(url('contact.php')); ?>" class="btn-secondary-custom">
                    <i class="fa-solid fa-envelope"></i> Contact Support
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/public_footer.php'; ?>
