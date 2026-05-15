<?php

declare(strict_types=1);

namespace OpenWorld;

final class Router
{
    private const ALLOWED_PAGES = [
        'home',
        'services',
        'contacts'
    ];

    public function __construct(
        private readonly View $view
    ) {
    }

    public function handle(?string $page): void
    {
        $page ??= 'home';

        if (!in_array($page, self::ALLOWED_PAGES, true)) {
            http_response_code(404);

            echo $this->view->renderWithLayout('404');

            return;
        }

        echo $this->view->renderWithLayout($page, [
            'page' => $page
        ]);
    }
}