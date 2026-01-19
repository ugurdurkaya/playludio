<?php

namespace App\Controllers;

/**
 * Genel oyun controller'ı
 * Her oyun kendi sınıfında (app/Games/) yönetilir
 */
class GameController
{
    private $games = [
        'wordle' => \App\Games\Wordle\Wordle::class,
    ];

    /**
     * Oyun konsept seçim sayfası
     */
    public function detail($slug)
    {
        if (!isset($this->games[$slug])) {
            echo "Oyun bulunamadı.";
            return;
        }
        $gameClass = $this->games[$slug];
        $game = new $gameClass();
        $game->showSelect($slug);
    }

    /**
     * Oyun oynama sayfası
     */
    public function play($slug)
    {
        if (!isset($this->games[$slug])) {
            echo "Oyun bulunamadı.";
            return;
        }
        $gameClass = $this->games[$slug];
        $game = new $gameClass();
        $game->play();
    }
}
