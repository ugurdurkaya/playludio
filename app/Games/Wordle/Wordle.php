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
        View::render('Games/Wordle/select', [
            'game' => $this->getGameInfo(),
            'slug' => $slug
        ]);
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

        View::render('Games/Wordle/play', [
            'targetLength' => mb_strlen($word, 'UTF-8'),
            'conceptName' => $conceptName
        ]);
    }

    /**
     * Konsepte göre normalizasyon yapar
     * Yabancı konseptlerde Türkçe karakterleri İngilizce'ye çevirir
     */
    private function normalizeForComparison($text, $conceptId)
    {
        // Yabancı kelime konseptleri (esnek eşleşme)
        $foreignConcepts = ['footballers', 'cities'];
        
        if (in_array($conceptId, $foreignConcepts)) {
            // Türkçe karakterleri İngilizce karşılıklarına çevir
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
