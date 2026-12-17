<?php

namespace app\Core;

/**
 * Mini application MVC autonome (PHP 7.3 compatible).
 * Remplace FlightPHP sur les environnements où le vendor n'est pas installable.
 * Fournit : router, render(view, data), halt(code, message), run().
 */
class App
{
    protected $router;
    public $viewsPath;

    public function __construct() {
        $this->router = new Router($this);
        $this->viewsPath = __DIR__ . '/../views';
    }

    public function router() {
        return $this->router;
    }

    /**
     * Rend une vue en extrayant les données dans le scope local et en l'affichant.
     */
    public function render($view, $data = []) {
        extract($data);
        $file = $this->viewsPath . '/' . $view . '.php';
        if (!file_exists($file)) {
            $this->halt(404, 'Vue introuvable : ' . $view);
        }
        require $file;
    }

    public function halt($code, $message) {
        http_response_code($code);
        header('Content-Type: text/html; charset=utf-8');
        echo '<h1>' . $code . ' ' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</h1>';
        exit;
    }

    public function run() {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = $_SERVER['REQUEST_URI'];
        if (!$this->router->dispatch($method, $uri)) {
            $this->halt(404, 'Route introuvable.');
        }
    }
}
