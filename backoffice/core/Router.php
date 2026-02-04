<?php
/**
 * Router Class
 * จัดการ URL routing ทั้งหมด
 */
class Router
{
    private static array $routes = [];
    private static array $namedRoutes = [];
    
    /**
     * Register GET route
     */
    public static function get(string $path, string $action, ?string $name = null): void
    {
        self::addRoute('GET', $path, $action, $name);
    }
    
    /**
     * Register POST route
     */
    public static function post(string $path, string $action, ?string $name = null): void
    {
        self::addRoute('POST', $path, $action, $name);
    }
    
    /**
     * Register PUT route
     */
    public static function put(string $path, string $action, ?string $name = null): void
    {
        self::addRoute('PUT', $path, $action, $name);
    }
    
    /**
     * Register DELETE route
     */
    public static function delete(string $path, string $action, ?string $name = null): void
    {
        self::addRoute('DELETE', $path, $action, $name);
    }
    
    /**
     * Add route to routes array
     */
    private static function addRoute(string $method, string $path, string $action, ?string $name): void
    {
        // Convert path parameters to regex pattern
        $pattern = preg_replace('/\{([a-zA-Z_]+)\}/', '(?P<$1>[^/]+)', $path);
        $pattern = '#^' . $pattern . '$#';
        
        self::$routes[] = [
            'method' => $method,
            'path' => $path,
            'pattern' => $pattern,
            'action' => $action,
            'name' => $name
        ];
        
        if ($name) {
            self::$namedRoutes[$name] = $path;
        }
    }
    
    /**
     * Get all registered routes
     */
    public static function getRoutes(): array
    {
        return self::$routes;
    }
    
    /**
     * Find matching route for current request
     */
    public static function match(string $method, string $url): ?array
    {
        foreach (self::$routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }
            
            if (preg_match($route['pattern'], $url, $matches)) {
                // Extract named parameters
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                
                return [
                    'action' => $route['action'],
                    'params' => $params
                ];
            }
        }
        
        return null;
    }
    
    /**
     * Generate URL from route name
     */
    public static function url(string $name, array $params = []): string
    {
        if (!isset(self::$namedRoutes[$name])) {
            return '#';
        }
        
        $path = self::$namedRoutes[$name];
        
        foreach ($params as $key => $value) {
            $path = str_replace('{' . $key . '}', $value, $path);
        }
        
        return BASE_URL . ltrim($path, '/');
    }
}
