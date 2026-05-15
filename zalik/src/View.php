<?php

declare(strict_types=1);

namespace OpenWorld;

final class View
{
    public function __construct(
        private readonly string $pagesPath
    ) {
    }

    public function render(string $template, array $vars = []): string
    {
        extract($vars);

        ob_start();

        include $this->pagesPath . '/' . $template . '.php';

        return ob_get_clean();
    }

    public function renderWithLayout(
    string $template,
    array $vars = [],
    string $layout = 'layout'
    ): string 
    {
        $content = $this->render($template, $vars);

        return $this->render($layout, [
            'content' => $content,
            ...$vars
        ]);
    }
}