<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/branding.php';

init_secure_session();

$conn = db();
if ($conn instanceof mysqli && current_user($conn)) {
    redirect_to('user/dashboard.php');
}

$pageTitle = 'Create Citizen Account | CyberRakshak';
$activePage = 'register';
$errors = [];
$formData = [
    'fullname' => '',
    'email' => '',
    'phone' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = require_db_or_fail();

    if (!verify_csrf_token()) {
        $errors[] = 'Security validation failed. Please refresh the page and try again.';
    } else {
        $formData['fullname'] = clean_input($_POST['fullname'] ?? '');
        $formData['email'] = clean_input($_POST['email'] ?? '');
        $formData['phone'] = clean_input($_POST['phone'] ?? '');
        $password = (string)($_POST['password'] ?? '');
        $confirmPassword = (string)($_POST['confirm_password'] ?? '');

        if (strlen($formData['fullname']) < 2 || strlen($formData['fullname']) > 120) {
            $errors[] = 'Full name must be between 2 and 120 characters.';
        }
        if (!is_valid_email($formData['email'])) {
            $errors[] = 'Please enter a valid email address.';
        }
        if ($formData['phone'] !== '' && !is_valid_phone($formData['phone'])) {
            $errors[] = 'Please enter a valid phone number (7 to 15 digits).';
        }
        if ($pwdErr = validate_password_strength($password)) {
            $errors[] = $pwdErr;
        }
        if ($password !== $confirmPassword) {
            $errors[] = 'Password and confirmation password do not match.';
        }

        if (empty($errors)) {
            // Check duplicate email using prepared statement
            $checkStmt = $conn->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
            $checkStmt->bind_param('s', $formData['email']);
            $checkStmt->execute();
            $exists = $checkStmt->get_result()->num_rows > 0;
            $checkStmt->close();

            if ($exists) {
                $errors[] = 'An account with this email address already exists.';
            } else {
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                $phoneParam = $formData['phone'] !== '' ? $formData['phone'] : null;

                $insertStmt = $conn->prepare(
                    'INSERT INTO users (fullname, email, phone, password) VALUES (?, ?, ?, ?)'
                );
                $insertStmt->bind_param(
                    'ssss',
                    $formData['fullname'],
                    $formData['email'],
                    $phoneParam,
                    $passwordHash
                );
                $insertStmt->execute();
                $newUserId = (int)$conn->insert_id;
                $insertStmt->close();

                // Welcome notification
                create_notification(
                    $conn,
                    $newUserId,
                    'Welcome to CyberRakshak',
                    'Your citizen account is active. You can now submit cyber crime reports and track their progress securely.',
                    'system'
                );

                set_flash('success', 'Registration successful! You can now log in to your CyberRakshak account.');
                redirect_to('login.php');
            }
        }
    }
}

require_once __DIR__ . '/includes/public_header.php';
?>

<section class="auth-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-9 col-lg-6">
                <div class="glass-card p-4 p-md-5">
                    <div class="text-center mb-4">
                        <div class="service-icon-box mx-auto mb-3">
                            <i class="fa-solid fa-user-shield"></i>
                        </div>
                        <h2 class="section-heading fs-2 mb-1">Create <span>Citizen Account</span></h2>
                        <p class="small text-secondary mb-0">Join CyberRakshak to report cyber incidents securely.</p>
                    </div>

                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger cr-alert">
                            <ul class="mb-0 ps-3">
                                <?php foreach ($errors as $err): ?>
                                    <li><?php echo e($err); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?php echo e(url('register.php')); ?>" class="needs-validation" novalidate>
                        <?php echo csrf_field(); ?>

                        <div class="mb-3">
                            <label for="regName" class="cr-form-label">Full Name</label>
                            <input type="text" id="regName" name="fullname" class="form-control cr-input" value="<?php echo e($formData['fullname']); ?>" placeholder="Enter your full name" required minlength="2" maxlength="120">
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-7">
                                <label for="regEmail" class="cr-form-label">Email Address</label>
                                <input type="email" id="regEmail" name="email" class="form-control cr-input" value="<?php echo e($formData['email']); ?>" placeholder="you@example.com" required maxlength="160">
                            </div>
                            <div class="col-md-5">
                                <label for="regPhone" class="cr-form-label">Phone (Optional)</label>
                                <input type="tel" id="regPhone" name="phone" class="form-control cr-input" value="<?php echo e($formData['phone']); ?>" placeholder="+91 9876543210" maxlength="25">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="regPassword" class="cr-form-label">Password</label>
                            <div class="input-group">
                                <input type="password" id="regPassword" name="password" class="form-control cr-input" placeholder="Minimum 8 chars, letter &amp; number" required minlength="8" autocomplete="new-password">
                                <button class="btn cr-input-group-btn toggle-password" type="button" data-target="#regPassword" aria-label="Show password">
                                    <i class="fa-regular fa-eye"></i>
                                </button>
                            </div>
                            <div class="xsmall text-secondary mt-1" id="passwordStrengthHint">Use at least 8 characters including letters and numbers.</div>
                        </div>

                        <div class="mb-4">
                            <label for="regConfirmPassword" class="cr-form-label">Confirm Password</label>
                            <div class="input-group">
                                <input type="password" id="regConfirmPassword" name="confirm_password" class="form-control cr-input" placeholder="Re-enter your password" required minlength="8" autocomplete="new-password">
                                <button class="btn cr-input-group-btn toggle-password" type="button" data-target="#regConfirmPassword" aria-label="Show password">
                                    <i class="fa-regular fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" name="register" class="btn-primary-custom w-100 py-3">
                            <i class="fa-solid fa-user-plus"></i> Create Secure Account
                        </button>
                    </form>

                    <div class="text-center mt-4 pt-3 border-top border-secondary border-opacity-25">
                        <p class="small text-secondary mb-0">
                            Already registered?
                            <a href="<?php echo e(url('login.php')); ?>" class="text-info text-decoration-none fw-semibold">Login Here</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/public_footer.php'; ?>
