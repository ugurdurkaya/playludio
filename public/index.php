<?php

require __DIR__ . '/../vendor/autoload.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

use Dotenv\Dotenv;
use Bramus\Router\Router;

// Load .env
$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

// Initialize Router
$router = new Router();
$router->setBasePath('/');
$router->setNamespace('App\Controllers');

// Routes
$router->get('/', 'HomeController@index');
$router->get('/oyun/(\w+)', 'GameController@detail');
$router->get('/oyun/(\w+)/play', 'GameController@play');

// API Routes - Her oyun kendi API'sini yönetir
$router->post('/api/check-wordle', function() {
    $game = new \App\Games\Wordle\Wordle();
    $game->checkGuessAPI();
});

// Serve game assets (JS, CSS, etc.) from app/Games directory
$router->get('/games/(\w+)/([\w\-\.]+)', function($gameName, $fileName) {
    $filePath = __DIR__ . '/../app/Games/' . ucfirst($gameName) . '/' . $fileName;
    
    if (file_exists($filePath)) {
        $extension = pathinfo($fileName, PATHINFO_EXTENSION);
        $mimeTypes = [
            'js' => 'application/javascript',
            'css' => 'text/css'
        ];
        
        if (isset($mimeTypes[$extension])) {
            header('Content-Type: ' . $mimeTypes[$extension]);
            readfile($filePath);
        } else {
            header('HTTP/1.0 403 Forbidden');
            echo 'File type not allowed';
        }
    } else {
        header('HTTP/1.0 404 Not Found');
        echo '404 - Asset not found: ' . $filePath;
    }
});

// 404 Handler
$router->set404(function() {
    header($_SERVER['SERVER_PROTOCOL'] . ' 404 Not Found');
    echo '404 - Sayfa Bulunamadı';
});

// Run Router
$router->run();
