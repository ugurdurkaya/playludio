<div class="flex flex-col items-center justify-center min-h-[85vh] w-full px-2 sm:px-4 py-4">
    <div id="message" class="hidden fixed top-20 bg-slate-100 text-slate-900 px-6 py-3 rounded-lg font-bold shadow-xl z-50"></div>

    <!-- Tutorial Popup -->
    <div id="tutorialModal" class="fixed inset-0 bg-black/80 backdrop-blur-sm z-50 flex items-center justify-center p-4 hidden">
        <div class="bg-slate-800 rounded-3xl max-w-2xl w-full p-8 border border-purple-500/20 shadow-2xl shadow-purple-500/10 relative">
            <!-- Close Button -->
            <button onclick="closeTutorial()" class="absolute top-6 right-6 w-10 h-10 rounded-full bg-slate-700 hover:bg-slate-600 flex items-center justify-center transition-colors">
                <i class="mdi mdi-close text-xl"></i>
            </button>

            <div class="mb-6">
                <h2 class="text-3xl font-bold text-purple-400 mb-2">Nasıl Oynanır?</h2>
                <p class="text-slate-400">Wordle oyununu öğrenmek çok kolay!</p>
            </div>

            <div class="space-y-6 mb-8">
                <!-- Kural 1 -->
                <div class="flex gap-4">
                    <div class="w-12 h-12 rounded-xl bg-purple-500/10 flex items-center justify-center flex-shrink-0">
                        <span class="text-2xl font-bold text-purple-400">1</span>
                    </div>
                    <div>
                        <h3 class="font-bold text-white mb-1">Kelimeyi Tahmin Et</h3>
                        <p class="text-slate-400 text-sm">6 denemede gizli kelimeyi bulmaya çalış. Her tahmin geçerli bir kelime olmalı.</p>
                    </div>
                </div>

                <!-- Kural 2 -->
                <div class="flex gap-4">
                    <div class="w-12 h-12 rounded-xl bg-purple-500/10 flex items-center justify-center flex-shrink-0">
                        <span class="text-2xl font-bold text-purple-400">2</span>
                    </div>
                    <div>
                        <h3 class="font-bold text-white mb-1">Renkleri Takip Et</h3>
                        <p class="text-slate-400 text-sm mb-3">Her tahmin sonrası kutucukların rengi değişir:</p>
                        <div class="space-y-2">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-green-600 rounded flex items-center justify-center font-bold text-sm">A</div>
                                <span class="text-sm text-slate-300">Harf doğru yerde</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-yellow-600 rounded flex items-center justify-center font-bold text-sm">B</div>
                                <span class="text-sm text-slate-300">Harf var ama yanlış yerde</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-slate-700 rounded flex items-center justify-center font-bold text-sm">C</div>
                                <span class="text-sm text-slate-300">Harf kelimede yok</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kural 3 -->
                <div class="flex gap-4">
                    <div class="w-12 h-12 rounded-xl bg-purple-500/10 flex items-center justify-center flex-shrink-0">
                        <span class="text-2xl font-bold text-purple-400">3</span>
                    </div>
                    <div>
                        <h3 class="font-bold text-white mb-1">Klavye Renkleri</h3>
                        <p class="text-slate-400 text-sm">Kullandığın harfler klavyede de renklenecek. Böylece hangi harfleri denediğini görebilirsin.</p>
                    </div>
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex gap-3">
                <button onclick="closeTutorial()" class="flex-1 bg-slate-700 hover:bg-slate-600 text-white py-3 px-6 rounded-xl font-bold transition-colors">
                    Kapat
                </button>
                <button onclick="closeTutorialForever()" class="flex-1 bg-purple-500 hover:bg-purple-400 text-white py-3 px-6 rounded-xl font-bold transition-colors">
                    Anladım, Bir Daha Gösterme
                </button>
            </div>
        </div>
    </div>

    <!-- Game Over Modal -->
    <div id="gameOverModal" class="fixed inset-0 bg-black/90 backdrop-blur-sm z-50 flex items-center justify-center p-4 hidden">
        <div class="bg-slate-800 rounded-3xl max-w-md w-full p-8 border border-purple-500/20 shadow-2xl shadow-purple-500/10 text-center">
            <div id="gameOverIcon" class="mb-6">
                <!-- Icon will be inserted by JS -->
            </div>

            <h2 id="gameOverTitle" class="text-3xl font-bold text-white mb-4">
                <!-- Title will be inserted by JS -->
            </h2>

            <p id="gameOverMessage" class="text-slate-300 text-lg mb-8">
                <!-- Message will be inserted by JS -->
            </p>

            <div class="flex gap-3">
                <button onclick="window.location.href='/'" class="flex-1 bg-slate-700 hover:bg-slate-600 text-white py-3 px-6 rounded-xl font-bold transition-colors">
                    Ana Sayfa
                </button>
                <button onclick="location.reload()" class="flex-1 bg-purple-500 hover:bg-purple-400 text-white py-3 px-6 rounded-xl font-bold transition-colors">
                    Yeniden Oyna
                </button>
            </div>
        </div>
    </div>
    <div class="mt-2 sm:mt-4 md:mt-6 text-center">
        <h2 class="text-xl sm:text-2xl md:text-3xl font-bold bg-clip-text bg-gradient-to-r text-purple-400">
            WORDLE - <?= strtoupper($conceptName) ?>
        </h2>
        <p class="text-slate-500 text-xs sm:text-sm md:text-base mt-1"><?= $targetLength ?> Harfli</p>
    </div>
    <!-- Responsive grid: farklı harf sayıları için farklı boyutlar -->
    <div id="board" class="grid gap-1 sm:gap-2 md:gap-2.5 mb-4 sm:mb-6 md:mb-8 p-2 sm:p-3 md:p-4 w-full mx-auto" style="max-width: fit-content;" data-length="<?= $targetLength ?>"></div>
    <!-- Mobil uyumlu klavye -->
    <div id="keyboard" class="w-full max-w-2xl px-1 sm:px-2 pb-safe">
        <?php
        $rows = ['QWERTYUIOPĞÜ', 'ASDFGHJKLŞİ', 'ZXCVBNMÖÇ'];
        foreach ($rows as $row): ?>
            <div class="flex justify-center gap-1 sm:gap-1.5 mb-1.5 sm:mb-2">
                <?php if ($row === $rows[2]): ?>
                    <button onclick="game.handleKey('ENTER')" class="px-3 sm:px-4 py-4 sm:py-5 rounded font-bold bg-slate-600 hover:bg-slate-500 active:bg-slate-400 text-sm sm:text-base select-none">ENTER</button>
                <?php endif; ?>
                <?php foreach (str_split_unicode($row) as $key): ?>
                    <button onclick="game.handleKey('<?= $key ?>')" class="w-9 h-14 sm:w-11 sm:h-16 rounded font-bold bg-slate-700 hover:bg-slate-600 active:bg-slate-500 text-base sm:text-lg transition-colors select-none" data-key="<?= $key ?>">
                        <?= $key ?>
                    </button>
                <?php endforeach; ?>
                <?php if ($row === $rows[2]): ?>
                    <button onclick="game.handleKey('BACKSPACE')" class="px-3 sm:px-4 py-4 sm:py-5 rounded font-bold bg-slate-600 hover:bg-slate-500 active:bg-slate-400 text-sm sm:text-base select-none">⌫</button>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<script src="/games/wordle/wordle.js"></script>
