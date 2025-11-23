<?php
// FILE: /app/core/Router.php

class Router {

    private static $routes = [];

    public static function get($uri, $controller, $action) {
        self::$routes['GET'][$uri] = ['controller' => $controller, 'action' => $action];
    }

    public static function post($uri, $controller, $action) {
        self::$routes['POST'][$uri] = ['controller' => $controller, 'action' => $action];
    }

    public static function put($uri, $controller, $action) {
        self::$routes['PUT'][$uri] = ['controller' => $controller, 'action' => $action];
    }

    public static function delete($uri, $controller, $action) {
        self::$routes['DELETE'][$uri] = ['controller' => $controller, 'action' => $action];
    }

    public static function dispatch() {
        $method = Request::method();
        $uri = Request::uri();

        if (!isset(self::$routes[$method])) {
            Response::notFound();
            return;
        }

        foreach (self::$routes[$method] as $route => $handler) {
            $pattern = self::convertToPattern($route);

            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches);

                $controllerName = $handler['controller'];
                $action = $handler['action'];

                if (!file_exists(__DIR__ . "/../controllers/{$controllerName}.php")) {
                    Response::notFound();
                    return;
                }

                require_once __DIR__ . "/../controllers/{$controllerName}.php";

                if (!class_exists($controllerName)) {
                    Response::notFound();
                    return;
                }

                $controller = new $controllerName();

                if (!method_exists($controller, $action)) {
                    Response::notFound();
                    return;
                }

                call_user_func_array([$controller, $action], $matches);
                return;
            }
        }

        Response::notFound();
    }

    private static function convertToPattern($route) {
        $route = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '([a-zA-Z0-9_-]+)', $route);
        return '#^' . $route . '$#';
    }

    public static function loadRoutes($file) {
        require $file;
    }
}
