<?php
namespace Core\View;

use RuntimeException;

class Engine
{
    public function __construct(private readonly string $viewsPath) {}

    public function render(string $view, array $data = []): string
    {
        $file = $this->viewsPath . '/' . str_replace('.', '/', $view) . '.php';

        if (!file_exists($file)) {
            throw new RuntimeException("View not found: {$file}");
        }

        extract($data, EXTR_SKIP);
        ob_start();
        require $file;
        return ob_get_clean();
    }
}
