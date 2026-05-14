<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalRevenue      = Purchase::where('status', 'completed')->sum('amount');
        $revenueToday      = Purchase::where('status', 'completed')->whereDate('created_at', today())->sum('amount');
        $revenueThisWeek   = Purchase::where('status', 'completed')
                                ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
                                ->sum('amount');
        $revenueThisMonth  = Purchase::where('status', 'completed')
                                ->whereMonth('created_at', now()->month)
                                ->whereYear('created_at', now()->year)
                                ->sum('amount');

        $totalUsers  = User::where('is_admin', false)->count();
        $activeUsers = User::where('is_admin', false)
                        ->whereHas('purchases', function ($q) {
                            $q->where('status', 'completed')->where('expires_at', '>', now());
                        })->count();

        $totalSales      = Purchase::where('status', 'completed')->count();
        $recentPurchases = Purchase::with(['user', 'package'])->latest()->take(10)->get();

        return view('admin.dashboard', compact(
            'totalRevenue', 'revenueToday', 'revenueThisWeek', 'revenueThisMonth',
            'totalUsers', 'activeUsers', 'totalSales', 'recentPurchases'
        ));
    }

    public function sales(Request $request)
    {
        $query = Purchase::with(['user', 'package']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('phone', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        $purchases = $query->latest()->paginate(20)->withQueryString();

        return view('admin.sales.index', compact('purchases'));
    }

    public function exportSales(Request $request)
    {
        $query = Purchase::with(['user', 'package']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        $purchases = $query->latest()->get();
        $filename  = 'sales_' . now()->format('Y-m-d') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($purchases) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'User Name', 'User Phone', 'Package', 'Amount (GHS)', 'Status', 'Purchase Date', 'Expiration Date']);

            foreach ($purchases as $p) {
                fputcsv($file, [
                    $p->id,
                    $p->user->name,
                    $p->user->phone,
                    $p->package->name,
                    $p->amount,
                    $p->status,
                    $p->created_at->format('Y-m-d H:i'),
                    $p->expires_at ? $p->expires_at->format('Y-m-d H:i') : 'N/A',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function users(Request $request)
    {
        $query = User::where('is_admin', false)->withCount('purchases');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('phone', 'like', '%' . $request->search . '%');
            });
        }

        $users = $query->latest()->paginate(20)->withQueryString();

        return view('admin.users.index', compact('users'));
    }
}
