<?php

namespace App\Games\Wordle;

use App\Core\View;

class Wordle
{
    private $dataPath;
    private $concepts = [];
    private $conceptsData = [];

    public function __construct()
    {
        $this->dataPath = __DIR__ . '/data/';
        $this->loadConcepts();
    }

    private function loadConcepts()
    {
        $conceptsFile = $this->dataPath . 'concepts.json';
        if (!file_exists($conceptsFile)) {
            throw new \Exception("Concepts file not found: {$conceptsFile}");
        }

        $conceptsJson = file_get_contents($conceptsFile);
        $this->concepts = json_decode($conceptsJson, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \Exception("Error parsing concepts.json: " . json_last_error_msg());
        }
    }

    private function loadConceptData($conceptId)
    {
        if (isset($this->conceptsData[$conceptId])) {
            return $this->conceptsData[$conceptId];
        }

        $concept = null;
        foreach ($this->concepts as $c) {
            if ($c['id'] === $conceptId) {
                $concept = $c;
                break;
            }
        }

        if (!$concept) {
            return null;
        }

        $conceptFile = $this->dataPath . $concept['file'];
        if (!file_exists($conceptFile)) {
            throw new \Exception("Concept data file not found: {$conceptFile}");
        }

        $conceptJson = file_get_contents($conceptFile);
        $conceptData = json_decode($conceptJson, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \Exception("Error parsing {$concept['file']}: " . json_last_error_msg());
        }

        $this->conceptsData[$conceptId] = $conceptData;
        return $conceptData;
    }

    public function getGameInfo()
    {
        return [
            'name' => 'Wordle',
            'concepts' => $this->concepts
        ];
    }

    public function showSelect($slug)
    {
        $seoData = [
            'title' => 'Wordle Türkçe - Konsept Seç | Play Ludio',
            'seo_description' => 'Wordle Türkçe oyna! Klasik kelimeler, futbolcular, şehirler ve daha fazla konsept ile kelime tahmin oyunu. Ücretsiz ve eğlenceli!',
            'seo_keywords' => 'wordle türkçe, wordle konsept, kelime oyunu, futbolcu tahmin, şehir tahmin, kelime bulmaca',
            'og_title' => 'Wordle Türkçe - Konsept Seç',
            'og_description' => 'Farklı konseptlerle Wordle oyna! Klasik kelimeler, futbolcular, şehirler ve daha fazlası.',
            'og_image' => '/assets/images/wordle-og.jpg',
            'og_url' => 'https://' . $_SERVER['HTTP_HOST'] . '/oyun/' . $slug,
            'twitter_card' => 'summary_large_image',
            'twitter_title' => 'Wordle Türkçe - Konsept Seç',
            'twitter_description' => 'Farklı konseptlerle Wordle oyna! Klasik kelimeler, futbolcular, şehirler ve daha fazlası.',
            'twitter_image' => '/assets/images/wordle-twitter.jpg',
            'canonical_url' => 'https://' . $_SERVER['HTTP_HOST'] . '/oyun/' . $slug,
            'robots' => 'index, follow',
            'author' => 'Play Ludio',
            'game' => $this->getGameInfo(),
            'slug' => $slug
        ];
        
        View::render('Games/Wordle/select', $seoData);
    }

    public function play()
    {
        $concept = $_GET['concept'] ?? 'classic';

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $word = $this->getWord($concept);

        if (!$word) {
            echo "Konsept bulunamadı.";
            return;
        }

        $_SESSION['wordle_target'] = $word;
        $_SESSION['wordle_concept'] = $concept; // Konsept ID'sini kaydet

        // Konsept adını bul
        $conceptName = $concept;
        foreach ($this->concepts as $c) {
            if ($c['id'] === $concept) {
                $conceptName = $c['name'];
                break;
            }
        }

        // Konsepte göre SEO bilgilerini oluştur
        $seoData = [
            'title' => "Wordle {$conceptName} - Kelime Tahmin Oyunu | Play Ludio",
            'seo_description' => "{$conceptName} konsepti ile Wordle oyna! 6 denemede doğru kelimeyi tahmin et. Türkçe kelime oyunu, ücretsiz ve eğlenceli.",
            'seo_keywords' => "wordle {$conceptName}, wordle türkçe, {$conceptName} kelime oyunu, kelime tahmin, wordle oyna",
            'og_title' => "Wordle {$conceptName} - Kelime Tahmin Oyunu",
            'og_description' => "{$conceptName} konsepti ile Wordle oyna! 6 denemede doğru kelimeyi tahmin et.",
            'og_image' => '/assets/images/wordle-og.jpg',
            'og_url' => 'https://' . $_SERVER['HTTP_HOST'] . '/oyun/wordle/oyna?concept=' . $concept,
            'twitter_card' => 'summary_large_image',
            'twitter_title' => "Wordle {$conceptName}",
            'twitter_description' => "{$conceptName} konsepti ile Wordle oyna! 6 denemede doğru kelimeyi tahmin et.",
            'twitter_image' => '/assets/images/wordle-twitter.jpg',
            'canonical_url' => 'https://' . $_SERVER['HTTP_HOST'] . '/oyun/wordle/oyna?concept=' . $concept,
            'robots' => 'index, follow',
            'author' => 'Play Ludio',
            'targetLength' => mb_strlen($word, 'UTF-8'),
            'conceptName' => $conceptName
        ];

        View::render('Games/Wordle/play', $seoData);
    }

