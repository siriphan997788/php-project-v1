<?php
/**
 * Auth Controller
 * Controller สำหรับ Authentication
 */
class AuthController extends BaseController
{
    private UserModel $userModel;
    
    public function __construct()
    {
        $this->userModel = new UserModel();
    }
    
    /**
     * แสดงหน้า Login
     */
    public function loginForm(): void
    {
        // ถ้า login แล้วให้ redirect ไป dashboard
        $this->requireGuest();
        
        $this->view('auth/login', [
            'title' => 'เข้าสู่ระบบ - Backoffice',
            '_token' => $this->generateCsrf()
        ], null); // ไม่ใช้ layout
    }
    
    /**
     * ดำเนินการ Login
     */
    public function login(): void
    {
        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid CSRF token');
            $this->back();
            return;
        }
        
        $username = $this->input('username');
        $password = $this->input('password');
        
        if (empty($username) || empty($password)) {
            $this->setFlash('error', 'กรุณากรอก Username และ Password');
            $this->back();
            return;
        }
        
        // หา user จาก username
        $user = $this->userModel->findByUsername($username);
        
        if (!$user) {
            $this->setFlash('error', 'ไม่พบ Username นี้ในระบบ');
            $this->back();
            return;
        }
        
        // เช็ค password (plain text)
        if (!$this->userModel->verifyPassword($password, $user['password'])) {
            $this->setFlash('error', 'รหัสผ่านไม่ถูกต้อง');
            $this->back();
            return;
        }
        
        // Set session
        $_SESSION['user'] = [
            'id' => $user['id'],
            'username' => $user['username'],
            'full_name' => $user['full_name'] ?? $user['username'],
        ];
        
        $this->setFlash('success', 'เข้าสู่ระบบสำเร็จ');
        $this->redirect('/dashboard');
    }
    
    /**
     * Logout
     */
    public function logout(): void
    {
        session_destroy();
        session_start();
        $this->setFlash('success', 'ออกจากระบบสำเร็จ');
        $this->redirect('/login');
    }
}
