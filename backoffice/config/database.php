<?php
/**
 * Database Configuration
 * ตั้งค่าการเชื่อมต่อ Database
 */

// Debug mode
define('DEBUG', true);

// Database configuration
define('DB_HOST', 'DB_MYSQL');
define('DB_NAME', 'backoffice_db');
define('DB_USER', 'root');
define('DB_PASS', '1234');
define('DB_CHARSET', 'utf8mb4');

/**
 * Database Connection Class
 */
class Database
{
    private static ?PDO $connection = null;
    
    /**
     * Get database connection (Singleton pattern)
     */
    public static function getConnection(): PDO
    {
        if (self::$connection === null) {
            try {
                $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
                
                $options = [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ];
                
                self::$connection = new PDO($dsn, DB_USER, DB_PASS, $options);
                
            } catch (PDOException $e) {
                if (DEBUG) {
                    die("Database connection failed: " . $e->getMessage());
                } else {
                    die("Database connection failed.");
                }
            }
        }
        
        return self::$connection;
    }
    
    /**
     * Close database connection
     */
    public static function close(): void
    {
        self::$connection = null;
    }
}
