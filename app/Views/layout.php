<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Play Ludio | Eğlenceli Kelime Oyunları' ?></title>
    <meta name="description" content="<?= $seo_description ?? 'Play Ludio ile Türkçe kelime oyunları oyna! Wordle ve daha fazlası.' ?>">
    <meta name="keywords" content="<?= $seo_keywords ?? 'wordle türkçe, kelime oyunu, online oyun' ?>">
    <meta name="robots" content="<?= $robots ?? 'index, follow' ?>">
    <meta name="author" content="<?= $author ?? 'Play Ludio' ?>">
    <?php if (isset($canonical_url)): ?>
    <link rel="canonical" href="<?= $canonical_url ?>">
    <?php endif; ?>
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= $og_title ?? $title ?? 'Play Ludio' ?>">
    <meta property="og:description" content="<?= $og_description ?? $seo_description ?? 'Türkçe kelime oyunları' ?>">
    <?php if (isset($og_image)): ?>
    <meta property="og:image" content="<?= $og_image ?>">
    <?php endif; ?>
    <?php if (isset($og_url)): ?>
    <meta property="og:url" content="<?= $og_url ?>">
    <?php endif; ?>
    <meta name="twitter:card" content="<?= $twitter_card ?? 'summary' ?>">
    <meta name="twitter:title" content="<?= $twitter_title ?? $title ?? 'Play Ludio' ?>">
    <meta name="twitter:description" content="<?= $twitter_description ?? $seo_description ?? 'Türkçe kelime oyunları' ?>">
    <?php if (isset($twitter_image)): ?>
    <meta name="twitter:image" content="<?= $twitter_image ?>">
    <?php endif; ?>
    <link rel="icon" type="image/png" href="/assets/images/favicon.png">
    <script src="/assets/js/tailwind.js"></script>
    <link rel="stylesheet" href="/assets/css/icons.css">
    <link rel="stylesheet" href="/assets/css/fonts.css">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>

<body class="text-slate-200 selection:bg-purple-500/30 custom-scrollbar">
    <nav class="glass-nav border-b border-white/5 sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-6 h-20 flex items-center justify-between">
            <a href="/">
                <div class="flex items-center gap-3 group cursor-pointer">
                    <img src="/assets/images/logo.png" alt="Play Ludio" class="w-30 h-10">
                </div>
            </a>
        </div>
    </nav>
    <main class="w-full pb-40">
        <?= $content ?>
    </main>
    <footer class="border-t border-white/5 py-16 bg-[#0a0f1d]">
        <div class="max-w-6xl mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 items-center">
                <a href="/">
                    <div class="flex items-center gap-3">
                        <img src="/assets/images/logo.png" alt="Play Ludio" class="w-30 h-10">
                    </div>
                </a>
                <div class="flex justify-center gap-8 text-slate-500 font-bold text-sm">
                    <a href="#" class="hover:text-white transition-colors">Gizlilik</a>
                    <a href="#" class="hover:text-white transition-colors">Koşullar</a>
                    <a href="#" class="hover:text-white transition-colors">Destek</a>
                </div>
                <div class="flex justify-end gap-4">
                    <a href="#" class="w-10 h-10 bg-white/5 rounded-full flex items-center justify-center hover:bg-purple-500 hover:text-[#0f172a] transition-all text-slate-400">
                        <i class="mdi mdi-twitter text-xl"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-white/5 rounded-full flex items-center justify-center hover:bg-purple-500 hover:text-[#0f172a] transition-all text-slate-400">
                        <i class="mdi mdi-github text-xl"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-white/5 rounded-full flex items-center justify-center hover:bg-purple-500 hover:text-[#0f172a] transition-all text-slate-400">
                        <i class="mdi mdi-discord text-xl"></i>
                    </a>
                </div>
            </div>
            <div class="mt-12 pt-8 border-t border-white/5 text-center text-slate-600 text-xs font-bold uppercase tracking-widest">
                &copy; <script>document.write(new Date().getFullYear());</script> PlayLudio. Tüm hakları saklıdır.
            </div>
        </div>
    </footer>
</body>

</html>