<?php

class Router {
    private $routes = [];

    public function __construct() {
        $this->defineRoutes();
    }

    private function defineRoutes() {
        $this->routes = [
            '/' => ['controller' => 'EventController', 'action' => 'list'],
            '/events' => ['controller' => 'EventController', 'action' => 'list'],
            '/events/details' => ['controller' => 'EventController', 'action' => 'details'],
            '/events/reserve' => ['controller' => 'EventController', 'action' => 'reserve'],
            
            // Routes admin
            '/admin/login' => ['controller' => 'AdminController', 'action' => 'login'],
            '/admin/logout' => ['controller' => 'AdminController', 'action' => 'logout'],
            '/admin/dashboard' => ['controller' => 'AdminController', 'action' => 'dashboard'],
            '/admin/events' => ['controller' => 'AdminController', 'action' => 'listEvents'],
            '/admin/events/create' => ['controller' => 'AdminController', 'action' => 'createEvent'],
            '/admin/events/edit' => ['controller' => 'AdminController', 'action' => 'editEvent'],
            '/admin/events/delete' => ['controller' => 'AdminController', 'action' => 'deleteEvent'],
            '/admin/reservations' => ['controller' => 'AdminController', 'action' => 'listReservations'],
        ];
    }

    public function dispatch($uri) {
        $uri = parse_url($uri, PHP_URL_PATH);
        $uri = rtrim($uri, '/');
        if (empty($uri)) {
            $uri = '/';
        }

        if (isset($this->routes[$uri])) {
            $route = $this->routes[$uri];
            $controllerName = $route['controller'];
            $action = $route['action'];

            $controllerFile = __DIR__ . '/../app/controllers/' . $controllerName . '.php';
            if (file_exists($controllerFile)) {
                require_once $controllerFile;
                $controller = new $controllerName();
                
                if (method_exists($controller, $action)) {
                    $controller->$action();
                } else {
                    $this->notFound();
                }
            } else {
                $this->notFound();
            }
        } else {
            $this->notFound();
        }
    }

    private function notFound() {
        http_response_code(404);
        echo '<h1>404 - Page non trouvée</h1>';
        echo '<p><a href="/">Retour à l\'accueil</a></p>';
    }
}

