<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    exit('Akses ditolak.');
}

function kembaliDenganStatus($status) {
    header('Location: admin.php?paslon=' . rawurlencode($status));
    exit;
}

function simpanFoto($field) {
    if (!isset($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($_FILES[$field]['error'] !== UPLOAD_ERR_OK || $_FILES[$field]['size'] > 5 * 1024 * 1024) {
        throw new RuntimeException('Ukuran foto maksimal 5 MB dan unggahan harus berhasil.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($_FILES[$field]['tmp_name']);
    $extensi = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];
    if (!isset($extensi[$mime]) || getimagesize($_FILES[$field]['tmp_name']) === false) {
        throw new RuntimeException('Format foto harus JPG, PNG, atau WEBP.');
    }

    $direktori = __DIR__ . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'paslon';
    if (!is_dir($direktori) && !mkdir($direktori, 0755, true) && !is_dir($direktori)) {
        throw new RuntimeException('Folder penyimpanan foto tidak dapat dibuat.');
    }

    $namaFile = bin2hex(random_bytes(16)) . '.' . $extensi[$mime];
    if (!move_uploaded_file($_FILES[$field]['tmp_name'], $direktori . DIRECTORY_SEPARATOR . $namaFile)) {
        throw new RuntimeException('Foto gagal disimpan.');
    }
    return 'uploads/paslon/' . $namaFile;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: 0;
$nama = trim($_POST['name'] ?? '');
$slogan = trim($_POST['slogan'] ?? '');
$visi = trim($_POST['vision'] ?? '');
$misi = trim($_POST['mission'] ?? '');

if ($nama === '' || strlen($nama) > 100 || strlen($slogan) > 255) {
    kembaliDenganStatus('invalid');
}

$fotoDirektur = null;
$fotoWakil = null;
$fotoBaru = [];
try {
    $fotoDirektur = simpanFoto('director_photo');
    if ($fotoDirektur) $fotoBaru[] = $fotoDirektur;
    $fotoWakil = simpanFoto('deputy_photo');
    if ($fotoWakil) $fotoBaru[] = $fotoWakil;
    if ($id === 0 && (!$fotoDirektur || !$fotoWakil)) {
        throw new RuntimeException('Unggah kedua foto untuk paslon baru.');
    }

    if ($id > 0) {
        $cek = $conn->prepare('SELECT id, director_image, deputy_image FROM candidates WHERE id = ?');
        $cek->bind_param('i', $id);
        $cek->execute();
        $lama = $cek->get_result()->fetch_assoc();
        if (!$lama) {
            throw new RuntimeException('Paslon tidak ditemukan.');
        }
        $fotoDirektur = $fotoDirektur ?: $lama['director_image'];
        $fotoWakil = $fotoWakil ?: $lama['deputy_image'];

        $stmt = $conn->prepare('UPDATE candidates SET name = ?, slogan = ?, vision = ?, mission = ?, director_image = ?, deputy_image = ? WHERE id = ?');
        $stmt->bind_param('ssssssi', $nama, $slogan, $visi, $misi, $fotoDirektur, $fotoWakil, $id);
    } else {
        $stmt = $conn->prepare('INSERT INTO candidates (name, slogan, vision, mission, image, director_image, deputy_image, votes) VALUES (?, ?, ?, ?, ?, ?, ?, 0)');
        $stmt->bind_param('sssssss', $nama, $slogan, $visi, $misi, $fotoDirektur, $fotoDirektur, $fotoWakil);
    }

    if (!$stmt->execute()) {
        throw new RuntimeException('Data paslon tidak berhasil disimpan.');
    }
    kembaliDenganStatus('saved');
} catch (Throwable $error) {
    foreach ($fotoBaru as $path) {
        $fullPath = __DIR__ . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $path);
        if (is_file($fullPath)) {
            unlink($fullPath);
        }
    }
    kembaliDenganStatus('error');
}
