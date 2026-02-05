<?php
/**
 * Database Configuration
 * เก็บค่าการตั้งค่าเชื่อมต่อฐานข้อมูล
 */

// Debug mode (เปิด true ตอนแก้โค้ด / ปิด false ตอนใช้งานจริง)
define('DEBUG', true);

// Database Credentials
define('DB_HOST', 'DB_MYSQL'); // ชื่อ Service ใน Docker Compose
define('DB_NAME', 'backoffice_db');
define('DB_USER', 'root');
define('DB_PASS', '1234');
define('DB_CHARSET', 'utf8mb4');