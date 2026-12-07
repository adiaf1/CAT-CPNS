<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard peserta dengan daftar paket ujian aktif.
     */
    public function index(): View
    {
        $exams = Exam::query()
            ->where('is_active', true)
            ->orderBy('start_time')
            ->orderBy('title')
            ->get();

        return view('peserta.dashboard', [
            'exams' => $exams,
        ]);
    }
}
