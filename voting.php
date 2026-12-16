<?php
session_start();
include 'koneksi.php';
// Cek sesi login
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'user'){ header("Location: login.php"); exit; }

// Baca status terbaru dari database agar reset admin tidak tertahan oleh session lama.
$status_user = $conn->prepare("SELECT has_voted FROM users WHERE id = ? AND role = 'user'");
$id_user = (int)($_SESSION['user_id'] ?? 0);
$status_user->bind_param('i', $id_user);
$status_user->execute();
$data_status_user = $status_user->get_result()->fetch_assoc();
if (!$data_status_user) { header("Location: logout.php"); exit; }
$_SESSION['has_voted'] = (int)$data_status_user['has_voted'];

// Ambil data kandidat
$kandidat_query = mysqli_query($conn, "SELECT * FROM candidates ORDER BY id ASC");
$kandidat = [];
while($row = mysqli_fetch_assoc($kandidat_query)) {
    $kandidat[] = $row;
}
$foto_paslon = [
    ['img/Paslon1-cowok.png', 'img/Paslon1-cewe.jpeg'],
    ['img/Paslon2-cowo.jpeg', 'img/Paslon2-cewe.jpeg']
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bilik Suara Digital - Pemilu</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: { navy: '#1A2B4C', accentBlue: '#1D4ED8' }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .fade-in { animation: fadeIn 0.4s ease-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="bg-slate-50 pb-10 antialiased">

<!-- Header Bilik Suara -->
<header class="bg-white/95 shadow-sm border-b border-blue-100 sticky top-0 z-40 backdrop-blur">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gradient-to-br from-blue-700 to-blue-950 text-white flex items-center justify-center rounded-xl shadow-sm">
                    <i class="fa-solid fa-check-to-slot text-lg"></i>
                </div>
                <div>
                    <h1 class="text-sm font-bold text-navy leading-tight">Pemilihan Direktur &amp; Wakil Direktur</h1>
                    <p class="text-[10px] text-gray-500 font-medium">Periode 2027/2028</p>
                </div>
            </div>
            
            <div class="flex items-center gap-4">
                <div class="hidden md:flex items-center gap-2 bg-blue-50 px-3 py-1.5 rounded-full border border-blue-100">
                    <i class="fa-regular fa-user text-navy text-xs"></i>
                    <span class="text-xs font-semibold text-navy">Pemilih: <?= htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') ?></span>
                </div>
                <a href="logout.php" class="text-blue-800 hover:text-blue-950 text-sm font-bold transition flex items-center gap-2">
                    <i class="fa-solid fa-right-from-bracket"></i> Keluar
                </a>
            </div>
        </div>
    </div>
</header>

<main class="max-w-6xl mx-auto px-4 py-7 md:py-8 fade-in">
    <?php if($_SESSION['has_voted'] == 0): ?>
        <div class="text-sm text-slate-500 mb-6"><span class="text-blue-900 font-medium">Beranda</span><span class="mx-2">&rsaquo;</span>Voting<span class="mx-2">&rsaquo;</span><span class="text-slate-800">Direktur dan Wakil Direktur</span></div>
        <div class="text-center mb-8 md:mb-9">
            <p class="text-xs font-bold tracking-[0.2em] uppercase text-blue-700 mb-2">Pemilihan 2027/2028</p>
            <h2 class="text-2xl md:text-4xl font-black tracking-tight text-slate-950 mb-3">PEMILIHAN DIREKTUR &amp; WAKIL DIREKTUR</h2>
            <p class="text-slate-600 text-sm md:text-base">Gunakan hak suara Anda hari ini. Pilihan Anda menentukan arah organisasi ke depan.</p>
        </div>

        <!-- Kartu Pemilihan -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-7">
            <?php foreach($kandidat as $index => $k): ?>
            <?php
                $foto_direktur = !empty($k['director_image']) ? $k['director_image'] : ($foto_paslon[$index][0] ?? ($k['image'] ?? ''));
                $foto_wakil = !empty($k['deputy_image']) ? $k['deputy_image'] : ($foto_paslon[$index][1] ?? ($k['image'] ?? ''));
                $nama_paslon = htmlspecialchars($k['name'], ENT_QUOTES, 'UTF-8');
                $foto_modal = htmlspecialchars($foto_direktur, ENT_QUOTES, 'UTF-8');
            ?>
            <article class="relative rounded-2xl border border-slate-200 bg-white p-5 md:p-6 shadow-[0_8px_24px_rgba(15,23,42,0.08)] transition duration-300 hover:-translate-y-1 hover:border-blue-200 hover:shadow-[0_16px_32px_rgba(15,23,42,0.13)]">
                <div class="absolute -top-3 right-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-600 to-blue-950 text-2xl font-black text-white shadow-lg ring-4 ring-white">
                    <?= str_pad((string)($index + 1), 2, '0', STR_PAD_LEFT) ?>
                </div>
                <p class="text-xs font-bold tracking-[0.16em] text-blue-700">PASANGAN CALON <?= str_pad((string)($index + 1), 2, '0', STR_PAD_LEFT) ?></p>
                <h3 class="pr-16 mt-1 text-lg md:text-xl font-extrabold tracking-tight text-slate-950"><?= $nama_paslon ?></h3>
                <div class="mt-5 grid grid-cols-2 gap-3 md:gap-4">
                    <div class="min-w-0 text-center">
                        <div class="aspect-[4/4.4] overflow-hidden rounded-xl bg-slate-100 shadow-md ring-1 ring-slate-200">
                            <img src="<?= htmlspecialchars($foto_direktur, ENT_QUOTES, 'UTF-8') ?>" alt="Foto calon direktur pasangan <?= $index + 1 ?>" class="h-full w-full object-cover object-top transition duration-500 hover:scale-105">
                        </div>
                        <p class="mt-3 text-[11px] md:text-xs font-semibold uppercase tracking-wide text-slate-600">Calon Direktur</p>
                    </div>
                    <div class="min-w-0 text-center">
                        <div class="aspect-[4/4.4] overflow-hidden rounded-xl bg-slate-100 shadow-md ring-1 ring-slate-200">
                            <img src="<?= htmlspecialchars($foto_wakil, ENT_QUOTES, 'UTF-8') ?>" alt="Foto calon wakil direktur pasangan <?= $index + 1 ?>" class="h-full w-full object-cover object-top transition duration-500 hover:scale-105">
                        </div>
                        <p class="mt-3 text-[11px] md:text-xs font-semibold uppercase tracking-wide text-slate-600">Calon Wakil Direktur</p>
                    </div>
                </div>
                <?php if (!empty($k['slogan']) || !empty($k['vision']) || !empty($k['mission'])): ?>
                <details class="mt-4 rounded-xl border border-blue-100 bg-blue-50/60 p-4 text-left">
                    <summary class="cursor-pointer text-sm font-bold text-blue-950">Lihat visi, misi &amp; program</summary>
                    <?php if (!empty($k['slogan'])): ?><p class="mt-3 text-sm font-semibold italic text-blue-800"><?= htmlspecialchars($k['slogan'], ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
                    <?php if (!empty($k['vision'])): ?><div class="mt-3"><h4 class="text-xs font-bold uppercase tracking-wide text-slate-700">Visi</h4><p class="mt-1 whitespace-pre-line text-sm leading-relaxed text-slate-600"><?= htmlspecialchars($k['vision'], ENT_QUOTES, 'UTF-8') ?></p></div><?php endif; ?>
                    <?php if (!empty($k['mission'])): ?><div class="mt-3"><h4 class="text-xs font-bold uppercase tracking-wide text-slate-700">Misi</h4><p class="mt-1 whitespace-pre-line text-sm leading-relaxed text-slate-600"><?= htmlspecialchars($k['mission'], ENT_QUOTES, 'UTF-8') ?></p></div><?php endif; ?>
                </details>
                <?php endif; ?>
                <button type="button" onclick="selectCandidate(<?= (int)$k['id'] ?>, <?= htmlspecialchars(json_encode($k['name'], JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($foto_modal, JSON_HEX_APOS | JSON_HEX_QUOT), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($foto_wakil, JSON_HEX_APOS | JSON_HEX_QUOT), ENT_QUOTES, 'UTF-8') ?>)" class="mt-5 w-full rounded-xl bg-gradient-to-r from-blue-800 to-blue-950 py-3.5 font-bold uppercase tracking-wide text-white shadow-md transition hover:from-blue-700 hover:to-blue-900 hover:shadow-lg focus:outline-none focus:ring-4 focus:ring-blue-200">
                    <i class="fa-solid fa-check-to-slot mr-2"></i>Vote Pasangan Ini
                </button>
            </article>
            <?php endforeach; ?>
        </div>
        <p class="mt-7 text-center text-sm font-semibold text-slate-600">Satu Suara, Satu Perubahan</p>

    <?php else: ?>
        <!-- Halaman Sukses Voting -->
        <div class="max-w-2xl mx-auto text-center bg-white p-10 md:p-16 rounded-3xl shadow-sm border border-gray-100 mt-10">
            <div class="w-24 h-24 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-6 shadow-sm">
                <i class="fa-solid fa-check-double text-5xl"></i>
            </div>
            <h2 class="text-3xl md:text-4xl font-black text-navy mb-4">Terima Kasih!</h2>
            <p class="text-gray-600 text-lg mb-8 leading-relaxed">Suara Anda telah berhasil direkam secara aman ke dalam sistem database. Partisipasi Anda sangat berarti bagi kemajuan kita bersama.</p>
            <a href="logout.php" class="inline-block bg-blue-950 hover:bg-blue-800 text-white font-semibold px-8 py-4 rounded-xl transition shadow-md hover:shadow-lg transform hover:-translate-y-1">
                <i class="fa-solid fa-house mr-2"></i> Kembali ke Beranda Publik
            </a>
        </div>
    <?php endif; ?>
</main>

<!-- ================= MODAL KONFIRMASI & VERIFIKASI ================= -->
<div id="confirmation-modal" class="fixed inset-0 bg-gray-900 bg-opacity-70 z-50 hidden flex items-center justify-center overflow-y-auto p-4 backdrop-blur-sm transition-opacity">
    <div class="my-auto max-h-[calc(100vh-2rem)] w-full max-w-lg overflow-y-auto overscroll-contain rounded-3xl bg-white p-6 text-center shadow-2xl transform transition-all scale-100 md:p-8">
        
        <h3 class="text-2xl font-black text-navy mb-2">Verifikasi Pilihan</h3>
        <p class="text-gray-500 text-sm mb-5">Silakan periksa kembali dan konfirmasi pilihan Anda.</p>
        
        <!-- Preview Foto & Nama Pilihan -->
        <div class="bg-gray-50 border border-gray-200 rounded-2xl p-5 mb-6 flex flex-col items-center shadow-inner">
            <p class="text-xs text-gray-500 uppercase tracking-widest font-bold mb-3">Anda Akan Memilih:</p>
            <div class="grid w-full max-w-sm grid-cols-2 gap-4 mb-4">
                <div class="text-center">
                    <div class="aspect-square overflow-hidden rounded-full border-4 border-white shadow-md ring-2 ring-blue-800">
                        <img id="modal-director-img" src="" alt="Foto calon direktur" class="h-full w-full object-cover object-top">
                    </div>
                    <p class="mt-2 text-[10px] font-bold uppercase tracking-wide text-slate-500">Calon Direktur</p>
                </div>
                <div class="text-center">
                    <div class="aspect-square overflow-hidden rounded-full border-4 border-white shadow-md ring-2 ring-blue-800">
                        <img id="modal-deputy-img" src="" alt="Foto calon wakil direktur" class="h-full w-full object-cover object-top">
                    </div>
                    <p class="mt-2 text-[10px] font-bold uppercase tracking-wide text-slate-500">Calon Wakil Direktur</p>
                </div>
            </div>
            <p id="modal-candidate-name" class="text-xl md:text-2xl font-bold text-navy text-center">Nama Kandidat</p>
        </div>

        <!-- Checkbox Verifikasi Bertahap -->
        <div class="text-left bg-blue-50/70 p-4 rounded-xl border border-blue-100 mb-6 space-y-3">
            <p class="text-xs font-bold text-navy mb-2 border-b border-blue-200 pb-2">Mohon centang pernyataan berikut:</p>
            
            <label class="flex items-start gap-3 cursor-pointer group">
                <input type="checkbox" id="check1" onchange="validateCheckboxes()" class="mt-1 w-4 h-4 text-blue-800 rounded border-gray-300 focus:ring-blue-700 cursor-pointer">
                <span class="text-sm text-gray-700 font-medium group-hover:text-navy transition">Apakah keputusan ini Anda buat secara <b>sadar, rahasia, dan tanpa paksaan</b>?</span>
            </label>
            
            <label class="flex items-start gap-3 cursor-pointer group">
                <input type="checkbox" id="check2" onchange="validateCheckboxes()" class="mt-1 w-4 h-4 text-navy rounded border-gray-300 focus:ring-navy cursor-pointer">
                <span class="text-sm text-blue-800 font-semibold group-hover:text-blue-950 transition">Saya mengerti bahwa suara yang disubmit <b>permanen dan tidak dapat diubah</b>.</span>
            </label>
        </div>

        <!-- Form Submit -->
        <form id="vote-form" action="proses_vote.php" method="POST">
            <input type="hidden" name="candidate_id" id="form_candidate_id">
            <p id="vote-error" class="mb-3 hidden rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-700" role="alert"></p>
            <div class="flex gap-3 mt-4">
                <button type="button" onclick="closeModal()" class="w-full bg-white border-2 border-gray-200 text-gray-700 font-bold py-3.5 rounded-xl hover:bg-gray-50 hover:border-gray-300 transition-all">
                    Batal
                </button>
                
                <!-- Tombol aktif setelah kedua pernyataan dicentang -->
                <button type="submit" id="btn-submit" disabled class="w-full bg-gray-300 text-gray-500 font-bold py-3.5 rounded-xl cursor-not-allowed transition-all duration-300 flex justify-center items-center gap-2">
                    <i class="fa-solid fa-lock" id="btn-icon"></i> Ya, Yakin
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    $('#vote-form').on('submit', function (event) {
        event.preventDefault();
        const $form = $(this);
        const $submit = $('#btn-submit');
        const originalLabel = $submit.html();
        $('#vote-error').addClass('hidden').text('');
        $submit.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin"></i> Menyimpan suara...');

        $.ajax({
            url: $form.attr('action'),
            method: 'POST',
            data: $form.serialize(),
            dataType: 'json'
        }).done(function (response) {
            if (!response.success) {
                $('#vote-error').removeClass('hidden').text(response.message || 'Suara gagal disimpan.');
                $submit.prop('disabled', false).html(originalLabel);
                return;
            }
            document.body.style.overflow = 'auto';
            $('#confirmation-modal').addClass('hidden');
            $('main').html(`
                <div class="max-w-2xl mx-auto text-center bg-white p-10 md:p-16 rounded-3xl shadow-sm border border-gray-100 mt-10">
                    <div class="w-24 h-24 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-6 shadow-sm"><i class="fa-solid fa-check-double text-5xl"></i></div>
                    <h2 class="text-3xl md:text-4xl font-black text-navy mb-4">Terima Kasih!</h2>
                    <p class="text-gray-600 text-lg mb-8 leading-relaxed">Suara Anda telah berhasil direkam secara aman ke dalam sistem database. Partisipasi Anda sangat berarti bagi kemajuan kita bersama.</p>
                    <a href="logout.php" class="inline-block bg-blue-950 hover:bg-blue-800 text-white font-semibold px-8 py-4 rounded-xl transition shadow-md hover:shadow-lg"><i class="fa-solid fa-house mr-2"></i> Kembali ke Beranda Publik</a>
                </div>`);
        }).fail(function (xhr) {
            const message = xhr.responseJSON?.message || 'Terjadi kendala saat menyimpan suara. Periksa koneksi lalu coba lagi.';
            $('#vote-error').removeClass('hidden').text(message);
            $submit.prop('disabled', false).html(originalLabel);
        });
    });

    // Fungsi dipanggil saat kartu diclik
    function selectCandidate(id, name, director_image_url, deputy_image_url) {
        // Set nama dan ID
        document.getElementById('modal-candidate-name').innerText = name;
        document.getElementById('form_candidate_id').value = id;
        $('#vote-error').addClass('hidden').text('');
        
        // Tampilkan foto kedua calon dari pasangan yang dipilih
        document.getElementById('modal-director-img').src = director_image_url;
        document.getElementById('modal-deputy-img').src = deputy_image_url;
        
        // Reset checkbox & tombol setiap modal dibuka
        document.getElementById('check1').checked = false;
        document.getElementById('check2').checked = false;
        validateCheckboxes();
        
        // Tampilkan Modal
        document.getElementById('confirmation-modal').classList.remove('hidden');
        document.body.style.overflow = 'hidden'; // Kunci scroll background
    }

    // Fungsi untuk menutup modal
    function closeModal() {
        document.getElementById('confirmation-modal').classList.add('hidden');
        document.body.style.overflow = 'auto'; // Buka kunci scroll
    }

    // Fungsi Validasi Checkbox (Mengunci / Membuka Tombol Submit)
    function validateCheckboxes() {
        const check1 = document.getElementById('check1').checked;
        const check2 = document.getElementById('check2').checked;
        const btnSubmit = document.getElementById('btn-submit');
        const btnIcon = document.getElementById('btn-icon');

        if (check1 && check2) {
            // Jika kedua pernyataan dicentang, buka tombol submit.
            btnSubmit.disabled = false;
            btnSubmit.className = "w-full bg-blue-900 hover:bg-blue-800 text-white font-bold py-3.5 rounded-xl transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-0.5 flex justify-center items-center gap-2";
            btnIcon.className = "fa-solid fa-lock-open";
        } else {
            // Jika belum -> KUNCI TOMBOL
            btnSubmit.disabled = true;
            btnSubmit.className = "w-full bg-gray-300 text-gray-500 font-bold py-3.5 rounded-xl cursor-not-allowed transition-all duration-300 flex justify-center items-center gap-2";
            btnIcon.className = "fa-solid fa-lock";
        }
    }
</script>
</body>
</html>
