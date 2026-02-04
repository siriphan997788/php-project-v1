<?php
/**
 * Product Controller
 * CRUD สินค้า พร้อมอัพโหลดรูป
 */
class ProductController extends AuthenticatedController
{
    private ProductModel $productModel;
    private string $uploadPath;
    private string $uploadUrl;
    private int $maxFileSize = 2 * 1024 * 1024; // 2MB
    
    public function __construct()
    {
        parent::__construct();
        $this->productModel = new ProductModel();
        $this->uploadPath = BASE_PATH . '/uploads/products/';
        $this->uploadUrl = BASE_URL . 'uploads/products/';
        
        // สร้างโฟลเดอร์ถ้ายังไม่มี
        if (!is_dir($this->uploadPath)) {
            mkdir($this->uploadPath, 0755, true);
        }
    }
    
    /**
     * แสดงรายการสินค้าทั้งหมด
     */
    public function index(): void
    {
        $products = $this->productModel->getAllProducts();
        
        $this->view('products/index', [
            'title' => 'จัดการสินค้า',
            'products' => $products,
            'uploadUrl' => $this->uploadUrl,
            '_token' => $this->generateCsrf()
        ]);
    }
    
    /**
     * แสดงฟอร์มเพิ่มสินค้า
     */
    public function create(): void
    {
        $this->view('products/create', [
            'title' => 'เพิ่มสินค้า',
            '_token' => $this->generateCsrf(),
            'maxFileSize' => $this->maxFileSize
        ]);
    }
    
    /**
     * บันทึกสินค้าใหม่
     */
    public function store(): void
    {
        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid CSRF token');
            $this->back();
            return;
        }
        
        // ตรวจสอบ upload error
        $uploadError = $this->checkUploadError('image');
        if ($uploadError) {
            $this->setFlash('error', $uploadError);
            $this->back();
            return;
        }
        
        $name = $this->input('name');
        $description = $this->input('description');
        $price = $this->input('price');
        
        if (empty($name) || empty($price)) {
            $this->setFlash('error', 'กรุณากรอกชื่อสินค้าและราคา');
            $this->back();
            return;
        }
        
        // อัพโหลดรูป
        $imageResult = $this->uploadImage('image');
        if ($imageResult['error']) {
            $this->setFlash('error', $imageResult['error']);
            $this->back();
            return;
        }
        
        $data = [
            'name' => $name,
            'description' => $description,
            'price' => $price,
            'image' => $imageResult['filename'],
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        try {
            $this->productModel->create($data);
            $this->setFlash('success', 'เพิ่มสินค้าสำเร็จ');
            $this->redirect('/products');
        } catch (Exception $e) {
            $this->setFlash('error', 'เกิดข้อผิดพลาด: ' . $e->getMessage());
            $this->back();
        }
    }
    
    /**
     * แสดงรายละเอียดสินค้า
     */
    public function show(string $id): void
    {
        $product = $this->productModel->find($id);
        
        if (!$product) {
            $this->setFlash('error', 'ไม่พบสินค้า');
            $this->redirect('/products');
            return;
        }
        
        $this->view('products/show', [
            'title' => 'รายละเอียดสินค้า',
            'product' => $product,
            'uploadUrl' => $this->uploadUrl
        ]);
    }
    
    /**
     * แสดงฟอร์มแก้ไขสินค้า
     */
    public function edit(string $id): void
    {
        $product = $this->productModel->find($id);
        
        if (!$product) {
            $this->setFlash('error', 'ไม่พบสินค้า');
            $this->redirect('/products');
            return;
        }
        
        $this->view('products/edit', [
            'title' => 'แก้ไขสินค้า',
            'product' => $product,
            'uploadUrl' => $this->uploadUrl,
            '_token' => $this->generateCsrf(),
            'maxFileSize' => $this->maxFileSize
        ]);
    }
    
    /**
     * อัพเดตสินค้า
     */
    public function update(string $id): void
    {
        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid CSRF token');
            $this->back();
            return;
        }
        
        $product = $this->productModel->find($id);
        if (!$product) {
            $this->setFlash('error', 'ไม่พบสินค้า');
            $this->redirect('/products');
            return;
        }
        
        // ตรวจสอบ upload error
        $uploadError = $this->checkUploadError('image');
        if ($uploadError) {
            $this->setFlash('error', $uploadError);
            $this->back();
            return;
        }
        
        $name = $this->input('name');
        $description = $this->input('description');
        $price = $this->input('price');
        
