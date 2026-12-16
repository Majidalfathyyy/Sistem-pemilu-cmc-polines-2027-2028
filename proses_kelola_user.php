<?php
session_start();
include 'koneksi.php';

if (($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: login.php');
    exit;
}

function kembaliKeAdmin($status) {
    header('Location: admin.php?user=' . rawurlencode($status) . '#manajemen-pemilih');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    kembaliKeAdmin('invalid');
}

$action = $_POST['action'] ?? '';
$username = trim((string)($_POST['username'] ?? ''));
$password = (string)($_POST['password'] ?? '');

try {
if ($action === 'create') {
    if ($username === '' || strlen($username) > 100 || $password === '') {
        kembaliKeAdmin('invalid');
    }

    $check = $conn->prepare('SELECT id FROM users WHERE username = ? LIMIT 1');
    $check->bind_param('s', $username);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
        kembaliKeAdmin('duplicate');
    }

    $insert = $conn->prepare("INSERT INTO users (username, password, role, has_voted) VALUES (?, ?, 'user', 0)");
    $insert->bind_param('ss', $username, $password);
    kembaliKeAdmin($insert->execute() ? 'created' : ($insert->errno === 1062 ? 'duplicate' : 'error'));
}

if ($action === 'update') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if (!$id || $username === '' || strlen($username) > 100) {
        kembaliKeAdmin('invalid');
    }

    $check = $conn->prepare('SELECT id FROM users WHERE username = ? AND id <> ? LIMIT 1');
    $check->bind_param('si', $username, $id);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
        kembaliKeAdmin('duplicate');
    }

    if ($password !== '') {
        $update = $conn->prepare("UPDATE users SET username = ?, password = ? WHERE id = ? AND role = 'user'");
        $update->bind_param('ssi', $username, $password, $id);
    } else {
        $update = $conn->prepare("UPDATE users SET username = ? WHERE id = ? AND role = 'user'");
        $update->bind_param('si', $username, $id);
    }

    if (!$update->execute()) {
        kembaliKeAdmin($update->errno === 1062 ? 'duplicate' : 'error');
    }
    kembaliKeAdmin($update->affected_rows >= 0 ? 'updated' : 'error');
}

if ($action === 'delete') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if (!$id) {
        kembaliKeAdmin('invalid');
    }

    $check = $conn->prepare("SELECT u.has_voted, (SELECT COUNT(*) FROM ballots b WHERE b.user_id = u.id) AS ballot_count FROM users u WHERE u.id = ? AND u.role = 'user' LIMIT 1");
    $check->bind_param('i', $id);
    $check->execute();
    $pemilih = $check->get_result()->fetch_assoc();
    if (!$pemilih) {
        kembaliKeAdmin('invalid');
    }
    if ((int)$pemilih['has_voted'] === 1 || (int)$pemilih['ballot_count'] > 0) {
        kembaliKeAdmin('protected');
    }

    $delete = $conn->prepare("DELETE FROM users WHERE id = ? AND role = 'user' AND has_voted = 0");
    $delete->bind_param('i', $id);
    kembaliKeAdmin($delete->execute() && $delete->affected_rows === 1 ? 'deleted' : 'error');
}

kembaliKeAdmin('invalid');
} catch (Throwable $exception) {
    kembaliKeAdmin((int)$exception->getCode() === 1062 ? 'duplicate' : 'error');
}
