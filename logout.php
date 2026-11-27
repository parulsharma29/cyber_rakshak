<?php
require_once __DIR__ . '/includes/auth.php';

logout_user();
init_secure_session();
set_flash('info', 'You have been securely logged out.');
redirect_to('login.php');
