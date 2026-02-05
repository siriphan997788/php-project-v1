<?php
/**
 * Base Model
 * Model หลักที่ทุก Model จะ extend
 */
class BaseModel
{
    // แก้ไข: ลบคำว่า PDO ออก เพราะตอนนี้ $this->db คือ Object ของ Class DatabaseWrapper
    protected $db;
    
    protected string $table = '';
    protected string $primaryKey = 'id';
    protected array $fillable = [];
    
    public function __construct()
    {
        // แก้ไข: เปลี่ยนเป็น new Database() ตามโครงสร้างใหม่
        $this->db = new Database();
    }
    
    /**
     * Get all records
     */
    public function all(): array
    {
        $sql = "SELECT * FROM {$this->table}";
        // เรียกใช้ query ของ Class Database
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Find record by primary key
     */
    public function find(int|string $id): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = :id LIMIT 1";
        // ใช้ query() ส่ง params ไปทีเดียว
        $stmt = $this->db->query($sql, ['id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }
    
    /**
     * Find record by condition
     */
    public function findBy(string $column, mixed $value): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$column} = :value LIMIT 1";
        $stmt = $this->db->query($sql, ['value' => $value]);
        $result = $stmt->fetch();
        return $result ?: null;
    }
    
    /**
     * Get records by condition
     */
    public function where(string $column, mixed $value): array
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$column} = :value";
        $stmt = $this->db->query($sql, ['value' => $value]);
        return $stmt->fetchAll();
    }
    
    /**
     * Create new record
     */
    public function create(array $data): int|string
    {
        // Filter only fillable fields
        $data = array_intersect_key($data, array_flip($this->fillable));
        
        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        
        $sql = "INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})";
        
        // Execute Query
        $this->db->query($sql, $data);
        
        return $this->db->lastInsertId();
    }
    
    /**
     * Update record
     */
    public function update(int|string $id, array $data): bool
    {
        // Filter only fillable fields
        $data = array_intersect_key($data, array_flip($this->fillable));
        
        $setParts = [];
        foreach (array_keys($data) as $column) {
            $setParts[] = "{$column} = :{$column}";
        }
        $setClause = implode(', ', $setParts);
        
        $sql = "UPDATE {$this->table} SET {$setClause} WHERE {$this->primaryKey} = :id";
        $data['id'] = $id;
        
        $stmt = $this->db->query($sql, $data);
        return $stmt->rowCount() > 0; // เช็คว่ามีการแก้ไขจริงไหม (optional) หรือ return true ก็ได้
    }
    
    /**
     * Delete record
     */
    public function delete(int|string $id): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE {$this->primaryKey} = :id";
        $stmt = $this->db->query($sql, ['id' => $id]);
        return $stmt->rowCount() > 0;
    }
    
    /**
     * Count records
     */
    public function count(): int
    {
        $sql = "SELECT COUNT(*) as count FROM {$this->table}";
        $stmt = $this->db->query($sql);
        return (int) $stmt->fetch()['count'];
    }
    
    /**
     * Execute raw query (Select)
     */
    public function query(string $sql, array $params = []): array
    {
        $stmt = $this->db->query($sql, $params);
        return $stmt->fetchAll();
    }
    
    /**
     * Execute raw statement (INSERT, UPDATE, DELETE)
     */
    public function execute(string $sql, array $params = []): bool
    {
        $this->db->query($sql, $params);
        return true;
    }
    
    /**
     * Paginate results
     */
    public function paginate(int $page = 1, int $perPage = 10): array
    {
        $offset = ($page - 1) * $perPage;
        $total = $this->count();
        $totalPages = ceil($total / $perPage);
        
        // หมายเหตุ: LIMIT/OFFSET ใน PDO บางครั้งมีปัญหากับการ bind param แบบ string
        // เราจึงใส่ค่า int ลงใน string SQL โดยตรง (ปลอดภัยเพราะเรา cast (int) มาแล้ว)
        $sql = "SELECT * FROM {$this->table} LIMIT $perPage OFFSET $offset";
        
        $stmt = $this->db->query($sql);
        
        return [
            'data' => $stmt->fetchAll(),
            'total' => $total,
            'per_page' => $perPage,
            'current_page' => $page,
            'total_pages' => $totalPages,
            'has_more' => $page < $totalPages
        ];
    }
}