<?php
/**
 * Home Controller
 * Controller สำหรับหน้าแรก
 */
class HomeController extends BaseController
{
    public function index(): void
    {
        $this->view('home/index', [
            'title' => 'หน้าแรก - Backoffice',
            'message' => 'ยินดีต้อนรับสู่ Backoffice'
        ]);
    }
}
