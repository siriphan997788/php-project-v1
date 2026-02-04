<?php
/**
 * Components Controller
 * หน้ารวม UI Components สำหรับคัดลอกไปใช้
 */
class ComponentsController extends AuthenticatedController
{
    public function __construct()
    {
        parent::__construct();
    }
    
    public function index(): void
    {
        $this->view('components/index', [
            'title' => 'UI Components'
        ]);
    }
}
