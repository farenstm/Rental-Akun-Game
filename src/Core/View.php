<?php

namespace Core;

class View {
    public static function render(string $viewPath, array $data = [], string $layout = 'header'): void {
        extract($data);
        
        // Flash messages
        $flashSuccess = $_SESSION['flash_success'] ?? null;
        $flashError = $_SESSION['flash_error'] ?? null;
        unset($_SESSION['flash_success'], $_SESSION['flash_error']);

        $currentUser = Auth::user();
        $csrfToken = Auth::generateCsrfToken();

        $viewFile = __DIR__ . '/../../views/' . $viewPath . '.php';

        if (!file_exists($viewFile)) {
            die("View file not found: views/{$viewPath}.php");
        }

        if ($layout !== 'none') {
            require __DIR__ . '/../../views/layouts/' . $layout . '.php';
            require $viewFile;
            require __DIR__ . '/../../views/layouts/footer.php';
        } else {
            require $viewFile;
        }
    }
}
