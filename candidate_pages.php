<?php
function candidatePageEscape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$paslonFallbackPhotos = [
    ['img/Paslon1-cowok.png', 'img/Paslon1-cewe.jpeg'],
    ['img/Paslon2-cowo.jpeg', 'img/Paslon2-cewe.jpeg']
];
?>
<section id="candidate-page" class="page-section fade-in">
    <div class="mb-10 text-center">
        <p class="mb-2 text-xs font-bold uppercase tracking-[0.2em] text-blue-700">Kenali pilihan Anda</p>
        <h2 class="mb-3 text-3xl font-bold text-navy md:text-4xl">Pasangan Calon Direktur &amp; Wakil Direktur</h2>
        <p class="mx-auto max-w-2xl text-gray-600">Kenali setiap pasangan calon dan pilih berdasarkan program serta gagasan mereka.</p>
    </div>

    <div class="grid grid-cols-1 items-stretch gap-6 lg:grid-cols-2">
        <?php foreach ($candidateRows as $index => $candidate): ?>
        <?php
            $fotoDirektur = !empty($candidate['director_image']) ? $candidate['director_image'] : ($paslonFallbackPhotos[$index][0] ?? ($candidate['image'] ?? ''));
            $fotoWakil = !empty($candidate['deputy_image']) ? $candidate['deputy_image'] : ($paslonFallbackPhotos[$index][1] ?? ($candidate['image'] ?? $fotoDirektur));
            $namaAnggota = array_map('trim', explode('&', (string)$candidate['name'], 2));
        ?>
        <article class="flex h-full flex-col overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">
            <div class="relative grid grid-cols-2 gap-1 bg-slate-100 p-1">
                <div class="relative aspect-[4/4.2] overflow-hidden rounded-l-2xl">
                    <img src="<?= candidatePageEscape($fotoDirektur) ?>" alt="Foto calon direktur pasangan <?= $index + 1 ?>" class="h-full w-full object-cover object-top transition duration-500 hover:scale-105">
                    <span class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-slate-950/80 to-transparent px-2 pb-3 pt-8 text-center text-[10px] font-bold uppercase tracking-wide text-white md:text-xs">Calon Direktur</span>
                </div>
                <div class="relative aspect-[4/4.2] overflow-hidden rounded-r-2xl">
                    <img src="<?= candidatePageEscape($fotoWakil) ?>" alt="Foto calon wakil direktur pasangan <?= $index + 1 ?>" class="h-full w-full object-cover object-top transition duration-500 hover:scale-105">
                    <span class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-slate-950/80 to-transparent px-2 pb-3 pt-8 text-center text-[10px] font-bold uppercase tracking-wide text-white md:text-xs">Calon Wakil Direktur</span>
                </div>
                <span class="absolute left-4 top-4 rounded-lg bg-blue-950 px-3 py-1.5 text-xs font-bold text-white shadow">Nomor Urut <?= $index + 1 ?></span>
            </div>
            <div class="flex flex-1 flex-col p-5 md:p-7">
                <h3 class="text-xl font-bold leading-snug text-slate-950 md:text-2xl"><?= candidatePageEscape($candidate['name']) ?></h3>
                <?php if (!empty($candidate['slogan'])): ?>
                    <p class="mt-3 flex gap-2 text-sm font-semibold leading-relaxed text-blue-800"><i class="fa-solid fa-bullseye mt-1 shrink-0"></i><span><?= candidatePageEscape($candidate['slogan']) ?></span></p>
                <?php endif; ?>
                <div class="mt-5 flex flex-wrap gap-2 text-xs font-semibold text-slate-600">
                    <span class="rounded-full bg-blue-50 px-3 py-1.5"><i class="fa-solid fa-user-tie mr-1.5 text-blue-700"></i>Direktur: <?= candidatePageEscape($namaAnggota[0] ?? '') ?></span>
                    <span class="rounded-full bg-blue-50 px-3 py-1.5"><i class="fa-solid fa-user mr-1.5 text-blue-700"></i>Wakil: <?= candidatePageEscape($namaAnggota[1] ?? 'Belum diisi') ?></span>
                </div>
                <div class="mt-auto pt-6">
                    <button onclick="showPage('vision-mission-page')" class="w-full rounded-xl bg-blue-950 px-5 py-3 font-semibold text-white shadow-sm transition hover:bg-blue-800">Lihat Visi &amp; Misi</button>
                </div>
            </div>
        </article>
        <?php endforeach; ?>
        <?php if (count($candidateRows) === 0): ?>
            <p class="rounded-2xl border border-blue-100 bg-white p-6 text-center text-slate-600 lg:col-span-2">Informasi pasangan calon belum tersedia.</p>
        <?php endif; ?>
    </div>
