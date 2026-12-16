<?php
session_start();
include 'koneksi.php';
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){ header("Location: index.php"); exit; }

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Ambil data kandidat dan total pemilih dari database
$q = mysqli_query($conn, "SELECT c.*, COALESCE(b.ballot_count, 0) AS ballot_count FROM candidates c LEFT JOIN (SELECT candidate_id, COUNT(*) AS ballot_count FROM ballots GROUP BY candidate_id) b ON b.candidate_id = c.id ORDER BY c.id ASC");
$kandidat = [];
$total_suara = 0;
while($row = mysqli_fetch_assoc($q)) {
    $kandidat[] = $row;
    $total_suara += (int)$row['ballot_count'];
}

// Admin bukan pemilih; data ini dipakai sebagai denominator tingkat partisipasi.
$q_users = mysqli_query($conn, "SELECT COUNT(*) as total_users FROM users WHERE role='user'");
$total_pemilih = (int)mysqli_fetch_assoc($q_users)['total_users'];
$q_daftar_pemilih = mysqli_query($conn, "SELECT id, username, has_voted FROM users WHERE role='user' ORDER BY id DESC");
$daftar_pemilih = [];
while ($q_daftar_pemilih && $pemilih = mysqli_fetch_assoc($q_daftar_pemilih)) {
    $daftar_pemilih[] = $pemilih;
}
$status_paslon = $_GET['paslon'] ?? '';
$status_user = $_GET['user'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Pemilihan</title>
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
                    colors: {
                        navy: '#1A2B4C',
                        accentRed: '#C62828',
                        lightGray: '#F8F9FA'
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #F8F9FA; }
        .fade-in { animation: fadeIn 0.4s ease-in-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        #admin-layout { transition: grid-template-columns 420ms cubic-bezier(0.22, 1, 0.36, 1), column-gap 420ms cubic-bezier(0.22, 1, 0.36, 1), row-gap 420ms cubic-bezier(0.22, 1, 0.36, 1); }
        #admin-sidebar { min-width: 0; overflow: hidden; transition: opacity 260ms ease, transform 420ms cubic-bezier(0.22, 1, 0.36, 1), padding 420ms ease, border-width 420ms ease; }
        #admin-panel-results, #admin-panel-candidates, #admin-panel-vision, #admin-panel-users { animation: adminPanelEnter 360ms cubic-bezier(0.22, 1, 0.36, 1); }
        @keyframes adminPanelEnter { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
        @media (min-width: 1024px) {
            #admin-layout.sidebar-hidden { grid-template-columns: 0 minmax(0, 1fr); column-gap: 0; }
            #admin-layout.sidebar-hidden #admin-sidebar { opacity: 0; transform: translateX(-16px); padding: 0; border-width: 0; pointer-events: none; }
        }
        @media (max-width: 1023px) {
            #admin-layout.sidebar-hidden { grid-template-rows: 0 minmax(0, 1fr); row-gap: 0; }
            #admin-layout.sidebar-hidden #admin-sidebar { opacity: 0; transform: translateY(-10px); padding: 0; border-width: 0; pointer-events: none; }
        }
    </style>
</head>
<body class="text-gray-800 antialiased">

    <!-- Navbar Admin -->
    <header class="bg-white sticky top-0 z-50 border-b border-gray-200 shadow-sm">
        <div class="mx-auto max-w-[1600px] px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center gap-3">
                    <button id="toggle-admin-sidebar" type="button" aria-label="Sembunyikan menu" aria-expanded="true" class="flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-navy transition-all duration-300 hover:bg-blue-50" title="Tampilkan atau sembunyikan menu">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <div>
                        <h1 class="text-sm font-bold text-navy leading-tight">Admin Control Panel</h1>
                        <p class="text-[10px] text-gray-500 font-medium">Pemilihan 2027/2028</p>
                    </div>
                </div>
                <a href="logout.php" class="bg-red-50 text-accentRed hover:bg-red-100 border border-red-100 hover:border-red-200 px-4 py-2 rounded-xl text-sm font-semibold transition flex items-center gap-2">
                    <i class="fa-solid fa-power-off"></i> <span class="hidden sm:inline">Keluar</span>
                </a>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-[1600px] px-4 py-6 pb-20 sm:px-6 lg:px-8">
        <?php $panelAwal = $status_user !== '' ? 'admin-panel-users' : ($status_paslon !== '' ? 'admin-panel-vision' : 'admin-panel-results'); ?>
        <div id="admin-layout" class="grid grid-cols-1 items-start gap-6 lg:grid-cols-[250px_minmax(0,1fr)]">
            <aside id="admin-sidebar" class="rounded-3xl border border-slate-200 bg-white p-4 shadow-sm lg:sticky lg:top-24">
                <div class="mb-5 flex items-center gap-3 px-2 py-2">
                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white p-1 shadow-sm ring-1 ring-blue-100"><img src="img/logoCMC.png" alt="Logo CMC" class="h-full w-full object-contain"></div>
                    <div><p class="font-bold text-slate-900">Menu Admin</p><p class="text-xs text-slate-500">Panel pengelolaan</p></div>
                </div>
                <nav class="flex gap-2 overflow-x-auto lg:flex-col lg:overflow-visible" aria-label="Menu admin">
                    <button type="button" data-admin-panel="admin-panel-results" data-title="Hasil Pemilihan" data-description="Pantau dan hitung suara dari ballot yang tersimpan." class="admin-nav flex shrink-0 items-center gap-3 rounded-xl bg-blue-950 px-3.5 py-3 text-left text-sm font-semibold text-white transition lg:w-full"><i class="fa-solid fa-chart-column w-5 text-center"></i><span>Hasil Pemilihan</span></button>
                    <button type="button" data-admin-panel="admin-panel-candidates" data-title="Tambah Paslon" data-description="Tambahkan pasangan calon beserta foto dan informasi awalnya." class="admin-nav flex shrink-0 items-center gap-3 rounded-xl px-3.5 py-3 text-left text-sm font-semibold text-slate-600 transition hover:bg-blue-50 hover:text-blue-950 lg:w-full"><i class="fa-solid fa-user-plus w-5 text-center"></i><span>Tambah Paslon</span></button>
                    <button type="button" data-admin-panel="admin-panel-vision" data-title="Manajemen Visi & Misi Paslon" data-description="Perbarui nama, visi, misi, slogan, dan foto pasangan calon." class="admin-nav flex shrink-0 items-center gap-3 rounded-xl px-3.5 py-3 text-left text-sm font-semibold text-slate-600 transition hover:bg-blue-50 hover:text-blue-950 lg:w-full"><i class="fa-solid fa-bullseye w-5 text-center"></i><span>Manajemen Visi &amp; Misi</span></button>
                    <button type="button" data-admin-panel="admin-panel-users" data-title="Manajemen User" data-description="Kelola akun pemilih dan pantau status partisipasinya." class="admin-nav flex shrink-0 items-center gap-3 rounded-xl px-3.5 py-3 text-left text-sm font-semibold text-slate-600 transition hover:bg-blue-50 hover:text-blue-950 lg:w-full"><i class="fa-solid fa-users-gear w-5 text-center"></i><span>Manajemen User</span></button>
                </nav>
            </aside>

            <div id="admin-content" class="min-w-0">
                <div class="mb-6">
                    <p class="mb-1 text-xs font-bold uppercase tracking-[0.18em] text-blue-700">Admin Control Panel</p>
                    <h1 id="admin-page-title" class="text-2xl font-bold text-navy md:text-3xl">Panel Admin</h1>
                    <p id="admin-page-description" class="mt-1 text-sm text-gray-500">Kelola pemilihan dari menu di samping.</p>
                </div>

        <!-- TAMPILAN KANAN KIRI FOTO & PERSENTASE -->
        <section id="admin-panel-results" class="admin-panel <?= $panelAwal === 'admin-panel-results' ? '' : 'hidden' ?> mb-10 rounded-3xl border border-slate-200 bg-white p-4 shadow-sm md:p-5">
            <div class="mb-4 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">Hasil Pemungutan Suara</h2>
                    <p class="mt-1 text-sm text-slate-500">Persentase dihitung dari total suara yang masuk.</p>
                </div>
                <div class="flex gap-3 text-sm">
                    <div class="rounded-xl bg-slate-100 px-4 py-2 text-slate-700"><span id="tally-voter-count" class="font-bold" data-target="<?= $total_suara ?>"><?= number_format($total_suara, 0, ',', '.') ?></span> sudah memilih</div>
                </div>
            </div>

            <div class="mb-4 flex flex-col gap-3 rounded-2xl border border-blue-100 bg-blue-50/70 p-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p id="tally-status" class="font-semibold text-blue-950" aria-live="polite">Jumlah pemilih diperbarui otomatis. Hasil suara tampil setelah penghitungan dimulai.</p>
                    <p class="mt-1 text-sm text-slate-600">Jumlah suara dan persentase dihitung dari ballot yang tersimpan.</p>
                </div>
                <button id="start-tally" type="button" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-blue-950 px-5 py-3 font-bold text-white shadow-sm transition hover:bg-blue-800 disabled:cursor-not-allowed disabled:bg-slate-400">
                    <i class="fa-solid fa-calculator"></i><span>Mulai Penghitungan</span>
                </button>
            </div>

            <div class="grid grid-cols-1 items-stretch gap-4 md:grid-cols-2">
                <?php 
                foreach($kandidat as $index => $k): 
                    $fotoDirekturHasil = !empty($k['director_image']) ? $k['director_image'] : ($k['image'] ?? '');
                    $fotoWakilHasil = !empty($k['deputy_image']) ? $k['deputy_image'] : $fotoDirekturHasil;
                ?>
                <article class="tally-card flex h-full flex-col rounded-2xl border border-slate-200 p-3 md:p-4" data-candidate-id="<?= (int)$k['id'] ?>" data-target="<?= (int)$k['ballot_count'] ?>" data-total-votes="<?= $total_suara ?>">
                    <div class="relative mb-3 grid grid-cols-2 gap-1 overflow-hidden rounded-xl bg-slate-100 p-1">
                        <div class="relative aspect-[4/4.2] overflow-hidden rounded-l-lg">
                            <img src="<?= e($fotoDirekturHasil) ?>" alt="Foto calon direktur <?= e($k['name']) ?>" class="h-full w-full object-cover object-top">
                            <span class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-slate-950/80 to-transparent px-2 pb-2 pt-7 text-center text-[10px] font-bold uppercase tracking-wide text-white md:text-xs">Calon Direktur</span>
                        </div>
                        <div class="relative aspect-[4/4.2] overflow-hidden rounded-r-lg">
                            <img src="<?= e($fotoWakilHasil) ?>" alt="Foto calon wakil direktur <?= e($k['name']) ?>" class="h-full w-full object-cover object-top">
                            <span class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-slate-950/80 to-transparent px-2 pb-2 pt-7 text-center text-[10px] font-bold uppercase tracking-wide text-white md:text-xs">Calon Wakil Direktur</span>
                        </div>
                        <span class="absolute left-4 top-4 rounded-lg bg-blue-950 px-3 py-1.5 text-xs font-bold text-white shadow-sm">Paslon <?= $index + 1 ?></span>
                    </div>
                    <h3 class="text-base font-bold leading-snug text-slate-900 md:text-lg"><?= e($k['name']) ?></h3>
                    <div class="mt-auto flex items-end justify-between gap-2 pt-3">
                        <p class="text-sm text-slate-500"><i class="fa-solid fa-check-to-slot mr-1 text-blue-700"></i><span class="tally-votes">0</span> suara</p>
                        <p class="tally-percent text-2xl font-black text-blue-900 md:text-3xl">0,0%</p>
                    </div>
                    <div class="mt-2 h-2.5 overflow-hidden rounded-full bg-slate-100">
                        <div class="tally-bar h-full rounded-full bg-gradient-to-r from-blue-700 to-blue-950" style="width: 0%;"></div>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section id="admin-panel-candidates" class="admin-panel <?= $panelAwal === 'admin-panel-candidates' ? '' : 'hidden' ?> mb-10">
        <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-blue-100 bg-blue-50/80 px-5 py-5 md:px-8">
                <h2 class="text-xl font-bold text-navy"><i class="fa-solid fa-user-plus mr-2 text-blue-700"></i>Tambah Pasangan Calon</h2>
                <p class="mt-1 text-sm text-slate-600">Masukkan data dasar, program, dan foto kedua calon.</p>
            </div>
            <div class="p-5 md:p-8">
                <form action="proses_simpan_paslon.php" method="POST" enctype="multipart/form-data" class="rounded-2xl border border-blue-100 bg-blue-50/40 p-5 md:p-6">
                    <input type="hidden" name="id" value="0">
                    <h3 class="mb-5 font-bold text-slate-900">Tambah pasangan calon</h3>
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <label class="text-sm font-semibold text-slate-700">Nama pasangan
                            <input name="name" maxlength="100" required placeholder="Contoh: Nama Direktur & Nama Wakil" class="mt-1 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 font-normal focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-100">
                        </label>
                        <label class="text-sm font-semibold text-slate-700">Slogan
                            <input name="slogan" maxlength="255" placeholder="Slogan pasangan calon" class="mt-1 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 font-normal focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-100">
                        </label>
                        <label class="text-sm font-semibold text-slate-700">Visi
                            <textarea name="vision" rows="4" placeholder="Tuliskan visi pasangan calon" class="mt-1 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 font-normal focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-100"></textarea>
                        </label>
                        <label class="text-sm font-semibold text-slate-700">Misi
                            <textarea name="mission" rows="4" placeholder="Tuliskan misi pasangan calon" class="mt-1 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 font-normal focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-100"></textarea>
                        </label>
                        <label class="text-sm font-semibold text-slate-700">Foto calon direktur <span class="font-normal text-slate-500">(JPG, PNG, WEBP; maks. 5 MB)</span>
                            <input type="file" name="director_photo" accept="image/jpeg,image/png,image/webp" required class="mt-2 block w-full rounded-xl border border-slate-300 bg-white text-sm file:mr-4 file:border-0 file:bg-blue-50 file:px-4 file:py-3 file:font-semibold file:text-blue-900">
                        </label>
                        <label class="text-sm font-semibold text-slate-700">Foto calon wakil direktur <span class="font-normal text-slate-500">(JPG, PNG, WEBP; maks. 5 MB)</span>
                            <input type="file" name="deputy_photo" accept="image/jpeg,image/png,image/webp" required class="mt-2 block w-full rounded-xl border border-slate-300 bg-white text-sm file:mr-4 file:border-0 file:bg-blue-50 file:px-4 file:py-3 file:font-semibold file:text-blue-900">
                        </label>
                    </div>
                    <button class="mt-5 inline-flex items-center gap-2 rounded-xl bg-blue-950 px-6 py-3 font-bold text-white shadow-sm transition hover:bg-blue-800"><i class="fa-solid fa-plus"></i>Tambah Paslon</button>
                </form>
            </div>
        </section>
        </section>

        <section id="admin-panel-vision" class="admin-panel <?= $panelAwal === 'admin-panel-vision' ? '' : 'hidden' ?> mb-10">
        <?php if ($status_paslon !== ''): ?>
        <div class="mb-5 rounded-xl border px-4 py-3 text-sm <?= $status_paslon === 'saved' ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : ($status_paslon === 'invalid' ? 'border-amber-200 bg-amber-50 text-amber-800' : 'border-rose-200 bg-rose-50 text-rose-800') ?>">
            <?= $status_paslon === 'saved' ? 'Data pasangan calon berhasil disimpan.' : ($status_paslon === 'invalid' ? 'Periksa kembali nama dan slogan pasangan calon.' : 'Data pasangan calon gagal disimpan. Pastikan foto berformat JPG, PNG, atau WEBP dan berukuran maksimal 5 MB.') ?>
        </div>
        <?php endif; ?>
        <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-blue-100 bg-blue-50/80 px-5 py-5 md:px-8">
                <h2 class="text-xl font-bold text-navy"><i class="fa-solid fa-bullseye mr-2 text-blue-700"></i>Manajemen Visi &amp; Misi Paslon</h2>
                <p class="mt-1 text-sm text-slate-600">Perbarui informasi dan foto setiap pasangan calon.</p>
            </div>
            <div class="space-y-8 p-5 md:p-8">
                <?php foreach ($kandidat as $index => $k): ?>
                <form action="proses_simpan_paslon.php" method="POST" enctype="multipart/form-data" class="rounded-2xl border border-slate-200 p-5 md:p-6">
                    <input type="hidden" name="id" value="<?= (int)$k['id'] ?>">
                    <div class="mb-5 flex items-center justify-between gap-3">
                        <h3 class="font-bold text-slate-900">Paslon <?= $index + 1 ?> <span class="font-normal text-slate-500">· <?= e($k['name']) ?></span></h3>
                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600"><?= number_format((int)$k['ballot_count'], 0, ',', '.') ?> suara</span>
                    </div>
                    <div class="grid grid-cols-2 gap-3 md:max-w-sm">
                        <?php $fotoDirektur = !empty($k['director_image']) ? $k['director_image'] : ($k['image'] ?? ''); ?>
                        <div><img src="<?= e($fotoDirektur) ?>" alt="Foto direktur" class="aspect-square w-full rounded-xl bg-slate-100 object-cover object-top"><p class="mt-1 text-center text-xs text-slate-500">Direktur</p></div>
                        <div><?php if (!empty($k['deputy_image'])): ?><img src="<?= e($k['deputy_image']) ?>" alt="Foto wakil direktur" class="aspect-square w-full rounded-xl bg-slate-100 object-cover object-top"><?php else: ?><div class="flex aspect-square items-center justify-center rounded-xl bg-slate-100 text-xs text-slate-400">Belum ada foto</div><?php endif; ?><p class="mt-1 text-center text-xs text-slate-500">Wakil direktur</p></div>
                    </div>
                    <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2">
                        <label class="text-sm font-semibold text-slate-700">Nama pasangan
                            <input name="name" maxlength="100" required value="<?= e($k['name']) ?>" class="mt-1 w-full rounded-xl border border-slate-300 px-4 py-3 font-normal focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-100">
                        </label>
                        <label class="text-sm font-semibold text-slate-700">Slogan
                            <input name="slogan" maxlength="255" value="<?= e($k['slogan'] ?? '') ?>" class="mt-1 w-full rounded-xl border border-slate-300 px-4 py-3 font-normal focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-100">
                        </label>
                        <label class="text-sm font-semibold text-slate-700">Visi
                            <textarea name="vision" rows="4" class="mt-1 w-full rounded-xl border border-slate-300 px-4 py-3 font-normal focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-100"><?= e($k['vision'] ?? '') ?></textarea>
                        </label>
                        <label class="text-sm font-semibold text-slate-700">Misi
                            <textarea name="mission" rows="4" class="mt-1 w-full rounded-xl border border-slate-300 px-4 py-3 font-normal focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-100"><?= e($k['mission'] ?? '') ?></textarea>
                        </label>
                        <label class="text-sm font-semibold text-slate-700">Ganti foto direktur <span class="font-normal text-slate-500">(opsional)</span>
                            <input type="file" name="director_photo" accept="image/jpeg,image/png,image/webp" class="mt-2 block w-full rounded-xl border border-slate-300 text-sm file:mr-4 file:border-0 file:bg-blue-50 file:px-4 file:py-3 file:font-semibold file:text-blue-900">
                        </label>
                        <label class="text-sm font-semibold text-slate-700">Ganti foto wakil direktur <span class="font-normal text-slate-500">(opsional)</span>
                            <input type="file" name="deputy_photo" accept="image/jpeg,image/png,image/webp" class="mt-2 block w-full rounded-xl border border-slate-300 text-sm file:mr-4 file:border-0 file:bg-blue-50 file:px-4 file:py-3 file:font-semibold file:text-blue-900">
                        </label>
                    </div>
                    <button class="mt-5 inline-flex items-center gap-2 rounded-xl border border-blue-200 bg-white px-5 py-3 font-bold text-blue-950 transition hover:bg-blue-50"><i class="fa-solid fa-floppy-disk"></i>Simpan Perubahan Paslon</button>
                </form>
                <?php endforeach; ?>
            </div>
        </section>
        </section>

        <!-- ================= MANAJEMEN PEMILIH ================= -->
        <section id="admin-panel-users" class="admin-panel <?= $panelAwal === 'admin-panel-users' ? '' : 'hidden' ?> mb-10 overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <div id="manajemen-pemilih" class="flex flex-col justify-between gap-4 border-b border-blue-100 bg-blue-50/80 px-5 py-5 sm:flex-row sm:items-center md:px-8">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white text-blue-900 shadow-sm"><i class="fa-solid fa-users-gear text-lg"></i></div>
                    <div>
                        <h2 class="text-xl font-bold text-navy">Manajemen Data Pemilih</h2>
                        <p class="mt-1 text-sm text-slate-600">Kelola akun peserta dan pantau status pemilih.</p>
                    </div>
                </div>
                <span class="w-fit rounded-xl border border-blue-100 bg-white px-4 py-2 text-sm font-bold text-navy shadow-sm">Total <?= number_format($total_pemilih, 0, ',', '.') ?> pemilih</span>
            </div>

            <?php if ($status_user !== ''): ?>
            <div class="mx-5 mt-5 rounded-xl border px-4 py-3 text-sm md:mx-8 <?= in_array($status_user, ['created', 'updated', 'deleted'], true) ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-rose-200 bg-rose-50 text-rose-800' ?>">
                <?php
                    $pesanUser = [
                        'created' => 'Akun pemilih berhasil ditambahkan.',
                        'updated' => 'Data akun pemilih berhasil diperbarui.',
                        'deleted' => 'Akun pemilih berhasil dihapus.',
                        'duplicate' => 'Username tersebut sudah digunakan.',
                        'protected' => 'Akun sudah memiliki suara, jadi tidak dapat dihapus agar riwayat pemilihan tetap terjaga.',
                        'invalid' => 'Data tidak valid. Periksa kembali username dan password.',
                        'error' => 'Perubahan akun gagal disimpan.'
                    ];
                ?>
                <?= e($pesanUser[$status_user] ?? 'Permintaan manajemen akun tidak dapat diproses.') ?>
            </div>
            <?php endif; ?>

            <div class="grid grid-cols-1 md:grid-cols-[220px_minmax(0,1fr)]">
                <aside class="border-b border-slate-200 bg-slate-50 p-4 md:border-b-0 md:border-r md:p-5">
                    <p class="mb-3 px-3 text-xs font-bold uppercase tracking-[0.16em] text-slate-400">Menu pemilih</p>
                    <nav class="flex gap-2 md:flex-col" aria-label="Navigasi manajemen pemilih">
                        <button type="button" data-user-tab="user-list" class="user-tab flex flex-1 items-center gap-3 rounded-xl bg-blue-950 px-3 py-3 text-left text-sm font-semibold text-white md:flex-none">
                            <i class="fa-solid fa-table-list w-4 text-center"></i><span>Daftar Pemilih</span><span class="ml-auto rounded-lg bg-white/15 px-2 py-0.5 text-xs"><?= count($daftar_pemilih) ?></span>
                        </button>
                        <button type="button" data-user-tab="user-create" class="user-tab flex flex-1 items-center gap-3 rounded-xl px-3 py-3 text-left text-sm font-semibold text-slate-600 transition hover:bg-blue-50 hover:text-blue-950 md:flex-none">
                            <i class="fa-solid fa-user-plus w-4 text-center"></i><span>Tambah Pemilih</span>
                        </button>
                    </nav>
                </aside>

                <div class="min-w-0 p-5 md:p-8">
                    <section id="user-list" class="user-panel">
                        <div class="mb-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                            <div>
                                <h3 class="text-lg font-bold text-slate-900">Daftar akun pemilih</h3>
                                <p class="mt-1 text-sm text-slate-500">Edit username atau password, dan hapus akun yang belum memiliki suara.</p>
                            </div>
                            <label class="relative block sm:w-64">
                                <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                                <input id="filter-pemilih" type="search" placeholder="Cari username..." class="w-full rounded-xl border border-slate-200 py-2.5 pl-9 pr-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                            </label>
                        </div>

                        <div class="overflow-x-auto rounded-2xl border border-slate-200">
                            <table class="w-full min-w-[620px] text-left text-sm">
                                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                                    <tr><th class="px-4 py-3 font-bold">Username</th><th class="px-4 py-3 font-bold">Status Memilih</th><th class="px-4 py-3 text-right font-bold">Aksi</th></tr>
                                </thead>
                                <tbody id="pemilih-table" class="divide-y divide-slate-100 bg-white">
                                    <?php foreach ($daftar_pemilih as $pemilih): ?>
                                    <tr class="pemilih-row">
                                        <td class="px-4 py-3.5 font-semibold text-slate-800"><?= e($pemilih['username']) ?></td>
                                        <td class="px-4 py-3.5">
                                            <?php if ((int)$pemilih['has_voted'] === 1): ?>
                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700"><i class="fa-solid fa-circle-check"></i>Sudah memilih</span>
                                            <?php else: ?>
                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700"><i class="fa-regular fa-clock"></i>Belum memilih</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-4 py-3.5">
                                            <div class="flex justify-end gap-2">
                                                <button type="button" class="edit-pemilih inline-flex items-center gap-1.5 rounded-lg border border-blue-200 px-3 py-2 text-xs font-bold text-blue-900 transition hover:bg-blue-50" data-id="<?= (int)$pemilih['id'] ?>" data-username="<?= e($pemilih['username']) ?>"><i class="fa-solid fa-pen-to-square"></i><span>Edit</span></button>
                                                <form action="proses_kelola_user.php" method="POST" onsubmit="return confirm('Hapus akun pemilih ini? Akun yang sudah memiliki suara tidak dapat dihapus.');">
                                                    <input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$pemilih['id'] ?>">
                                                    <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg border border-rose-200 px-3 py-2 text-xs font-bold text-rose-700 transition hover:bg-rose-50"><i class="fa-solid fa-trash-can"></i><span>Hapus</span></button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <?php if (!$daftar_pemilih): ?><tr><td colspan="3" class="px-4 py-10 text-center text-slate-500"><i class="fa-solid fa-users mb-2 block text-2xl text-slate-300"></i>Belum ada akun pemilih.</td></tr><?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </section>

                    <section id="user-create" class="user-panel hidden">
                        <div class="mb-6">
                            <h3 class="text-lg font-bold text-slate-900">Tambah akun pemilih</h3>
                            <p class="mt-1 text-sm text-slate-500">Buat akun baru dengan role pemilih secara otomatis.</p>
                        </div>
                        <form action="proses_kelola_user.php" method="POST" class="max-w-2xl space-y-5">
                            <input type="hidden" name="action" value="create">
                            <label class="block text-sm font-semibold text-slate-700">Username
                                <input type="text" name="username" maxlength="100" required placeholder="Masukkan NIM/NIP..." class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3 font-normal outline-none transition focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
                            </label>
                            <label class="block text-sm font-semibold text-slate-700">Password
                                <input type="password" name="password" required placeholder="Buat password pemilih..." class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3 font-normal outline-none transition focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
                            </label>
                            <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-blue-950 px-6 py-3 font-bold text-white shadow-sm transition hover:bg-blue-800"><i class="fa-solid fa-user-plus"></i>Tambah Akun Pemilih</button>
                        </form>
                    </section>
                </div>
            </div>
        </section>

        <div id="edit-pemilih-modal" class="fixed inset-0 z-[70] hidden items-center justify-center bg-slate-950/50 p-4" role="dialog" aria-modal="true" aria-labelledby="edit-pemilih-title">
            <div class="w-full max-w-lg rounded-3xl bg-white p-6 shadow-2xl md:p-8">
                <div class="mb-6 flex items-start justify-between gap-4">
                    <div><h2 id="edit-pemilih-title" class="text-xl font-bold text-slate-900">Edit akun pemilih</h2><p class="mt-1 text-sm text-slate-500">Status suara tidak berubah saat akun diedit.</p></div>
                    <button type="button" id="close-edit-pemilih" class="rounded-lg p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup"><i class="fa-solid fa-xmark"></i></button>
                </div>
                <form action="proses_kelola_user.php" method="POST" class="space-y-4">
                    <input type="hidden" name="action" value="update"><input type="hidden" name="id" id="edit-pemilih-id">
                    <label class="block text-sm font-semibold text-slate-700">Username
                        <input type="text" name="username" id="edit-pemilih-username" maxlength="100" required class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3 font-normal outline-none transition focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
                    </label>
                    <label class="block text-sm font-semibold text-slate-700">Password baru <span class="font-normal text-slate-400">(kosongkan jika tidak diganti)</span>
                        <input type="password" name="password" placeholder="Masukkan password baru" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3 font-normal outline-none transition focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
                    </label>
                    <div class="flex justify-end gap-3 pt-2"><button type="button" id="cancel-edit-pemilih" class="rounded-xl border border-slate-200 px-5 py-3 font-semibold text-slate-600 transition hover:bg-slate-50">Batal</button><button type="submit" class="rounded-xl bg-blue-950 px-5 py-3 font-bold text-white transition hover:bg-blue-800">Simpan Perubahan</button></div>
                </form>
            </div>
        </div>
        <!-- ================= /MANAJEMEN PEMILIH ================= -->
            </div>
        </div>
    </main>
<script>
    (function () {
        const $cards = $('.tally-card');
        if (!$cards.length) return;

        function refreshLiveResults() {
            $.getJSON('hasil_vote.php').done(function (data) {
                if (!data.success) return;
                const total = Number(data.total) || 0;
                $('#tally-voter-count').text(total.toLocaleString('id-ID')).attr('data-target', total);
                data.candidates.forEach(function (candidate) {
                    const $card = $cards.filter(function () {
                        return String(this.dataset.candidateId) === String(candidate.id);
                    });
                    const votes = Number(candidate.votes) || 0;
                    $card.attr('data-target', votes).attr('data-total-votes', total);
                });
            });
        }

        refreshLiveResults();
        window.setInterval(refreshLiveResults, 3000);
    })();

    const startTallyButton = document.getElementById('start-tally');
    if (startTallyButton) {
        startTallyButton.addEventListener('click', () => {
            const tallyCards = Array.from(document.querySelectorAll('.tally-card'));
            const tallyStatus = document.getElementById('tally-status');
            startTallyButton.disabled = true;
            startTallyButton.querySelector('span').textContent = 'Penghitungan Berjalan';
            tallyStatus.textContent = 'Mengambil hasil ballot terbaru...';

            $.ajax({ url: 'hasil_vote.php', dataType: 'json', cache: false }).done(function (data) {
                if (!data.success) {
                    tallyStatus.textContent = data.message || 'Hasil belum dapat dimuat.';
                    finishTallyButton();
                    return;
                }

                const targets = data.candidates.map((candidate) => ({
                    target: Number(candidate.votes) || 0,
                    count: 0,
                    currentPercent: 0,
                    card: tallyCards.find((card) => String(card.dataset.candidateId) === String(candidate.id))
                })).filter((item) => item.card);
                const targetTotal = targets.reduce((sum, item) => sum + item.target, 0);
                let revealedTotal = 0;

                $('#tally-voter-count').text((Number(data.total) || 0).toLocaleString('id-ID'));
                targets.forEach((item) => {
                    item.card.dataset.target = String(item.target);
                    item.card.dataset.totalVotes = String(Number(data.total) || 0);
                    item.card.querySelector('.tally-votes').textContent = '0';
                    item.card.querySelector('.tally-percent').textContent = '0,0%';
                    item.card.querySelector('.tally-bar').style.width = '0%';
                });

                if (targetTotal === 0) {
                    tallyStatus.textContent = 'Belum ada suara masuk untuk dihitung.';
                    finishTallyButton();
                    return;
                }

                tallyStatus.textContent = `Penghitungan berjalan: 0 dari ${targetTotal.toLocaleString('id-ID')} suara.`;
                const animatePercent = (candidate, targetPercent) => {
                    if (candidate.animationFrame) window.cancelAnimationFrame(candidate.animationFrame);
                    const startingPercent = candidate.currentPercent;
                    const animationStart = performance.now();
                    const drawFrame = (now) => {
                        const progress = Math.min((now - animationStart) / 1500, 1);
                        const currentPercent = startingPercent + (targetPercent - startingPercent) * progress;
                        candidate.currentPercent = currentPercent;
                        candidate.card.querySelector('.tally-percent').textContent = currentPercent.toLocaleString('id-ID', {
                            minimumFractionDigits: 1,
                            maximumFractionDigits: 1
                        }) + '%';
                        candidate.card.querySelector('.tally-bar').style.width = currentPercent + '%';

                        if (progress < 1) {
                            candidate.animationFrame = window.requestAnimationFrame(drawFrame);
                        } else {
                            candidate.currentPercent = targetPercent;
                            candidate.animationFrame = null;
                        }
                    };
                    candidate.animationFrame = window.requestAnimationFrame(drawFrame);
                };

                const revealNextVote = () => {
                    // Sebarkan suara bertahap dengan memilih paslon yang progresnya paling rendah.
                    const remaining = targets.filter((item) => item.count < item.target);
                    if (!remaining.length) {
                        tallyStatus.textContent = `Penghitungan selesai: ${targetTotal.toLocaleString('id-ID')} suara telah dihitung.`;
                        finishTallyButton();
                        return;
                    }

                    remaining.sort((a, b) => (a.count / a.target) - (b.count / b.target));
                    const item = remaining[0];
                    item.count += 1;
                    revealedTotal += 1;
                    targets.forEach((candidate) => {
                        candidate.card.querySelector('.tally-votes').textContent = candidate.count.toLocaleString('id-ID');
                        const percent = candidate.count / revealedTotal * 100;
                        animatePercent(candidate, percent);
                    });
                    tallyStatus.textContent = `Penghitungan berjalan: ${revealedTotal.toLocaleString('id-ID')} dari ${targetTotal.toLocaleString('id-ID')} suara.`;
                    window.setTimeout(revealNextVote, 1500);
                };

                window.setTimeout(revealNextVote, 1500);
            }).fail(function (xhr) {
                tallyStatus.textContent = xhr.responseJSON?.message || 'Hasil ballot gagal dimuat. Silakan coba lagi.';
                finishTallyButton();
            });

            function finishTallyButton() {
                startTallyButton.disabled = false;
                startTallyButton.querySelector('span').textContent = 'Hitung Ulang';
            }
        });
    }
    const adminNavItems = Array.from(document.querySelectorAll('.admin-nav'));
    const adminPanels = Array.from(document.querySelectorAll('.admin-panel'));
    const adminPageTitle = document.getElementById('admin-page-title');
    const adminPageDescription = document.getElementById('admin-page-description');
    const adminLayout = document.getElementById('admin-layout');
    const adminSidebarToggle = document.getElementById('toggle-admin-sidebar');
    adminSidebarToggle.addEventListener('click', () => {
        const isHidden = adminLayout.classList.toggle('sidebar-hidden');
        adminSidebarToggle.setAttribute('aria-expanded', String(!isHidden));
        adminSidebarToggle.setAttribute('aria-label', isHidden ? 'Tampilkan menu' : 'Sembunyikan menu');
    });

    const showAdminPanel = (navItem) => {
        const targetId = navItem.dataset.adminPanel;
        adminPanels.forEach((panel) => panel.classList.toggle('hidden', panel.id !== targetId));
        adminNavItems.forEach((item) => {
            const active = item === navItem;
            item.classList.toggle('bg-blue-950', active);
            item.classList.toggle('text-white', active);
            item.classList.toggle('text-slate-600', !active);
            item.classList.toggle('hover:bg-blue-50', !active);
            item.classList.toggle('hover:text-blue-950', !active);
        });
        adminPageTitle.textContent = navItem.dataset.title;
        adminPageDescription.textContent = navItem.dataset.description;
    };
    adminNavItems.forEach((item) => item.addEventListener('click', () => showAdminPanel(item)));
    const initiallyVisiblePanel = adminPanels.find((panel) => !panel.classList.contains('hidden'));
    const initialNavItem = adminNavItems.find((item) => item.dataset.adminPanel === initiallyVisiblePanel?.id);
    if (initialNavItem) showAdminPanel(initialNavItem);

    const userTabs = Array.from(document.querySelectorAll('.user-tab'));
    userTabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            const targetId = tab.dataset.userTab;
            document.querySelectorAll('.user-panel').forEach((panel) => {
                panel.classList.toggle('hidden', panel.id !== targetId);
            });
            userTabs.forEach((item) => {
                const active = item === tab;
                item.classList.toggle('bg-blue-950', active);
                item.classList.toggle('text-white', active);
                item.classList.toggle('text-slate-600', !active);
            });
        });
    });

    const pemilihFilter = document.getElementById('filter-pemilih');
    if (pemilihFilter) {
        pemilihFilter.addEventListener('input', () => {
            const query = pemilihFilter.value.trim().toLocaleLowerCase('id-ID');
            document.querySelectorAll('.pemilih-row').forEach((row) => {
                row.classList.toggle('hidden', !row.cells[0].textContent.toLocaleLowerCase('id-ID').includes(query));
            });
        });
    }

    const editPemilihModal = document.getElementById('edit-pemilih-modal');
    const closeEditPemilih = () => {
        editPemilihModal.classList.add('hidden');
        editPemilihModal.classList.remove('flex');
    };
    document.querySelectorAll('.edit-pemilih').forEach((button) => {
        button.addEventListener('click', () => {
            document.getElementById('edit-pemilih-id').value = button.dataset.id;
            document.getElementById('edit-pemilih-username').value = button.dataset.username;
            editPemilihModal.classList.remove('hidden');
            editPemilihModal.classList.add('flex');
            document.getElementById('edit-pemilih-username').focus();
        });
    });
    document.getElementById('close-edit-pemilih').addEventListener('click', closeEditPemilih);
    document.getElementById('cancel-edit-pemilih').addEventListener('click', closeEditPemilih);
    editPemilihModal.addEventListener('click', (event) => {
        if (event.target === editPemilihModal) closeEditPemilih();
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !editPemilihModal.classList.contains('hidden')) closeEditPemilih();
    });
</script>
</body>
</html>
