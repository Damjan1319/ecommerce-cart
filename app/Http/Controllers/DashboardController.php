<?php

namespace App\Http\Controllers;

use App\Models\NotificationLog;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Dashboard Controller
 * 
 * Displays dashboard with statistics and notification logs.
 */
class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index(): Response
    {
        // Get statistics
        $stats = [
            'total_products' => Product::count(),
            'low_stock_products' => Product::where('stock_quantity', '<=', 5)->count(),
            'out_of_stock_products' => Product::where('stock_quantity', 0)->count(),
            'total_sales_today' => Sale::whereDate('created_at', today())->sum('total'),
            'total_sales_count_today' => Sale::whereDate('created_at', today())->count(),
            'total_sales_month' => Sale::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->sum('total'),
        ];

        // Get recent notifications (last 20)
        $notifications = NotificationLog::with('product')
            ->latest()
            ->take(20)
            ->get()
            ->map(function ($notification) {
                $product = $notification->product;
                return [
                    'id' => $notification->id,
                    'type' => $notification->type,
                    'title' => $notification->title,
                    'message' => $notification->message,
                    'status' => $notification->status,
                    'product_id' => $notification->product_id,
                    'product_name' => $product?->name,
                    'product_stock_quantity' => $product?->stock_quantity,
                    'date' => $notification->date,
                    'created_at' => $notification->created_at->format('Y-m-d H:i:s'),
                    'created_at_human' => $notification->created_at->diffForHumans(),
                    'error_message' => $notification->error_message,
                ];
            });

        // Get notification statistics
        $notificationStats = [
            'total_notifications' => NotificationLog::count(),
            'sent_notifications' => NotificationLog::where('status', 'sent')->count(),
            'failed_notifications' => NotificationLog::where('status', 'failed')->count(),
            'low_stock_notifications' => NotificationLog::where('type', 'low_stock')->count(),
            'daily_report_notifications' => NotificationLog::where('type', 'daily_report')->count(),
            'notifications_today' => NotificationLog::whereDate('created_at', today())->count(),
        ];

        return Inertia::render('Dashboard', [
            'stats' => $stats,
            'notifications' => $notifications,
            'notificationStats' => $notificationStats,
        ]);
    }
}
