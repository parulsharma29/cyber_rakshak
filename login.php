<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/branding.php';

init_secure_session();

$conn = db();
if ($conn instanceof mysqli && current_user($conn)) {
    redirect_to('user/dashboard.php');
}

$pageTitle = 'Citizen Login | CyberRakshak';
$activePage = 'login';
$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = require_db_or_fail();

    if (!verify_csrf_token()) {
        $errors[] = 'Security validation failed. Please refresh and try again.';
    } else {
        $email = clean_input($_POST['email'] ?? '');
        $password = (string)($_POST['password'] ?? '');

        if (!is_valid_email($email) || $password === '') {
            $errors[] = 'Please enter both a valid email address and your password.';
        } else {
            $stmt = $conn->prepare('SELECT id, fullname, email, password, status FROM users WHERE email = ? LIMIT 1');
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $userRow = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if (!$userRow || !password_verify($password, $userRow['password'])) {
                $errors[] = 'Invalid email address or password.';
            } elseif ($userRow['status'] !== 'active') {
                $errors[] = 'Your account has been suspended. Please contact the administrator.';
            } else {
                login_user($userRow);
                set_flash('success', 'Welcome back, ' . $userRow['fullname'] . '!');
                redirect_to('user/dashboard.php');
            }
        }
    }
}

require_once __DIR__ . '/includes/public_header.php';
?>

<section class="auth-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-5">
                <div class="glass-card p-4 p-md-5">
                    <div class="text-center mb-4">
                        <div class="service-icon-box mx-auto mb-3">
                            <i class="fa-solid fa-right-to-bracket"></i>
                        </div>
                        <h2 class="section-heading fs-2 mb-1">Citizen <span>Login</span></h2>
                        <p class="small text-secondary mb-0">Access your CyberRakshak dashboard to report &amp; track cyber crimes.</p>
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

                    <form method="POST" action="<?php echo e(url('login.php')); ?>" class="needs-validation" novalidate>
                        <?php echo csrf_field(); ?>

                        <div class="mb-3">
                            <label for="loginEmail" class="cr-form-label">Email Address</label>
                            <input type="email" id="loginEmail" name="email" class="form-control cr-input" value="<?php echo e($email); ?>" placeholder="you@example.com" required autocomplete="email">
                        </div>

                        <div class="mb-4">
                            <label for="loginPassword" class="cr-form-label">Password</label>
                            <div class="input-group">
                                <input type="password" id="loginPassword" name="password" class="form-control cr-input" placeholder="Enter your password" required autocomplete="current-password">
                                <button class="btn cr-input-group-btn toggle-password" type="button" data-target="#loginPassword" aria-label="Show password">
                                    <i class="fa-regular fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn-primary-custom w-100 py-3">
                            <i class="fa-solid fa-shield-halved"></i> Sign In to Portal
                        </button>
                    </form>

                    <div class="text-center mt-4 pt-3 border-top border-secondary border-opacity-25">
                        <p class="small text-secondary mb-2">
                            Don't have an account?
                            <a href="<?php echo e(url('register.php')); ?>" class="text-info text-decoration-none fw-semibold">Register Here</a>
                        </p>
                        <p class="xsmall text-secondary mb-0">
                            Authorized investigator?
                            <a href="<?php echo e(url('admin/login.php')); ?>" class="text-light text-decoration-none">Admin Console Login</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/public_footer.php'; ?>
