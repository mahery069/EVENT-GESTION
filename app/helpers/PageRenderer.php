<?php

namespace app\helpers;

use Flight;

class PageRenderer
{
    public static function render(string $template, array $data = []): void
    {
        $content = Flight::view()->fetch($template, $data);
        Flight::render('layout', array_merge($data, ['content' => $content]));
    }
}
