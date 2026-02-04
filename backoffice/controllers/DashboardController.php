<?php
/**
 * Dashboard Controller
 */
class DashboardController extends AuthenticatedController
{
    public function __construct()
    {
        parent::__construct();
    }
    
    public function index(): void
    {
        $stats = [
            'new_orders' => 25,
            'revenue' => 125000,
            'pending_tasks' => 8
        ];
        
        $this->view('dashboard/index', [
            'title' => 'Dashboard',
            'stats' => $stats
        ]);
    }
}
