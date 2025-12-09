<?php

namespace App\Http\Controllers;

use App\Models\TravelRequest;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman dashboard.
     */
    public function index()
    {
        $user = auth()->user();

        // ===============================
        // 1. Kartu statistik di bagian atas
        // ===============================

        // Total semua pengajuan
        $totalRequests = TravelRequest::count();

        // Pending = salah satu approval masih "pending"
        $pendingCount = TravelRequest::where(function ($q) {
            $q->where('manager_approval_status', 'pending')
              ->orWhere('finance_approval_status', 'pending')
              ->orWhere('director_approval_status', 'pending');
        })->count();

        // Approved = semua approver sudah "approved"
        $approvedCount = TravelRequest::where('manager_approval_status', 'approved')
            ->where('finance_approval_status', 'approved')
            ->where('director_approval_status', 'approved')
            ->count();

        // Rejected = salah satu approver "rejected"
        $rejectedCount = TravelRequest::where(function ($q) {
            $q->where('manager_approval_status', 'rejected')
              ->orWhere('finance_approval_status', 'rejected')
              ->orWhere('director_approval_status', 'rejected');
        })->count();

        // ===============================
        // 2. Recent requests untuk dashboard (kalau mau dipakai nantinya)
        // ===============================
        $recentRequests = TravelRequest::latest()->take(5)->get();

        // ===============================
        // 3. Data untuk Chart Overview (per bulan)
        // ===============================

        $labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

        $requestedData  = [];
        $approvedData   = [];
        $rejectedData   = [];

        // hitung berdasarkan bulan keberangkatan (departure_date)
        for ($month = 1; $month <= 12; $month++) {
            // Semua request yang berangkat di bulan tsb
            $requestedData[] = TravelRequest::whereMonth('departure_date', $month)->count();

            // Approved di bulan tsb (semua approver approved)
            $approvedData[] = TravelRequest::whereMonth('departure_date', $month)
                ->where('manager_approval_status', 'approved')
                ->where('finance_approval_status', 'approved')
                ->where('director_approval_status', 'approved')
                ->count();

            // Rejected di bulan tsb (salah satu approver rejected)
            $rejectedData[] = TravelRequest::whereMonth('departure_date', $month)
                ->where(function ($q) {
                    $q->where('manager_approval_status', 'rejected')
                      ->orWhere('finance_approval_status', 'rejected')
                      ->orWhere('director_approval_status', 'rejected');
                })
                ->count();
        }

        $chartConfig = [
            'labels'   => $labels,
            'datasets' => [
                [
                    'label'           => 'Requested',
                    'backgroundColor' => 'rgba(54, 162, 235, 0.6)',
                    'borderColor'     => 'rgba(54, 162, 235, 1)',
                    'borderWidth'     => 1,
                    'data'            => $requestedData,
                ],
                [
                    'label'           => 'Approved',
                    'backgroundColor' => 'rgba(75, 192, 192, 0.6)',
                    'borderColor'     => 'rgba(75, 192, 192, 1)',
                    'borderWidth'     => 1,
                    'data'            => $approvedData,
                ],
                [
                    'label'           => 'Rejected',
                    'backgroundColor' => 'rgba(255, 99, 132, 0.6)',
                    'borderColor'     => 'rgba(255, 99, 132, 1)',
                    'borderWidth'     => 1,
                    'data'            => $rejectedData,
                ],
            ],
        ];

        return view('dashboard', [
            'user'            => $user,
            'totalRequests'   => $totalRequests,
            'pendingCount'    => $pendingCount,
            'approvedCount'   => $approvedCount,
            'rejectedCount'   => $rejectedCount,
            'recentRequests'  => $recentRequests,
            'chartConfig'     => $chartConfig,
        ]);
    }
}
