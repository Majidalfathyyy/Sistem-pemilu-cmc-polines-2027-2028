<?php
// Endpoint lama dipertahankan sebagai alias ke handler manajemen pemilih yang aman.
$_POST['action'] = 'create';
require __DIR__ . '/proses_kelola_user.php';
