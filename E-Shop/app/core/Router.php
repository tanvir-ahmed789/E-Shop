<?php

class Router {
    private $routes = [];
    private $currentRoute = [];
    
    public function get($path, $callback) {
        $this->routes['GET'][$path] = $callback;
    }
    
    public function post($path, $callback) {
        $this->routes['POST'][$path] = $callback;
    }
    
    public function put($path, $callback) {
        $this->routes['PUT'][$path] = $callback;
    }
    
    public function delete($path, $callback) {
        $this->routes['DELETE'][$path] = $callback;
    }
    
    public function dispatch() {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $uri = rtrim($uri, '/') ?: '/';
        
        $basePath = '/project1/ecommerce/public';
        if (strpos($uri, $basePath) === 0) {
            $uri = substr($uri, strlen($basePath));
            $uri = $uri ?: '/';
        }
        
        if ($method === 'POST' && isset($_POST['_method'])) {
            $method = strtoupper($_POST['_method']);
        }
        
        foreach ($this->routes[$method] ?? [] as $route => $callback) {
            $pattern = $this->convertToRegex($route);
            
            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches);
                
                $params = [];
                $routeParts = explode('/', ltrim($route, '/'));
                $uriParts = explode('/', ltrim($uri, '/'));
                
                foreach ($routeParts as $key => $part) {
                    if (strpos($part, ':') === 0) {
                        $params[substr($part, 1)] = $uriParts[$key] ?? null;
                    }
                }
                
                $this->currentRoute = [
                    'uri' => $uri,
                    'method' => $method,
                    'params' => $params
                ];
                
                if (is_callable($callback)) {
                    return call_user_func_array($callback, $params);
                }
                
                if (is_string($callback)) {
                    return $this->renderController($callback, $params);
                }
                
                if (is_array($callback)) {
                    list($controller, $action) = $callback;
                    $controllerInstance = new $controller();
                    return call_user_func_array([$controllerInstance, $action], $params);
                }
            }
        }
        
        $this->handle404();
    }
    
    private function convertToRegex($route) {
        $pattern = preg_replace('/\/:([a-zA-Z0-9_]+)/', '/?([^/]+)?', $route);
        return '#^' . $pattern . '$#';
    }
    
    private function renderController($callback, $params) {
        $parts = explode('@', $callback);
        $controller = $parts[0];
        $action = $parts[1];
        
        $controllerFile = CONTROLLERS_PATH . $controller . '.php';
        
        if (!file_exists($controllerFile)) {
            $this->handle404();
            return;
        }
        
        require_once $controllerFile;
        $controllerInstance = new $controller();
        
        if (!method_exists($controllerInstance, $action)) {
            $this->handle404();
            return;
        }
        
        return call_user_func_array([$controllerInstance, $action], $params);
    }
    
    private function handle404() {
        http_response_code(404);
        echo "<h1>404 - Page Not Found</h1>";
        echo "<p>The page you are looking for does not exist.</p>";
        exit();
    }
    
    public function getCurrentRoute() {
        return $this->currentRoute;
    }
}
