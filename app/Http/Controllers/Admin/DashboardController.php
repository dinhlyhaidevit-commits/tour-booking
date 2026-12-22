<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $year = $request->input('year', date('Y'));

        // Lấy thống kê tổng hợp từ View trong phpMyAdmin
        $stats = DB::table('v_admin_dashboard_stats')->first();

        // Lấy doanh thu từng tháng trong năm qua Stored Procedure
        $monthlyRevenue = DB::select('CALL sp_revenue_report_by_year(?)', [$year]);

        // Lấy 10 đơn đặt tour mới nhất từ View chi tiết
        $recentBookings = DB::table('v_booking_full_details')
            ->orderByDesc('booking_date')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'monthlyRevenue', 'recentBookings', 'year'));
    }
}