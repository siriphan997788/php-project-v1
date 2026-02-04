<?php
/**
 * Base Controller
 * Controller หลักที่ทุก Controller จะ extend
 */
class BaseController
{
    protected array $data = [];
    
    /**
     * Check if user is authenticated
     */
    protected function isAuthenticated(): bool
    {
        return isset($_SESSION['user']) && !empty($_SESSION['user']['id']);
    }
    
    /**
     * Get current authenticated user
     */
    protected function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }
    
    /**
     * Require authentication - redirect to login if not authenticated
     */
    protected function requireAuth(): void
    {
        if (!$this->isAuthenticated()) {
            $this->setFlash('error', 'กรุณาเข้าสู่ระบบก่อน');
            $this->redirect('/login');
        }
    }
    
    /**
     * Require guest (not logged in) - redirect to dashboard if already logged in
     */
    protected function requireGuest(): void
    {
        if ($this->isAuthenticated()) {
            $this->redirect('/dashboard');
        }
    }
    
    /**
     * Render a view with optional data
     * 
     * @param string $view View path (e.g., 'home/index')
     * @param array $data Data to pass to view
     * @param string|null $layout Layout to use (null for no layout)
     */
    protected function view(string $view, array $data = [], ?string $layout = 'main'): void
    {
        // Merge data
        $this->data = array_merge($this->data, $data);
        
        // Build view file path
        $viewFile = BASE_PATH . '/views/' . $view . '.php';
        
        if (!file_exists($viewFile)) {
            throw new Exception("View not found: {$view}");
        }
        
        // Render with or without layout
        if ($layout) {
            // Extract data for view
            extract($this->data);
            
            // Capture view content
            ob_start();
            require $viewFile;
            $content = ob_get_clean();
            
            // Extract again to get any data set in view (scripts, styles)
            extract($this->data);
            
            // Load layout with content
            $layoutFile = BASE_PATH . '/views/layouts/' . $layout . '.php';
            if (file_exists($layoutFile)) {
                require $layoutFile;
            } else {
                echo $content;
            }
        } else {
            extract($this->data);
            require $viewFile;
        }
    }
    
    /**
     * Return JSON response
     */
    protected function json(mixed $data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    /**
     * Redirect to another URL
     */
    protected function redirect(string $url): void
    {
        header('Location: ' . BASE_URL . ltrim($url, '/'));
        exit;
    }
    
    /**
     * Redirect back to previous page
     */
    protected function back(): void
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? BASE_URL;
        header('Location: ' . $referer);
        exit;
    }
    
    /**
     * Get POST data
     */
    protected function input(string $key, mixed $default = null): mixed
    {
        return $_POST[$key] ?? $_GET[$key] ?? $default;
    }
    
    /**
     * Get all POST data
     */
    protected function all(): array
    {
        return array_merge($_GET, $_POST);
    }
    
    /**
     * Check if request is POST
     */
    protected function isPost(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }
    
    /**
     * Check if request is AJAX
     */
    protected function isAjax(): bool
    {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }
    
    /**
     * Set flash message to session
     */
    protected function setFlash(string $type, string $message): void
    {
        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message
        ];
    }
    
    /**
     * Get and clear flash message
     */
    protected function getFlash(): ?array
    {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return $flash;
    }
    
    /**
     * Validate CSRF token
     */
    protected function validateCsrf(): bool
    {
        $token = $_POST['_token'] ?? '';
        return hash_equals($_SESSION['_token'] ?? '', $token);
    }
    
    /**
     * Generate CSRF token
     */
    protected function generateCsrf(): string
    {
        if (empty($_SESSION['_token'])) {
            $_SESSION['_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_token'];
    }
}
