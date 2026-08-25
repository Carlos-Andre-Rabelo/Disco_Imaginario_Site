<?php
declare(strict_types=1);

namespace App\Core;

use RuntimeException;

class View
{
    private static string $viewsPath = __DIR__ . '/../../views/';

    public static function render(string $view, array $data = [], ?string $layout = 'main'): void
    {
        $viewFile = self::$viewsPath . str_replace('.', '/', $view) . '.php';

        if (!file_exists($viewFile)) {
            throw new RuntimeException("View não encontrada: {$viewFile}");
        }

        // Extrai dados para que fiquem disponíveis na view e no layout
        extract($data);

        // Inicia buffer para a view
        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        // Se layout for especificado, inclui o layout principal
        if ($layout !== null && $layout !== '') {
            $layoutFile = self::$viewsPath . "layouts/{$layout}.php";
            if (file_exists($layoutFile)) {
                require $layoutFile;
                return;
            }
        }

        echo $content;
    }
}
