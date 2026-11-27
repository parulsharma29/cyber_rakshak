<?php
/**
 * CyberRakshak - Authenticated Evidence File Download Endpoint
 * Prevents direct public access and verifies ownership or admin privileges.
 */

require_once __DIR__ . '/includes/auth.php';

$conn = require_db_or_fail();
init_secure_session();

$evidenceId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($evidenceId <= 0) {
    http_response_code(400);
    exit('Invalid evidence request.');
}

$isAdmin = current_admin($conn) !== null;
$user = !$isAdmin ? current_user($conn) : null;

if (!$isAdmin && !$user) {
    http_response_code(403);
    exit('Authentication required.');
}

$stmt = $conn->prepare(
    'SELECT ce.*, c.user_id
     FROM complaint_evidence ce
     INNER JOIN complaints c ON c.id = ce.complaint_id
     WHERE ce.id = ?
     LIMIT 1'
);
$stmt->bind_param('i', $evidenceId);
$stmt->execute();
$evidence = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$evidence) {
    http_response_code(404);
    exit('Evidence record not found.');
}

if (!$isAdmin && (int)$evidence['user_id'] !== (int)$user['id']) {
    http_response_code(403);
    exit('You are not authorized to access this evidence.');
}

$safeStoredName = basename((string)$evidence['stored_name']);
$baseStorageDir = realpath(EVIDENCE_STORAGE_DIR);
$targetPath = $baseStorageDir ? realpath($baseStorageDir . DIRECTORY_SEPARATOR . $safeStoredName) : false;

if (
    !$baseStorageDir ||
    !$targetPath ||
    strpos($targetPath, $baseStorageDir . DIRECTORY_SEPARATOR) !== 0 ||
    !is_file($targetPath)
) {
    http_response_code(404);
    exit('Evidence file missing from secure storage.');
}

$downloadName = preg_replace('/[^A-Za-z0-9._-]/', '_', basename((string)$evidence['original_name']));
$mimeType = (string)$evidence['mime_type'];
$allowedMimes = ['image/jpeg', 'image/png', 'image/webp', 'application/pdf', 'text/plain'];
if (!in_array($mimeType, $allowedMimes, true)) {
    $mimeType = 'application/octet-stream';
}

header('X-Content-Type-Options: nosniff');
header('Content-Security-Policy: default-src \'none\'');
header('Cache-Control: private, no-store, max-age=0');
header('Content-Type: ' . $mimeType);
header('Content-Length: ' . filesize($targetPath));
header('Content-Disposition: attachment; filename="' . $downloadName . '"');

readfile($targetPath);
exit;
