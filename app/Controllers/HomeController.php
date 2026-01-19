<?php

namespace App\Controllers;

use App\Core\View;

class HomeController
{
    public function index()
    {
        $seoData = [
            'title' => 'Play Ludio - Eğlenceli Kelime Oyunları | Wordle Türkçe',
            'seo_description' => 'Play Ludio ile Türkçe kelime oyunları oyna! Wordle, kelime bulmaca ve daha fazlası. Ücretsiz, eğlenceli ve eğitici oyunlar.',
            'seo_keywords' => 'wordle türkçe, kelime oyunu, bilgi yarışması, kelime bulmaca, türkçe oyun, online oyun, ücretsiz oyun',
            'og_title' => 'Play Ludio - Türkçe Kelime Oyunları',
            'og_description' => 'Wordle ve daha fazla kelime oyunu ile eğlen, öğren!',
            'og_image' => '/assets/images/og-image.jpg',
            'og_url' => 'https://' . $_SERVER['HTTP_HOST'],
            'twitter_card' => 'summary_large_image',
            'twitter_title' => 'Play Ludio - Türkçe Kelime Oyunları',
            'twitter_description' => 'Wordle ve daha fazla kelime oyunu ile eğlen, öğren!',
            'twitter_image' => '/assets/images/twitter-card.jpg',
            'canonical_url' => 'https://' . $_SERVER['HTTP_HOST'],
            'robots' => 'index, follow',
            'author' => 'Play Ludio',
        ];
        View::render('index', $seoData);
    }
}
