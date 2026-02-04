<?php
/**
 * User Model
 * Model สำหรับจัดการข้อมูล users
 * 
 * โครงสร้างตาราง users:
 * - id (INT, PRIMARY KEY, AUTO_INCREMENT)
 * - username (VARCHAR)
 * - password (VARCHAR)
 * - full_name (VARCHAR)
 */
class UserModel extends BaseModel
{
    protected string $table = 'users';
    protected string $primaryKey = 'id';
    protected array $fillable = ['username', 'password', 'full_name'];
    
    /**
     * Find user by username
     */
    public function findByUsername(string $username): ?array
    {
        return $this->findBy('username', $username);
    }
    
    /**
     * Verify password (plain text)
     */
    public function verifyPassword(string $password, string $storedPassword): bool
    {
        return $password === $storedPassword;
    }
}
