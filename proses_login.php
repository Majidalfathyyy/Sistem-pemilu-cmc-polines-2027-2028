<?php
session_start();
require_once 'koneksi.php';

function gagalLogin(): void
{
    echo "<script>alert('Username atau Password salah!'); window.location='login.php';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$username = $_POST['username'] ?? null;
$password = $_POST['password'] ?? null;

if (!is_string($username) || !is_string($password)) {
    gagalLogin();
}

$username = trim($username);
if ($username === '' || strlen($username) > 100 || $password === '') {
    gagalLogin();
}

try {
    // Nilai username dikirim sebagai parameter terpisah, tidak digabungkan ke SQL.
    $statement = $conn->prepare(
        'SELECT id, username, password, role, has_voted FROM users WHERE username = ? LIMIT 1'
    );
    $statement->bind_param('s', $username);
    $statement->execute();
    $statement->bind_result($userId, $dbUsername, $dbPassword, $role, $hasVoted);
    $found = $statement->fetch();
    $statement->close();
} catch (Throwable $exception) {
    error_log('Login query failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('Login sedang tidak tersedia. Silakan coba lagi.');
}

// Password saat ini mengikuti format yang sudah tersimpan di database.
if (!$found || !hash_equals((string)$dbPassword, $password) || !in_array($role, ['admin', 'user'], true)) {
    gagalLogin();
}

session_regenerate_id(true);
$_SESSION['user_id'] = (int)$userId;
$_SESSION['username'] = $dbUsername;
$_SESSION['role'] = $role;
$_SESSION['has_voted'] = (int)$hasVoted;

header('Location: ' . ($role === 'admin' ? 'admin.php' : 'voting.php'));
exit;
?>