</section>

<section id="vision-mission-page" class="page-section fade-in">
    <div class="mb-10 text-center">
        <p class="mb-2 text-xs font-bold uppercase tracking-[0.2em] text-blue-700">Gagasan dan program kerja</p>
        <h2 class="mb-3 text-3xl font-bold text-navy md:text-4xl">Visi &amp; Misi Pasangan Calon</h2>
        <p class="mx-auto max-w-2xl text-gray-600">Pelajari visi dan misi yang dimasukkan oleh setiap pasangan calon melalui panel admin.</p>
    </div>

    <div class="space-y-6">
        <?php foreach ($candidateRows as $index => $candidate): ?>
        <?php
            $barisMisi = preg_split('/\r\n|\r|\n/', trim((string)($candidate['mission'] ?? '')));
            $barisMisi = array_values(array_filter(array_map('trim', $barisMisi), function ($baris) { return $baris !== ''; }));
        ?>
        <article class="rounded-3xl border border-blue-100 bg-white p-5 shadow-sm md:p-8">
            <div class="mb-6 flex flex-col gap-3 border-b border-blue-100 pb-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-bold uppercase tracking-wide text-blue-800">Paslon <?= $index + 1 ?></span>
                    <h3 class="mt-3 text-xl font-bold text-slate-950 md:text-2xl"><?= candidatePageEscape($candidate['name']) ?></h3>
                </div>
                <?php if (!empty($candidate['slogan'])): ?><p class="max-w-xl text-sm font-semibold italic leading-relaxed text-blue-800">“<?= candidatePageEscape($candidate['slogan']) ?>”</p><?php endif; ?>
            </div>
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <section class="rounded-2xl bg-blue-50/70 p-5">
                    <h4 class="mb-3 flex items-center gap-2 font-bold text-blue-950"><i class="fa-solid fa-eye text-blue-700"></i>Visi</h4>
                    <p class="whitespace-pre-line text-sm leading-relaxed text-slate-700"><?= candidatePageEscape($candidate['vision'] ?? '') ?: 'Visi belum ditambahkan.' ?></p>
                </section>
                <section class="rounded-2xl bg-slate-50 p-5">
                    <h4 class="mb-3 flex items-center gap-2 font-bold text-blue-950"><i class="fa-solid fa-list-check text-blue-700"></i>Misi</h4>
                    <?php if ($barisMisi): ?>
                        <ul class="space-y-2 text-sm leading-relaxed text-slate-700">
                            <?php foreach ($barisMisi as $misi): ?><li class="flex gap-2"><i class="fa-solid fa-check mt-1 text-blue-700"></i><span><?= candidatePageEscape($misi) ?></span></li><?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p class="text-sm leading-relaxed text-slate-500">Misi belum ditambahkan.</p>
                    <?php endif; ?>
                </section>
            </div>
        </article>
        <?php endforeach; ?>
        <?php if (count($candidateRows) === 0): ?>
            <p class="rounded-2xl border border-blue-100 bg-white p-6 text-center text-slate-600">Informasi visi dan misi belum tersedia.</p>
        <?php endif; ?>
    </div>
</section>