<script>
    const targetLength = <?= $targetLength ?>;
    const game = new WordleGame(targetLength);

    // Mobil cihazlarda fiziksel klavyeyi devre dışı bırak
    const isMobile = /iPhone|iPad|iPod|Android/i.test(navigator.userAgent);
    if (isMobile) {
        // Input elementlerini engelle
        document.addEventListener('focusin', (e) => {
            if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA') {
                e.target.blur();
            }
        });

        // Fiziksel klavye eventlerini devre dışı bırak
        document.removeEventListener('keydown', game.physicalKeyboardHandler);

        // Klavye butonlarına touchstart event'i ekle (daha hızlı tepki için)
        document.querySelectorAll('#keyboard button').forEach(button => {
            button.addEventListener('touchstart', (e) => {
                e.preventDefault(); // onclick'in de çalışmasını engelle
                button.click(); // onclick event'ini tetikle
            }, { passive: false });
        });
    }

    // Tutorial Popup Functions
    function showTutorial() {
        document.getElementById('tutorialModal').classList.remove('hidden');
    }

    function closeTutorial() {
        document.getElementById('tutorialModal').classList.add('hidden');
    }

    function closeTutorialForever() {
        localStorage.setItem('wordle_tutorial_seen', 'true');
        closeTutorial();
    }
    window.addEventListener('DOMContentLoaded', () => {
        const tutorialSeen = localStorage.getItem('wordle_tutorial_seen');
        if (!tutorialSeen) {
            setTimeout(() => showTutorial(), 500);
        }
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeTutorial();
        }
    });
</script>
<?php
function str_split_unicode($str, $l = 0)
{
    if ($l > 0) {
        $ret = array();
        $len = mb_strlen($str, "UTF-8");
        for ($i = 0; $i < $len; $i += $l) {
            $ret[] = mb_substr($str, $i, $l, "UTF-8");
        }
        return $ret;
    }
    return preg_split("//u", $str, -1, PREG_SPLIT_NO_EMPTY);
}
?>