<?php
/**
 * Authenticated Controller
 * Controller สำหรับหน้าที่ต้อง Login ก่อนเข้าใช้งาน
 * ทุก Controller ที่ต้องการ protect ให้ extend จาก class นี้
 */
class AuthenticatedController extends BaseController
{
    public function __construct()
    {
        // เช็ค authentication ทุกครั้งที่เรียก controller นี้
        $this->requireAuth();
    }
}
