class WordleGame {
    constructor(targetLength) {
        this.targetLength = targetLength;
        this.currentRow = 0;
        this.currentTile = 0;
        this.isGameOver = false;
        this.guesses = []; // Start with first row
        this.keyboardState = {}; // Klavye durumlarını takip et
        
        this.init();
    }

    // Türkçe karakterler için özel toUpperCase
    toTurkishUpper(str) {
        const turkishMap = {
            'i': 'İ',
            'ı': 'I',
            'ş': 'Ş',
            'ğ': 'Ğ',
            'ü': 'Ü',
            'ö': 'Ö',
            'ç': 'Ç'
        };
        
        return str.split('').map(char => {
            return turkishMap[char] || char.toUpperCase();
        }).join('');
    }

    init() {
        this.createGrid();
        this.createKeyboard();
        document.addEventListener('keydown', (e) => this.handleKey(e.key));
    }

    createGrid() {
        const board = document.getElementById('board');
        board.style.gridTemplateColumns = `repeat(${this.targetLength}, 1fr)`;
        
        // 6 deneme hakkı
        for (let i = 0; i < 6; i++) {
            for (let j = 0; j < this.targetLength; j++) {
                const tile = document.createElement('div');
                tile.id = `tile-${i}-${j}`;
                tile.className = 'w-14 h-14 border-2 border-slate-600 flex items-center justify-center text-3xl font-bold uppercase transition-all duration-300';
                board.appendChild(tile);
            }
        }
    }

    createKeyboard() {
        // Basit QWERTY klavye
        const keys = [
            'QWERTYUIOPĞÜ',
            'ASDFGHJKLŞİ',
            'ZXCVBNMÖÇ'
        ];
        // Klavye oluşturma mantığı view tarafında da yapılabilir veya burada dinamik eklenebilir.
        // Şimdilik view tarafında HTML olarak ekleyip event listener bağlayacağız.
    }

    handleKey(key) {
        if (this.isGameOver) return;
        
        key = this.toTurkishUpper(key);
        
        if (key === 'ENTER') {
            this.submitGuess();
        } else if (key === 'BACKSPACE') {
            this.deleteLetter();
        } else if (/^[A-ZĞÜŞİÖÇ]$/.test(key)) {
            this.addLetter(key);
        }
    }

    addLetter(letter) {
        if (this.currentTile < this.targetLength) {
            const tile = document.getElementById(`tile-${this.currentRow}-${this.currentTile}`);
            tile.textContent = letter;
            tile.classList.add('border-slate-400', 'animate-pulse');
            tile.setAttribute('data-letter', letter);
            
            if (!this.guesses[this.currentRow]) {
                this.guesses[this.currentRow] = [];
            }
            this.guesses[this.currentRow].push(letter);
            this.currentTile++;
        }
    }

    deleteLetter() {
        if (this.currentTile > 0) {
            this.currentTile--;
            const tile = document.getElementById(`tile-${this.currentRow}-${this.currentTile}`);
            tile.textContent = '';
            tile.classList.remove('border-slate-400', 'animate-pulse');
            tile.removeAttribute('data-letter');
            this.guesses[this.currentRow].pop();
        }
    }

    submitGuess() {
        // Array'deki eleman sayısını kontrol et (Türkçe karakter desteği için)
        const currentGuessLength = this.guesses[this.currentRow] ? this.guesses[this.currentRow].length : 0;
        
        if (currentGuessLength !== this.targetLength) {
            this.showMessage('Yetersiz harf!');
            return;
        }

        const guess = this.guesses[this.currentRow].join('');
        
        // Backend'e kontrol et
        fetch('/api/check-wordle', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ 
                guess: guess,
                attemptNumber: this.currentRow
            })
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            this.updateBoard(data.result);
            this.updateKeyboard(guess, data.result);
            
            if (data.status === 'win') {
                setTimeout(() => this.showGameOverModal(true, data.target, this.currentRow + 1), 1500);
                this.isGameOver = true;
            } else if (data.status === 'lose') {
                setTimeout(() => this.showGameOverModal(false, data.target, 6), 1500);
                this.isGameOver = true;
            } else {
                this.currentRow++;
                this.currentTile = 0;
            }
        })
        .catch(error => {
            console.error('Fetch error:', error);
            this.showMessage('Bir hata oluştu!');
        });
    }

    showGameOverModal(isWin, targetWord, attempts) {
        const modal = document.getElementById('gameOverModal');
        const title = document.getElementById('gameOverTitle');
        const message = document.getElementById('gameOverMessage');
        const icon = document.getElementById('gameOverIcon');
        
        if (isWin) {
            title.textContent = 'Tebrikler! 🎉';
            message.textContent = `${attempts} denemede "${targetWord}" kelimesini buldun!`;
            icon.innerHTML = '<i class="mdi mdi-trophy text-6xl text-yellow-400"></i>';
        } else {
            title.textContent = 'Oyun Bitti!';
            message.textContent = `Doğru kelime: "${targetWord}"`;
            icon.innerHTML = '<i class="mdi mdi-emoticon-sad text-6xl text-slate-400"></i>';
        }
        
        modal.classList.remove('hidden');
    }

    updateBoard(result) {
        result.forEach((status, index) => {
            const tile = document.getElementById(`tile-${this.currentRow}-${index}`);
            setTimeout(() => {
                tile.classList.add('flip-vertical-right'); // Animasyon sınıfı
                if (status === 'correct') { // Yeşil
                    tile.classList.add('bg-green-600', 'border-green-600');
                } else if (status === 'present') { // Sarı
                    tile.classList.add('bg-yellow-600', 'border-yellow-600');
                } else { // Gri
                    tile.classList.add('bg-slate-700', 'border-slate-700');
                }
            }, index * 300);
        });
    }

    updateKeyboard(guess, result) {
        // Türkçe karakter desteği için Array.from kullan
        const letters = Array.from(guess);
        
        letters.forEach((letter, index) => {
            const status = result[index];
            const keyButton = document.querySelector(`[data-key="${letter}"]`);
            
            if (!keyButton) {
                console.log('Key button not found for:', letter);
                return;
            }
            
            // Öncelik sırası: correct > present > absent
            const currentState = this.keyboardState[letter];
            
            if (status === 'correct') {
                this.keyboardState[letter] = 'correct';
                keyButton.classList.remove('bg-slate-700', 'bg-yellow-600', 'bg-red-600');
                keyButton.classList.add('bg-green-600', 'text-white');
            } else if (status === 'present' && currentState !== 'correct') {
                this.keyboardState[letter] = 'present';
                keyButton.classList.remove('bg-slate-700', 'bg-red-600');
                keyButton.classList.add('bg-yellow-600', 'text-white');
            } else if (status === 'absent' && !currentState) {
                this.keyboardState[letter] = 'absent';
                keyButton.classList.remove('bg-slate-700');
                keyButton.classList.add('bg-red-600', 'text-white', 'opacity-60');
            }
        });
    }
    
    showMessage(msg, persist = false) {
        const el = document.getElementById('message');
        el.textContent = msg;
        el.classList.remove('hidden');
        if(!persist) setTimeout(() => el.classList.add('hidden'), 2000);
    }
}
