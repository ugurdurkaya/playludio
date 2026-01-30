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
            Kelime hazneni genişlet, stratejik düşün ve toplulukla rekabet et. En sevilen akıl oyunları artık tek adreste.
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
                1 Oyun Mevcut
            </div>
        </div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="gameGrid">
        <div class="game-card group relative p-8 rounded-[32px] border border-white/10 bg-slate-900/50 backdrop-blur-xl overflow-hidden transition-all duration-500 hover:border-purple-500/50 hover:shadow-[0_0_40px_-10px_rgba(168,85,247,0.3)] hover:-translate-y-2 cursor-pointer" data-title="wordle">

            <a href="oyun/wordle" class="absolute inset-0 z-20 after:absolute after:inset-0 after:content-['']" aria-label="Wordle Oyna"></a>

            <div class="relative z-10 pointer-events-none">
                <div class="flex justify-between items-start mb-6">
                    <div class="w-14 h-14 bg-purple-500/10 rounded-2xl flex items-center justify-center border border-purple-500/20 group-hover:bg-purple-500 transition-all duration-500 group-hover:scale-110 shadow-lg">
                        <i class="mdi mdi-brain text-3xl text-purple-400 group-hover:text-white transition-colors"></i>
                    </div>

                    <div class="px-3 py-1 rounded-full bg-purple-500/20 border border-purple-500/30 text-purple-300 text-[10px] font-bold uppercase tracking-widest backdrop-blur-md">
                        Popüler
                    </div>
                </div>

                <h3 class="text-2xl font-black text-white mb-2 tracking-tight group-hover:text-purple-400 transition-colors">
                    WORDLE
                </h3>

                <p class="text-slate-400 font-medium text-sm leading-relaxed mb-6 group-hover:text-slate-300 transition-colors">
                    6 denemede gizli kelimeyi bul. Günlük zeka egzersizine hemen başla.
                </p>

                <div class="flex items-center text-purple-400 font-bold text-xs uppercase tracking-widest opacity-0 group-hover:opacity-100 transition-all duration-500 transform translate-y-2 group-hover:translate-y-0">
                    <span>Şimdi Oyna</span>
                    <i class="mdi mdi-chevron-right ml-1 text-lg animate-pulse"></i>
                </div>
            </div>

            <div class="absolute -bottom-16 -right-16 w-48 h-48 bg-purple-600/10 blur-[60px] rounded-full group-hover:bg-purple-600/20 transition-all duration-700 pointer-events-none"></div>
            <div class="absolute -top-16 -left-16 w-32 h-32 bg-blue-600/5 blur-[50px] rounded-full group-hover:bg-blue-600/10 transition-all duration-700 pointer-events-none"></div>
        </div>
        <div class="border-2 border-dashed border-white/5 rounded-[32px] p-10 flex flex-col items-center justify-center text-center group hover:bg-white/[0.02] transition-colors">
            <div class="w-14 h-14 bg-white/5 rounded-full flex items-center justify-center mb-6 text-slate-600 group-hover:text-purple-400 transition-colors">
                <i class="mdi mdi-plus-circle-outline text-3xl"></i>
            </div>
            <h4 class="font-bold text-slate-500 italic text-xl">Daha Fazlası Yolda</h4>
            <p class="text-sm text-slate-600 mt-2 font-medium">Ekibimiz yeni oyunlar üzerinde çalışmaya devam ediyor.</p>
        </div>
    </div>