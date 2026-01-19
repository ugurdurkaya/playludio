<?php

namespace App\Core;

class View
{
    public static function render($view, $data = [], $layout = 'layout')
    {
        extract($data);
        ob_start();
        $viewPath = __DIR__ . '/../Views/' . $view . '.php';
        if (!file_exists($viewPath)) {
            $viewPath = __DIR__ . '/../' . $view . '.php';
        }
        if (file_exists($viewPath)) {
            require $viewPath;
        } else {
            echo "View not found: " . $view;
        }
        $content = ob_get_clean();
        if ($layout) {
            $layoutPath = __DIR__ . '/../Views/' . $layout . '.php';
            if (file_exists($layoutPath)) {
                require $layoutPath;
            } else {
                echo $content;
            }
        } else {
            echo $content;
        }
    }

    public static function json($data, $status = 200)
    {
        header('Content-Type: application/json');
        http_response_code($status);
        echo json_encode($data);
        exit;
    }
}
