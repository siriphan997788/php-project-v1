<?php

/**
 * Components Controller
 * จัดการหน้า UI Components และรับค่าการแก้ไข Banner
 */
class ComponentsController extends AuthenticatedController
{
    private $bannerModel;

    public function __construct()
    {
        parent::__construct();
        
        // เรียกใช้ Model เพื่อจัดการ Database
        // ตรวจสอบว่าไฟล์ models/BannerModel.php ถูกสร้างแล้ว
        require_once __DIR__ . '/../models/BannerModel.php';
        $this->bannerModel = new BannerModel();
    }

    /**
     * แสดงหน้า View ตาม Page และ Section ที่เลือก
     */
    public function index()
    {
        // 1. รับค่า query string (เช่น ?page=Landing Page&section=banner)
        $pageName = $_GET['page'] ?? 'Landing Page';
        $sectionKey = $_GET['section'] ?? 'banner';

        // 2. แปลงชื่อเป็น Path ของ View
        // เช่น "Landing Page" -> "landing-page"
        $folderName = strtolower(str_replace(' ', '-', $pageName));
        $viewPath = "components/{$folderName}/{$sectionKey}";

        // 3. ดึงข้อมูล Banner ทั้งหมดจาก Database ผ่าน Model
        $banners = $this->bannerModel->getAllBanners();

        // 4. ตรวจสอบไฟล์ View และส่งข้อมูลไปแสดงผล
        $fullPathToCheck = __DIR__ . '/../views/' . $viewPath . '.php';

        if (file_exists($fullPathToCheck)) {
            $this->view($viewPath, [
                'title' => "UI: $pageName - $sectionKey",
                'page' => $pageName,
                'section' => $sectionKey,
                'banners' => $banners // ส่งข้อมูลที่ดึงมาไปให้ View
            ]);
        } else {
            // กรณีหาไฟล์ไม่เจอ
            $this->view('components/index', [
                'title' => 'UI Components',
                'error' => "ไม่พบไฟล์ View: <strong>$viewPath.php</strong>"
            ]);
        }
    }

    /**
     * บันทึกข้อมูล (Action for Form Submit)
     */
    public function update()
    {
        // 1. เช็คว่าเป็น POST หรือไม่
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            die("Error: ไม่ใช่ POST Request");
        }

        // 2. เช็คการตั้งค่าโฟลเดอร์
        $targetDir = __DIR__ . '/../uploads/banners/';
        if (!file_exists($targetDir)) {
            if (!mkdir($targetDir, 0777, true)) {
                die("Error: ไม่สามารถสร้างโฟลเดอร์ $targetDir ได้ (เช็ค Permission)");
            }
        }

        // 3. เริ่มบันทึก
        try {
            // --- DEBUG: Uncomment 2 บรรทัดล่างนี้ถ้าอยากเห็นค่าที่ส่งมา ---
            // echo "<pre>"; print_r($_POST); print_r($_FILES); echo "</pre>"; 

            // A. จัดการ Main Slider
            $sliderImages = $this->bannerModel->getCurrentImages('main_slider'); // ดึงรูปเก่า
            
            // ตรวจสอบการอัปโหลด Slider (Multiple)
            if (!empty($_FILES['slider_images']['name'][0])) {
                $count = count($_FILES['slider_images']['name']);
                for ($i = 0; $i < $count; $i++) {
                    // เช็ค Error ของไฟล์
                    if ($_FILES['slider_images']['error'][$i] === UPLOAD_ERR_OK) {
                        $ext = pathinfo($_FILES['slider_images']['name'][$i], PATHINFO_EXTENSION);
                        $newName = date('YmdHis') . '_' . uniqid() . '.' . $ext;
                        
                        if (move_uploaded_file($_FILES['slider_images']['tmp_name'][$i], $targetDir . $newName)) {
                            $sliderImages[] = $newName; // เพิ่มชื่อไฟล์เข้า Array
                        } else {
                            echo "Warning: อัปโหลดรูป Slider รูปที่ $i ไม่สำเร็จ<br>";
                        }
                    }
                }
            }

            // บันทึก Slider ลง DB
            $this->bannerModel->updateSlider(
                $_POST['slider_title'] ?? '',
                $_POST['slider_btn_text'] ?? '',
                $_POST['slider_btn_url'] ?? '',
                $sliderImages
            );

            // B. จัดการ Side Top
            $sideTopImg = null;
            if (!empty($_FILES['top_image']['name']) && $_FILES['top_image']['error'] === UPLOAD_ERR_OK) {
                $ext = pathinfo($_FILES['top_image']['name'], PATHINFO_EXTENSION);
                $newName = 'top_' . date('YmdHis') . '_' . uniqid() . '.' . $ext;
                if (move_uploaded_file($_FILES['top_image']['tmp_name'], $targetDir . $newName)) {
                    $sideTopImg = $newName;
                }
            }
            $this->bannerModel->updateSideBanner('side_top', $_POST['top_btn_text'] ?? '', $_POST['top_btn_url'] ?? '', $sideTopImg);

            // C. จัดการ Side Bottom
            $sideBotImg = null;
            if (!empty($_FILES['bottom_image']['name']) && $_FILES['bottom_image']['error'] === UPLOAD_ERR_OK) {
                $ext = pathinfo($_FILES['bottom_image']['name'], PATHINFO_EXTENSION);
                $newName = 'bot_' . date('YmdHis') . '_' . uniqid() . '.' . $ext;
                if (move_uploaded_file($_FILES['bottom_image']['tmp_name'], $targetDir . $newName)) {
                    $sideBotImg = $newName;
                }
            }
            $this->bannerModel->updateSideBanner('side_bottom', $_POST['bottom_btn_text'] ?? '', $_POST['bottom_btn_url'] ?? '', $sideBotImg);

            // ถ้ามาถึงตรงนี้แสดงว่าสำเร็จ
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'บันทึกข้อมูลเรียบร้อยแล้ว'];
            $this->redirectBack();

        } catch (Exception $e) {
            die("System Error: " . $e->getMessage());
        }
    }

    /**
     * Helper Function: ช่วยอัปโหลดไฟล์
     */
    private function uploadFile($fileInfo, $targetDir, $prefix = '')
    {
        if (!empty($fileInfo['name']) && $fileInfo['error'] === UPLOAD_ERR_OK) {
            $ext = pathinfo($fileInfo['name'], PATHINFO_EXTENSION);
            // ตั้งชื่อไฟล์: ปีเดือนวันเวลา_prefix_สุ่ม.นามสกุล
            $uniqueName = date('YmdHis') . '_' . ($prefix ? $prefix . '_' : '') . uniqid() . '.' . $ext;
            
            if (move_uploaded_file($fileInfo['tmp_name'], $targetDir . $uniqueName)) {
                return $uniqueName;
            }
        }
        return null;
    }

    /**
     * Helper Function: Redirect กลับหน้าเดิม
     */
    private function redirectBack()
    {
        $page = $_GET['page'] ?? 'Landing Page';
        $section = $_GET['section'] ?? 'banner';
        header('Location: ' . BASE_URL . 'components?page=' . urlencode($page) . '&section=' . urlencode($section));
        exit;
    }
}