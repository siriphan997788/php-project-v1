<?php
// backoffice/core/Database.php

class Database
{
    private $connection; // ไม่ใช้ static แล้ว

    public function __construct()
    {
        try {
            // ดึงค่า Config มาใช้ได้เลย เพราะ index.php โหลด config มาก่อนแล้ว
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            $this->connection = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }

    // ฟังก์ชัน query ที่ขาดหายไป จนทำให้เกิด Error
    public function query($sql, $params = [])
    {
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            die("Query Failed: " . $e->getMessage());
        }
    }
    
    // เผื่อไว้ใช้
    public function lastInsertId() {
        return $this->connection->lastInsertId();
    }
}