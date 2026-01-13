<?php

namespace App\Http\Controllers;

use App\Models\Examination;
use App\Models\Medicine;
use App\Models\PrescriptionDetail;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        if ($user->role === 'dokter') {
            return $this->doctorDashboard($user);
        }

        if ($user->role === 'apoteker') {
            return $this->pharmacistDashboard();
        }

        return $this->adminDashboard();
    }

    private function doctorDashboard(User $doctor): View
    {
        $todayPatients = Examination::where('doctor_id', $doctor->id)
            ->whereDate('examination_time', Carbon::today())
            ->count();

        $recentExaminations = Examination::where('doctor_id', $doctor->id)
            ->latest('examination_time')
            ->take(5)
            ->get();

        return view('dashboard.doctor', compact('todayPatients', 'recentExaminations'));
    }

    private function pharmacistDashboard(): View
    {
        $pendingCount = Examination::where('status', 'pending')->count();

        $servedToday = Examination::where('status', 'served')
            ->whereDate('updated_at', Carbon::today())
            ->count();

        $pendingQueue = Examination::with('user')
            ->where('status', 'pending')
            ->orderBy('examination_time', 'asc')
            ->take(10)
            ->get();

        $recentSales = PrescriptionDetail::with('medicine')
            ->latest()
            ->take(3)
            ->get();

        return view('dashboard.pharmacist', compact('pendingCount', 'servedToday', 'recentSales', 'pendingQueue'));
    }

    private function adminDashboard(): View
    {
        $stats = [
            'total_users' => User::count(),
            'total_examinations' => Examination::count(),
        ];
        return view('dashboard.admin', compact('stats'));
    }
}