        if (empty($name) || empty($price)) {
            $this->setFlash('error', 'กรุณากรอกชื่อสินค้าและราคา');
            $this->back();
            return;
        }
        
        $data = [
            'name' => $name,
            'description' => $description,
            'price' => $price,
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        // อัพโหลดรูปใหม่ถ้ามี
        if (!empty($_FILES['image']['name'])) {
            $imageResult = $this->uploadImage('image');
            if ($imageResult['error']) {
                $this->setFlash('error', $imageResult['error']);
                $this->back();
                return;
            }
            
            // ลบรูปเก่า
            if (!empty($product['image'])) {
                $this->deleteImage($product['image']);
            }
            $data['image'] = $imageResult['filename'];
        }
        
        try {
            $this->productModel->update($id, $data);
            $this->setFlash('success', 'แก้ไขสินค้าสำเร็จ');
            $this->redirect('/products');
        } catch (Exception $e) {
            $this->setFlash('error', 'เกิดข้อผิดพลาด: ' . $e->getMessage());
            $this->back();
        }
    }
    
    /**
     * ลบสินค้า
     */
    public function delete(string $id): void
    {
        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid CSRF token');
            $this->redirect('/products');
            return;
        }
        
        $product = $this->productModel->find($id);
        
        if (!$product) {
            $this->setFlash('error', 'ไม่พบสินค้า');
            $this->redirect('/products');
            return;
        }
        
        try {
            // ลบรูปจากโฟลเดอร์
            if (!empty($product['image'])) {
                $this->deleteImage($product['image']);
            }
            
            // ลบข้อมูลจาก database
            $this->productModel->delete($id);
            $this->setFlash('success', 'ลบสินค้าสำเร็จ');
        } catch (Exception $e) {
            $this->setFlash('error', 'เกิดข้อผิดพลาด: ' . $e->getMessage());
        }
        
        $this->redirect('/products');
    }
    
    /**
     * ตรวจสอบ PHP upload error
     */
    private function checkUploadError(string $fieldName): ?string
    {
        if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] === UPLOAD_ERR_NO_FILE) {
            return null; // ไม่มีไฟล์ ไม่ใช่ error
        }
        
        $error = $_FILES[$fieldName]['error'];
        
        switch ($error) {
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                return 'ไฟล์มีขนาดใหญ่เกินไป (สูงสุด ' . $this->formatFileSize($this->maxFileSize) . ')';
            case UPLOAD_ERR_PARTIAL:
                return 'อัพโหลดไฟล์ไม่สมบูรณ์ กรุณาลองใหม่';
            case UPLOAD_ERR_NO_TMP_DIR:
            case UPLOAD_ERR_CANT_WRITE:
            case UPLOAD_ERR_EXTENSION:
                return 'เกิดข้อผิดพลาดในการอัพโหลด กรุณาลองใหม่';
            default:
                return null;
        }
    }
    
    /**
     * อัพโหลดรูปภาพ
     */
    private function uploadImage(string $fieldName): array
    {
        if (empty($_FILES[$fieldName]['name'])) {
            return ['filename' => null, 'error' => null];
        }
        
        $file = $_FILES[$fieldName];
        
        // ตรวจสอบขนาดไฟล์
        if ($file['size'] > $this->maxFileSize) {
            return [
                'filename' => null, 
                'error' => 'ไฟล์มีขนาดใหญ่เกินไป (สูงสุด ' . $this->formatFileSize($this->maxFileSize) . ')'
            ];
        }
        
        // ตรวจสอบประเภทไฟล์
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!in_array($file['type'], $allowedTypes)) {
            return [
                'filename' => null, 
                'error' => 'รองรับเฉพาะไฟล์รูปภาพ (JPG, PNG, GIF, WEBP)'
            ];
        }
        
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $newName = uniqid('product_') . '.' . strtolower($ext);
        
        if (move_uploaded_file($file['tmp_name'], $this->uploadPath . $newName)) {
            return ['filename' => $newName, 'error' => null];
        }
        
        return ['filename' => null, 'error' => 'ไม่สามารถบันทึกไฟล์ได้'];
    }
    
    /**
     * ลบรูปภาพ
     */
    private function deleteImage(string $fileName): void
    {
        $filePath = $this->uploadPath . $fileName;
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }
    
    /**
     * Format file size
     */
    private function formatFileSize(int $bytes): string
    {
        if ($bytes >= 1048576) {
            return round($bytes / 1048576, 1) . ' MB';
        }
        return round($bytes / 1024) . ' KB';
    }
}
