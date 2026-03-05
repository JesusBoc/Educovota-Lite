<?php

namespace App\Core;

class View
{
    public static function render(string $view, array $data = [], ?string $layout = null)
    {
        extract($data);

        ob_start();
        require __DIR__ . "/../../views/{$view}.php";
        $content = ob_get_clean();

        if ($layout) {
            require __DIR__ . "/../../views/{$layout}.php";
        } else {
            echo $content;
        }
    }
}