    /**
     * Konsepte göre normalizasyon yapar
     * Yabancı konseptlerde Türkçe karakterleri İngilizce'ye çevirir
     */
    private function normalizeForComparison($text, $conceptId)
    {
        $foreignConcepts = ['footballers'];
        if (in_array($conceptId, $foreignConcepts)) {
            $text = str_replace(
                ['İ', 'I', 'Ö', 'Ü', 'Ş', 'Ğ', 'Ç'],
                ['I', 'I', 'O', 'U', 'S', 'G', 'C'],
                $text
            );
        }
        return $text;
    }

    public function checkGuess($guess, $target)
    {
        // Session'dan konsept ID'sini al
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $conceptId = $_SESSION['wordle_concept'] ?? 'classic';
        
        // Normalizasyon uygula
        $normalizedGuess = $this->normalizeForComparison($guess, $conceptId);
        $normalizedTarget = $this->normalizeForComparison($target, $conceptId);
        
        $result = [];
        
        // Türkçe karakter desteği için mb_str_split kullan
        $targetChars = mb_str_split($normalizedTarget, 1, 'UTF-8');
        $guessChars = mb_str_split($normalizedGuess, 1, 'UTF-8');
        $targetCounts = array_count_values($targetChars);

        // Önce doğru yerdeki harfleri bul
        for ($i = 0; $i < count($guessChars); $i++) {
            if (isset($targetChars[$i]) && $guessChars[$i] === $targetChars[$i]) {
                $result[$i] = 'correct';
                $targetCounts[$guessChars[$i]]--;
            } else {
                $result[$i] = null;
            }
        }

        // Sonra yanlış yerdeki harfleri bul
        for ($i = 0; $i < count($guessChars); $i++) {
            if ($result[$i] !== 'correct') {
                if (isset($targetCounts[$guessChars[$i]]) && $targetCounts[$guessChars[$i]] > 0) {
                    $result[$i] = 'present';
                    $targetCounts[$guessChars[$i]]--;
                } else {
                    $result[$i] = 'absent';
                }
            }
        }

        return $result;
    }

    /**
     * API endpoint: Tahmin kontrolü
     */
    public function checkGuessAPI()
    {
        header('Content-Type: application/json');
        $input = json_decode(file_get_contents('php://input'), true);
        $guess = mb_strtoupper($input['guess'], 'UTF-8');
        $attemptNumber = $input['attemptNumber'] ?? 0;
        
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $target = $_SESSION['wordle_target'] ?? '';

        if (!$target) {
            echo json_encode(['error' => 'Oyun başlatılmamış.']);
            return;
        }

        $result = $this->checkGuess($guess, $target);

        // Tüm harfler 'correct' ise kazandı
        $isWin = !in_array('present', $result) && !in_array('absent', $result);
        $status = $isWin ? 'win' : 'continue';
        
        // 6. denemeyse ve yanlışsa kaybetti
        if ($status === 'continue' && $attemptNumber >= 5) {
            $status = 'lose';
        }

        echo json_encode([
            'result' => $result,
            'status' => $status,
            'target' => ($status === 'win' || $status === 'lose') ? $target : null
        ]);
    }

    private function getWord($conceptId)
    {
        $conceptData = $this->loadConceptData($conceptId);

        if (!$conceptData || !isset($conceptData['concept_data'])) {
            return null;
        }

        $words = $conceptData['concept_data'];
        return $words[array_rand($words)];
    }
}
