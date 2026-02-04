<?php
/**
 * Application Class
 * Main application handler
 */
class App
{
    private string $url;
    private string $method;
    
    public function __construct()
    {
        $this->url = $this->parseUrl();
        $this->method = $_SERVER['REQUEST_METHOD'];
    }
    
    /**
     * Parse and clean the URL
     */
    private function parseUrl(): string
    {
        $url = $_GET['url'] ?? '';
        $url = rtrim($url, '/');
        $url = filter_var($url, FILTER_SANITIZE_URL);
        
        return '/' . $url;
    }
    
    /**
     * Run the application
     */
    public function run(): void
    {
        $route = Router::match($this->method, $this->url);
        
        if ($route === null) {
            $this->notFound();
            return;
        }
        
        $this->dispatch($route['action'], $route['params']);
    }
    
    /**
     * Dispatch to controller action
     */
    private function dispatch(string $action, array $params): void
    {
        // Parse controller and method
        if (strpos($action, '@') === false) {
            $this->error('Invalid route action format');
            return;
        }
        
        [$controllerName, $methodName] = explode('@', $action);
        
        // Handle namespaced controllers (e.g., Api\UserController)
        if (strpos($controllerName, '\\') !== false) {
            $controllerFile = BASE_PATH . '/controllers/' . str_replace('\\', '/', $controllerName) . '.php';
        } else {
            $controllerFile = BASE_PATH . '/controllers/' . $controllerName . '.php';
        }
        
        // Check if controller exists
        if (!file_exists($controllerFile)) {
            $this->error("Controller not found: {$controllerName}");
            return;
        }
        
        require_once $controllerFile;
        
        // Get full class name
        $className = $controllerName;
        
        // Create controller instance
        if (!class_exists($className)) {
            $this->error("Controller class not found: {$className}");
            return;
        }
        
        $controller = new $className();
        
        // Check if method exists
        if (!method_exists($controller, $methodName)) {
            $this->error("Method not found: {$methodName}");
            return;
        }
        
        // Call the controller method with parameters
        call_user_func_array([$controller, $methodName], $params);
    }
    
    /**
     * Handle 404 Not Found
     */
    private function notFound(): void
    {
        http_response_code(404);
        
        $viewFile = BASE_PATH . '/views/errors/404.php';
        if (file_exists($viewFile)) {
            require_once $viewFile;
        } else {
            echo '<h1>404 - Page Not Found</h1>';
            echo '<p>The requested URL was not found on this server.</p>';
            echo '<a href="' . BASE_URL . '">Go to Homepage</a>';
        }
    }
    
    /**
     * Handle errors
     */
    private function error(string $message): void
    {
        http_response_code(500);
        
        if (defined('DEBUG') && DEBUG) {
            echo '<h1>Error</h1>';
            echo '<p>' . htmlspecialchars($message) . '</p>';
        } else {
            echo '<h1>500 - Internal Server Error</h1>';
            echo '<p>Something went wrong.</p>';
        }
    }
}
