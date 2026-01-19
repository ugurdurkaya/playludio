<div class="max-w-4xl mx-auto px-6 mt-12 mb-12">
    <div class="mb-8 flex items-center gap-4">
        <a href="/" class="text-center w-24 py-3 rounded-xl bg-slate-700 hover:bg-purple-600 font-semibold transition-colors duration-300">
            ← Geri
        </a>
        <h1 class="text-3xl font-bold">
            <span class="text-purple-400"><?= $game['name'] ?></span> - Konsept Seç
        </h1>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <?php if (empty($game['concepts'])): ?>
            <div class="col-span-full text-center py-12 bg-slate-800/50 rounded-2xl border border-dashed border-slate-700">
                <p class="text-slate-400 text-lg">Bu oyun için henüz konsept bulunmuyor veya doğrudan başlatılıyor.</p>
                <button class="mt-4 px-6 py-2 bg-purple-600 hover:bg-purple-700 rounded-lg font-semibold transition">
                    Oyunu Başlat
                </button>
            </div>
        <?php else: ?>
            <?php foreach ($game['concepts'] as $concept): ?>
                <div class="bg-slate-800 p-6 rounded-2xl border border-slate-700 flex flex-col hover:border-purple-500 transition-all hover:shadow-lg hover:shadow-purple-500/10">
                    <h3 class="text-xl font-bold mb-2"><?= $concept['name'] ?></h3>
                    <p class="text-slate-400 mb-6 flex-grow"><?= $concept['desc'] ?></p>
                    <a href="/oyun/<?= $slug ?>/play?concept=<?= $concept['id'] ?>" class="text-center w-full py-3 rounded-xl bg-slate-700 hover:bg-purple-600 font-semibold transition-colors duration-300">
                        Seç ve Oyna
                    </a>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>