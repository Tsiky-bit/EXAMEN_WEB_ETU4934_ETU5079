<?php

namespace app\Core;

/**
 * Petit routeur HTTP : routes statiques et paramètres nommés @nom ou @nom:[regex].
 */
class Router
{
    protected $app;
    protected $routes = [];

    public function __construct($app) {
        $this->app = $app;
    }

    public function get($pattern, $callable) {
        $this->routes['GET'][$pattern] = $callable;
    }

    public function dispatch($method, $uri) {
        $path = parse_url($uri, PHP_URL_PATH);
        if (!isset($this->routes[$method])) {
            return false;
        }
        foreach ($this->routes[$method] as $pattern => $callable) {
            $rx = $this->patternToRegex($pattern);
            if (preg_match($rx, $path, $matches)) {
                $params = [];
                foreach ($matches as $key => $val) {
                    if (is_string($key)) {
                        $params[$key] = $val;
                    }
                }
                try {
                    if (is_array($callable) && isset($callable[0], $callable[1])) {
                        $controller = new $callable[0]($this->app);
                        call_user_func([$controller, $callable[1]], ...array_values($params));
                    } else {
                        call_user_func($callable, ...array_values($params));
                    }
                    return true;
                } catch (\Throwable $e) {
                    throw $e;
                }
            }
        }
        return false;
    }

    protected function patternToRegex($pattern) {
        $rx = preg_replace_callback(
            '/@(\w+)(?::\[([^\]]+)\]([?*+]+)?)?/',
            function ($m) {
                $name = $m[1];
                $re = isset($m[2]) ? '[' . $m[2] . ']' : '[^/]+';
                $re .= isset($m[3]) ? $m[3] : '+';
                return '(?P<' . $name . '>' . $re . ')';
            },
            $pattern
        );
        return '#^' . $rx . '$#';
    }
}
