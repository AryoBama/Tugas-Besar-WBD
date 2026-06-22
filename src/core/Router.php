<?php

namespace App\Core;

/**
 * Router Class
 * Handles URL routing and dispatching
 */

class Router {
    private array $routes = [];
    private string $notFoundPath;
    
    public function __construct(string $notFoundPath = '/404') {
        $this->notFoundPath = $notFoundPath;
    }
    
    public function add(string $method, string $path, callable|array $handler, array $middlewares = []): void {
        $this->routes[] = [
            'method' => strtoupper($method),
            'path' => $path,
            'handler' => $handler,
            'middlewares' => $middlewares
        ];
    }
    
    public function get(string $path, callable|array $handler, array $middlewares = []): void {
        $this->add('GET', $path, $handler, $middlewares);
    }
    
    public function post(string $path, callable|array $handler, array $middlewares = []): void {
        $this->add('POST', $path, $handler, $middlewares);
    }
    
    public function dispatch(): void {
        $method = $_SERVER['REQUEST_METHOD'];
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        
        // Remove trailing slash
        $path = rtrim($path, '/');
        if (empty($path)) $path = '/';
        
        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }
            
            // Convert route parameters to regex pattern
            $pattern = preg_replace('/\{([^}]+)\}/', '(?P<\1>[^/]+)', $route['path']);
            $pattern = "#^{$pattern}$#";
            
            if (preg_match($pattern, $path, $matches)) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                
                // Run middlewares first
                if (isset($route['middlewares'])) {
                    foreach ($route['middlewares'] as $middleware) {
                        if (is_array($middleware)) {
                            [$class, $args] = $middleware;
                            $class::handle($args);
                        } else {
                            $middleware::handle();
                        }
                    }
                }
                
                // Then execute the handler
                if (is_array($route['handler'])) {
                    [$class, $method] = $route['handler'];
                    $controller = new $class();
                    $controller->$method($params);
                } else {
                    call_user_func($route['handler'], $params);
                }
                return;
            }
        }
        
        // If no route matches, handle 404
        header("HTTP/1.0 404 Not Found");
        require BASE_PATH . '/src/views/errors/404.php';
    }
}