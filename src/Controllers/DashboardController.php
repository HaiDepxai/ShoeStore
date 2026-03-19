<?php

namespace App\Controllers;

use App\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Controllers\AuthController;

class DashboardController extends Controller
{
    private $orderModel;
    private $orderItemModel;

    public function __construct()
    {
        // Don't check admin here - check in method instead
        $this->orderModel = new Order();
        $this->orderItemModel = new OrderItem();
    }

    public function index()
    {
        AuthController::requireAdmin();
        $startDate = $_GET['start_date'] ?? null;
        $endDate = $_GET['end_date'] ?? null;

        // Revenue stats
        $revenueStats = $this->orderModel->getRevenueStats($startDate, $endDate);
        
        // Status stats
        $statusStats = $this->orderModel->getStatusStats();
        
        // Top products
        $topProducts = $this->orderItemModel->getTopProducts(10);
        
        // Calculate totals
        $totalRevenue = 0;
        $totalOrders = 0;
        foreach ($revenueStats as $stat) {
            $totalRevenue += (float)$stat['total_revenue'];
            $totalOrders += (int)$stat['total_orders'];
        }

        $this->render('admin\dashboard\index', [
            'revenueStats' => $revenueStats,
            'statusStats' => $statusStats,
            'topProducts' => $topProducts,
            'totalRevenue' => $totalRevenue,
            'totalOrders' => $totalOrders,
            'startDate' => $startDate,
            'endDate' => $endDate
        ]);
    }
}

