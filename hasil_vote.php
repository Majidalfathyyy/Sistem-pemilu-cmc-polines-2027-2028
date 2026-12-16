<?php
session_start();
include 'koneksi.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

if (($_SESSION['role'] ?? '') !== 'admin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Akses ditolak.'], JSON_UNESCAPED_UNICODE);
    exit;
}

$query = mysqli_query($conn, "SELECT c.id, COUNT(b.user_id) AS votes
    FROM candidates c
    LEFT JOIN ballots b ON b.candidate_id = c.id
    GROUP BY c.id
    ORDER BY c.id ASC");

if (!$query) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Hasil belum dapat dimuat.'], JSON_UNESCAPED_UNICODE);
    exit;
}

$candidates = [];
$total = 0;
while ($row = mysqli_fetch_assoc($query)) {
    $votes = (int)$row['votes'];
    $total += $votes;
    $candidates[] = ['id' => (int)$row['id'], 'votes' => $votes];
}

echo json_encode(['success' => true, 'total' => $total, 'candidates' => $candidates], JSON_UNESCAPED_UNICODE);
