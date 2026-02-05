<?php

class BannerModel extends BaseModel
{
    // ✅ แก้ไข 1: เพิ่ม type 'string' ให้ตรงกับ BaseModel
    protected string $table = 'banner_components';

    // ดึงข้อมูลทั้งหมด
    public function getAllBanners()
    {
        $sql = "SELECT * FROM {$this->table}";
        
        try {
            // ✅ แก้ไข 2: ใช้ $this->db->query() แทน prepare/execute แยกกัน
            // เพื่อให้เข้ากันได้กับ Database Class ที่เราสร้าง
            $stmt = $this->db->query($sql);
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $data = [];
            foreach ($rows as $row) {
                // Decode JSON รูปภาพกลับเป็น Array
                $row['images'] = json_decode($row['images'] ?? '[]', true);
                $data[$row['position']] = $row;
            }
            return $data;
        } catch (PDOException $e) {
            return [];
        }
    }

    // ดึงรูปภาพปัจจุบัน (สำหรับ Slider)
    public function getCurrentImages($position)
    {
        $sql = "SELECT images FROM {$this->table} WHERE position = ?";
        $stmt = $this->db->query($sql, [$position]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return json_decode($row['images'] ?? '[]', true);
    }

    // อัปเดต Slider
    public function updateSlider($title, $btnText, $btnUrl, $images)
    {
        $this->ensureRowExists('main_slider');

        $sql = "UPDATE {$this->table} SET title=?, btn_text=?, btn_url=?, images=? WHERE position='main_slider'";
        // ส่ง params เป็น array เข้าไปใน query เลย
        $this->db->query($sql, [$title, $btnText, $btnUrl, json_encode($images)]);
        return true;
    }

    // อัปเดต Side Banner
    public function updateSideBanner($position, $btnText, $btnUrl, $imageName = null)
    {
        $this->ensureRowExists($position);

        if ($imageName) {
            $sql = "UPDATE {$this->table} SET btn_text=?, btn_url=?, images=? WHERE position=?";
            $this->db->query($sql, [$btnText, $btnUrl, json_encode([$imageName]), $position]);
        } else {
            $sql = "UPDATE {$this->table} SET btn_text=?, btn_url=? WHERE position=?";
            $this->db->query($sql, [$btnText, $btnUrl, $position]);
        }
        return true;
    }

    // สร้าง Row เปล่าๆ ถ้ายังไม่มีใน DB
    private function ensureRowExists($position)
    {
        $sqlCheck = "SELECT id FROM {$this->table} WHERE position = ?";
        $stmt = $this->db->query($sqlCheck, [$position]);
        
        if (!$stmt->fetch()) {
            $sqlInsert = "INSERT INTO {$this->table} (position, images) VALUES (?, '[]')";
            $this->db->query($sqlInsert, [$position]);
        }
    }
}