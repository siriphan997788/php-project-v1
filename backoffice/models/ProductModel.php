<?php
/**
 * Product Model
 * 
 * โครงสร้างตาราง products:
 * - id (INT, PRIMARY KEY, AUTO_INCREMENT)
 * - name (VARCHAR)
 * - description (TEXT)
 * - price (DECIMAL)
 * - image (VARCHAR) - ชื่อไฟล์รูป
 * - created_at (DATETIME)
 * - updated_at (DATETIME)
 */
class ProductModel extends BaseModel
{
    protected string $table = 'products';
    protected string $primaryKey = 'id';
    protected array $fillable = ['name', 'description', 'price', 'image', 'created_at', 'updated_at'];
    
    /**
     * Get all products ordered by latest
     */
    public function getAllProducts(): array
    {
        $sql = "SELECT * FROM {$this->table} ORDER BY id DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
}
