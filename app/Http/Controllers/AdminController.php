<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    /**
     * Display the luxury admin dashboard overview
     */
    public function index()
    {
        // Require admin authentication. Note: In a production app, we would use a proper Admin Middleware.
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Mock Statistics
        $stats = [
            'total_revenue' => 45890.00,
            'active_orders' => 24,
            'total_clients' => 142,
            'conversion_rate' => 3.8
        ];

        // Mock Recent Orders
        $recentOrders = [
            [
                'id' => 'LES-9901',
                'client' => 'Eleanor Vance',
                'product' => 'Gold Rose (50ML)',
                'amount' => 285.00,
                'status' => 'Pending',
                'date' => now()->subHours(2)->format('M d, Y')
            ],
            [
                'id' => 'LES-9900',
                'client' => 'Michael Sterling',
                'product' => 'Amber Nuit (100ML)',
                'amount' => 320.00,
                'status' => 'Shipped',
                'date' => now()->subDay()->format('M d, Y')
            ],
            [
                'id' => 'LES-9899',
                'client' => 'Sophia Laurent',
                'product' => 'Sandalwood Silk (50ML)',
                'amount' => 195.00,
                'status' => 'Delivered',
                'date' => now()->subDays(2)->format('M d, Y')
            ],
            [
                'id' => 'LES-9898',
                'client' => 'Alexander Mercer',
                'product' => 'Amber Nuit (50ML)',
                'amount' => 240.00,
                'status' => 'Delivered',
                'date' => now()->subDays(4)->format('M d, Y')
            ],
        ];

        // Mock Top Products
        $topProducts = [
            ['name' => 'Amber Nuit', 'sales' => 145, 'revenue' => 34800],
            ['name' => 'Gold Rose', 'sales' => 92, 'revenue' => 26220],
            ['name' => 'Rose Royale', 'sales' => 84, 'revenue' => 17640],
            ['name' => 'Sandalwood Silk', 'sales' => 76, 'revenue' => 14820],
        ];

        return view('admin.dashboard', compact('stats', 'recentOrders', 'topProducts'));
    }
}
