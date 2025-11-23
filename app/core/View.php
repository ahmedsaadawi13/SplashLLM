<?php
// FILE: /app/core/View.php

class View {

    public static function render($view, $data = [], $layout = 'main') {
        extract($data);

        ob_start();
        require __DIR__ . "/../views/{$view}.php";
        $content = ob_get_clean();

        if ($layout) {
            require __DIR__ . "/../views/layouts/{$layout}.php";
        } else {
            echo $content;
        }
    }

    public static function partial($view, $data = []) {
        extract($data);
        require __DIR__ . "/../views/{$view}.php";
    }
}
