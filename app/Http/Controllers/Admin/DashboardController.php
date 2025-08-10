<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil data penjualan 7 hari terakhir
        $salesData = Order::where('status', 'selesai')
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->selectRaw('DATE(created_at) as date, SUM(total_harga) as total')
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        // Format data untuk Chart.js
        $labels = $salesData->pluck('date')->map(function($date) {
            return Carbon::parse($date)->format('d M');
        });
        $data = $salesData->pluck('total');

        return view('admin.dashboard', compact('labels', 'data'));
    }
}