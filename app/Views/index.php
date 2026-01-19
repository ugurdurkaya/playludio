<header class="py-24 px-6 relative overflow-hidden">
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[1000px] h-[500px] bg-purple-500/10 blur-[140px] rounded-full -z-10"></div>
    <div class="absolute bottom-0 right-0 w-[400px] h-[400px] bg-cyan-500/5 blur-[100px] rounded-full -z-10"></div>
    <div class="max-w-4xl mx-auto text-center">
        <div class="inline-flex items-center gap-2 bg-purple-500/10 border border-purple-500/20 px-4 py-1.5 rounded-full mb-8 text-purple-400 text-xs font-bold uppercase tracking-widest">
            <i class="mdi mdi-flash"></i> Yeni Oyunlar Yayında
        </div>
        <h1 class="text-5xl md:text-7xl font-extrabold text-white mb-8 tracking-tight leading-[1.1]">
            Zihnini <span class="bg-clip-text text-transparent bg-gradient-to-r from-purple-400 to-pink-400">Meydan Okumaya</span> Hazırla.
        </h1>
        <p class="text-lg md:text-xl text-slate-400 mb-12 max-w-2xl mx-auto leading-relaxed font-medium">
            Kelime hazneni genişlet, stratejik düşün ve toplulukla rekabet et. En sevilen beyin oyunları artık tek adreste.
        </p>
    </div>
</header>
<div class="max-w-6xl mx-auto px-6">
    <div class="flex items-center justify-between mt-12 mb-12">
        <div>
            <h2 class="text-3xl font-bold text-white mb-2">Oyun Kütüphanesi</h2>
            <p class="text-slate-500 font-medium">Popüler ve yakında gelecek tüm oyunlar.</p>
        </div>
        <div class="flex gap-3">
            <div class="bg-purple-500/10 text-purple-400 px-4 py-2 rounded-xl border border-purple-500/20 text-sm font-bold flex items-center gap-2">
                <span class="w-2 h-2 bg-purple-500 rounded-full animate-pulse"></span>
                2 Oyun Mevcut
            </div>
        </div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="gameGrid">
        <div class="game-card group relative p-10 rounded-[32px] border border-purple-500/20 bg-purple-500/[0.02] overflow-hidden" data-title="wordle">
            <div class="absolute top-6 right-6 px-3 py-1 rounded-full bg-purple-500/10 border border-purple-500/20 text-purple-400 text-[10px] font-black uppercase tracking-tighter z-10">
                Popüler
            </div>

            <div class="mb-8 w-16 h-16 bg-purple-500/10 rounded-2xl flex items-center justify-center group-hover:bg-purple-500/20 transition-colors duration-500">
                <i class="mdi mdi-brain text-4xl text-purple-400"></i>
            </div>

            <!-- Stretched Link: Bu 'a' etiketi tüm kartı kapsar -->
            <h3 class="text-3xl font-extrabold text-white mb-4">
                <a href="oyun/wordle" class="hover:text-purple-400 transition-colors after:absolute after:inset-0 after:content-['']">
                    Wordle
                </a>
            </h3>

            <p class="text-slate-400 font-medium mb-10 leading-relaxed">
                6 denemede gizli kelimeyi bul. Her gün yeni bir kelime, yeni bir heyecan.
            </p>

            <div class="flex items-center justify-between pt-6 border-t border-white/5 relative z-10">
                <div class="flex items-center gap-4 text-xs font-bold text-slate-500 uppercase tracking-widest">
                    <span class="flex items-center gap-1.5"><i class="mdi mdi-clock-outline text-lg"></i> 5 Dakika</span>
                </div>

                <a href="oyun/wordle" class="relative z-20 bg-purple-500 group-hover:bg-purple-400 text-white px-8 py-3 rounded-2xl font-extrabold text-sm transition-all shadow-xl shadow-purple-500/30">
                    Hemen Oyna
                </a>
            </div>

            <div class="absolute -bottom-12 -right-12 w-40 h-40 bg-purple-500/5 blur-[40px] rounded-full group-hover:bg-purple-500/10 transition-colors"></div>
        </div>
        <div class="game-card relative p-10 rounded-[32px] border border-white/5 bg-white/[0.01] opacity-60 grayscale cursor-not-allowed overflow-hidden" data-title="tic-tac-toe">
            <div class="absolute top-6 right-6 px-3 py-1 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-500 text-[10px] font-black uppercase tracking-tighter">
                Yakında
            </div>

            <div class="mb-8 w-16 h-16 bg-white/5 rounded-2xl flex items-center justify-center">
                <i class="mdi mdi-controller-classic text-4xl text-amber-400"></i>
            </div>

            <h3 class="text-3xl font-extrabold text-white mb-4">Tic-Tac-Toe</h3>
            <p class="text-slate-400 font-medium mb-10 leading-relaxed text-sm">
                Stratejini geliştir, yapay zekaya karşı X-O-X savaşında kendini kanıtla. Çok yakında!
            </p>

            <div class="flex items-center justify-between pt-6 border-t border-white/5">
                <div class="flex items-center gap-2 text-xs font-bold text-slate-500">
                    <i class="mdi mdi-lock text-lg"></i> Kilitli
                </div>

                <button disabled class="bg-white/5 text-slate-500 px-8 py-3 rounded-2xl font-extrabold text-sm border border-white/10">
                    Hazırlanıyor
                </button>
            </div>
        </div>
        <div class="border-2 border-dashed border-white/5 rounded-[32px] p-10 flex flex-col items-center justify-center text-center group hover:bg-white/[0.02] transition-colors">
            <div class="w-14 h-14 bg-white/5 rounded-full flex items-center justify-center mb-6 text-slate-600 group-hover:text-purple-400 transition-colors">
                <i class="mdi mdi-plus-circle-outline text-3xl"></i>
            </div>
            <h4 class="font-bold text-slate-500 italic text-xl">Daha Fazlası Yolda</h4>
            <p class="text-sm text-slate-600 mt-2 font-medium">Ekibimiz yeni oyunlar üzerinde çalışmaya devam ediyor.</p>
        </div>
    </div>