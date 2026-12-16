<?php
session_start();
include 'koneksi.php';

$is_ajax = strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest';
$respond = static function (int $status, array $payload) use ($is_ajax): void {
    if ($is_ajax) {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
        exit;
    }
    header('Location: voting.php?vote=' . ($status < 400 ? 'saved' : 'error'));
    exit;
};

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'user') {
    if ($is_ajax) {
        http_response_code(401);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'message' => 'Sesi login berakhir. Silakan masuk kembali.'], JSON_UNESCAPED_UNICODE);
        exit;
    }
    header('Location: login.php'); exit;
}

$candidate_id = filter_input(INPUT_POST, 'candidate_id', FILTER_VALIDATE_INT);
$user_id = (int)$_SESSION['user_id'];
if (!$candidate_id || (int)($_SESSION['has_voted'] ?? 0) === 1) {
    $respond(409, ['success' => false, 'message' => 'Pilihan tidak valid atau akun ini sudah memilih.']);
}

mysqli_begin_transaction($conn);
try {
    // Tabel ballots menjadi catatan utama; UNIQUE(user_id) mencegah satu akun memilih dua kali.
    $stmt_ballot = $conn->prepare('INSERT INTO ballots (user_id, candidate_id) VALUES (?, ?)');
    $stmt_ballot->bind_param('ii', $user_id, $candidate_id);
    if (!$stmt_ballot->execute()) {
        throw new RuntimeException('Ballot gagal dicatat.');
    }

    // Tandai satu akun sebagai sudah memilih; kondisi ini juga mencegah vote ganda.
    $stmt_user = $conn->prepare("UPDATE users SET has_voted = 1 WHERE id = ? AND role = 'user' AND has_voted = 0");
    $stmt_user->bind_param('i', $user_id);
    $stmt_user->execute();
    if ($stmt_user->affected_rows !== 1) {
        throw new RuntimeException('Akun ini sudah memilih atau tidak valid.');
    }

    $stmt_candidate = $conn->prepare('UPDATE candidates SET votes = COALESCE(votes, 0) + 1 WHERE id = ?');
    $stmt_candidate->bind_param('i', $candidate_id);
    $stmt_candidate->execute();
    if ($stmt_candidate->affected_rows !== 1) {
        throw new RuntimeException('Pasangan calon tidak ditemukan.');
    }

    if (!mysqli_commit($conn)) {
        throw new RuntimeException('Vote gagal disimpan.');
    }
    $_SESSION['has_voted'] = 1;
    $respond(200, ['success' => true, 'message' => 'Suara Anda berhasil direkam.']);
} catch (Throwable $error) {
    mysqli_rollback($conn);
    $respond(400, ['success' => false, 'message' => 'Suara gagal disimpan. Silakan coba lagi.']);
}
