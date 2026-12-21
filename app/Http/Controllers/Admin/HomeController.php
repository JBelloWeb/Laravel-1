<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Order;
use App\Models\Post;
use App\Models\Review;
use App\Models\User;
use App\Services\SalesStatistics;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Dashboard: ventas, libros más vendidos y contenido del sitio.
     */
    public function index(SalesStatistics $statistics): View
    {
        $revenueByMonth = $statistics->revenueByMonth();

        return view('admin.home', [
            'sales' => [
                'revenue' => $statistics->totalRevenue(),
                'paidOrders' => $statistics->paidOrders(),
                'pendingOrders' => $statistics->ordersWithStatus(Order::STATUS_PENDING),
                'customers' => User::where('role', 'cliente')->count(),
            ],
            'bestMonth' => $statistics->bestMonth(),
            'revenueByMonth' => $revenueByMonth,
            'maxMonthRevenue' => $revenueByMonth->max() ?: 1,
            'bestSellingBooks' => $statistics->bestSellingBooks(),
            'stats' => [
                'posts' => Post::count(),
                'publishedPosts' => Post::where('published', true)->count(),
                'books' => Book::count(),
                'reviews' => Review::count(),
            ],
        ]);
    }
}
