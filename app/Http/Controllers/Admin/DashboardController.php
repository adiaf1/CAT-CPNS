<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Exam;
use App\Models\Question;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard admin dengan ringkasan data.
     */
    public function index(): View
    {
        return view('admin.dashboard', [
            'categoryCount' => Category::count(),
            'questionCount' => Question::count(),
            'examCount' => Exam::count(),
        ]);
    }
}
