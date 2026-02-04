<?php
/**
 * Example Controller
 * ตัวอย่าง Controller สำหรับหน้าเปล่า
 */
class ExampleController extends AuthenticatedController
{
    public function __construct()
    {
        parent::__construct();
    }
    
    public function index(): void
    {
        $this->view('example/index', [
            'title' => 'ตัวอย่างหน้าเปล่า'
        ]);
    }
}
