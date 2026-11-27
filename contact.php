<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/branding.php';

init_secure_session();
$pageTitle = 'Contact Support | CyberRakshak';
$activePage = 'contact';

$conn = db();
$prefillUser = ($conn instanceof mysqli) ? current_user($conn) : null;

$errors = [];
$formData = [
    'name' => $prefillUser['fullname'] ?? '',
    'email' => $prefillUser['email'] ?? '',
    'subject' => '',
    'message' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = require_db_or_fail();

    if (!verify_csrf_token()) {
        $errors[] = 'Invalid security token. Please refresh the page and try again.';
    } else {
        $formData['name'] = clean_input($_POST['name'] ?? '');
        $formData['email'] = clean_input($_POST['email'] ?? '');
        $formData['subject'] = clean_input($_POST['subject'] ?? '');
        $formData['message'] = clean_input($_POST['message'] ?? '');

        if (strlen($formData['name']) < 2 || strlen($formData['name']) > 120) {
            $errors[] = 'Please enter your full name (2 to 120 characters).';
        }
        if (!is_valid_email($formData['email'])) {
            $errors[] = 'Please enter a valid email address.';
        }
        if (strlen($formData['subject']) < 3 || strlen($formData['subject']) > 200) {
            $errors[] = 'Please provide a subject (3 to 200 characters).';
        }
        if (strlen($formData['message']) < 10 || strlen($formData['message']) > 3000) {
            $errors[] = 'Please enter a detailed message (at least 10 characters).';
        }

        if (empty($errors)) {
            $stmt = $conn->prepare(
                'INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)'
            );
            $stmt->bind_param(
                'ssss',
                $formData['name'],
                $formData['email'],
                $formData['subject'],
                $formData['message']
            );
            $stmt->execute();
            $stmt->close();

            set_flash('success', 'Thank you! Your message has been securely delivered to the CyberRakshak administration team.');
            redirect_to('contact.php');
        }
    }
}

require_once __DIR__ . '/includes/public_header.php';
?>

<section class="info-section pt-5">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-label">SUPPORT &amp; INQUIRIES</span>
            <h1 class="section-heading">Contact <span>CyberRakshak</span></h1>
            <p class="section-subtext">
                Have questions about filing a complaint, evidence uploads, or portal access? Send a message directly to our team.
            </p>
        </div>

        <div class="row g-4 align-items-stretch">
            <div class="col-lg-5">
                <div class="glass-card p-4 p-lg-5 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <h4 class="text-white mb-3">Cyber Support Channels</h4>
                        <p class="text-secondary small mb-4">
                            For reporting an actual cyber incident with evidence and tracking reference numbers, please log in and submit an official complaint.
                        </p>

                        <div class="d-grid gap-3">
                            <div class="d-flex align-items-start gap-3">
                                <div class="service-icon-box mb-0" style="width:44px;height:44px;font-size:17px;">
                                    <i class="fa-solid fa-file-shield"></i>
                                </div>
                                <div>
                                    <h6 class="text-white mb-1">Official Complaint Intake</h6>
                                    <p class="small text-secondary mb-0">Submit &amp; track cyber crime reports 24/7 via your citizen portal.</p>
                                </div>
                            </div>

                            <div class="d-flex align-items-start gap-3">
                                <div class="service-icon-box mb-0" style="width:44px;height:44px;font-size:17px;">
                                    <i class="fa-solid fa-clock"></i>
                                </div>
                                <div>
                                    <h6 class="text-white mb-1">Administrative Review</h6>
                                    <p class="small text-secondary mb-0">All contact inquiries are stored and reviewed in the Admin Inbox.</p>
                                </div>
                            </div>

                            <div class="d-flex align-items-start gap-3">
                                <div class="service-icon-box mb-0" style="width:44px;height:44px;font-size:17px;">
                                    <i class="fa-solid fa-triangle-exclamation"></i>
                                </div>
                                <div>
                                    <h6 class="text-white mb-1">Financial Fraud Advisory</h6>
                                    <p class="small text-secondary mb-0">In active bank/UPI fraud, immediately alert your bank to freeze unauthorized transactions.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top border-secondary border-opacity-25">
                        <a href="<?php echo e(url($loggedInUser ? 'user/report-crime.php' : 'login.php')); ?>" class="btn-primary-custom w-100">
                            <i class="fa-solid fa-shield-halved"></i> Go to Crime Reporting
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="glass-card p-4 p-lg-5 h-100">
                    <h4 class="text-white mb-4">Send a Message</h4>

                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger cr-alert">
                            <ul class="mb-0 ps-3">
                                <?php foreach ($errors as $err): ?>
                                    <li><?php echo e($err); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?php echo e(url('contact.php')); ?>" class="needs-validation" novalidate>
                        <?php echo csrf_field(); ?>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="contactName" class="cr-form-label">Full Name</label>
                                <input type="text" id="contactName" name="name" class="form-control cr-input" value="<?php echo e($formData['name']); ?>" placeholder="Enter your name" required minlength="2" maxlength="120">
                            </div>
                            <div class="col-md-6">
                                <label for="contactEmail" class="cr-form-label">Email Address</label>
                                <input type="email" id="contactEmail" name="email" class="form-control cr-input" value="<?php echo e($formData['email']); ?>" placeholder="you@example.com" required maxlength="160">
                            </div>
                            <div class="col-12">
                                <label for="contactSubject" class="cr-form-label">Subject</label>
                                <input type="text" id="contactSubject" name="subject" class="form-control cr-input" value="<?php echo e($formData['subject']); ?>" placeholder="How can we help?" required minlength="3" maxlength="200">
                            </div>
                            <div class="col-12">
                                <label for="contactMessage" class="cr-form-label">Message</label>
                                <textarea id="contactMessage" name="message" rows="5" class="form-control cr-textarea" placeholder="Describe your query..." required minlength="10" maxlength="3000"><?php echo e($formData['message']); ?></textarea>
                            </div>
                            <div class="col-12 pt-2">
                                <button type="submit" class="btn-primary-custom px-4">
                                    <i class="fa-solid fa-paper-plane"></i> Send Message
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/public_footer.php'; ?>
