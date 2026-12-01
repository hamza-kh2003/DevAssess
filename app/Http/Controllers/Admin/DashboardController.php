<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamResult;
use App\Models\Field;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalDevelopers = User::where('role', 'developer')->count();
        $activeExams = Exam::where('is_active', true)->count();
        $totalFields = Field::count();

        $completedResults = ExamResult::with(['user', 'exam.field'])
            ->where('status', 'submitted')
            ->get();

        $avgPercentage = $completedResults->avg('percentage');
        $avgSuccessRate = $avgPercentage !== null ? round((float) $avgPercentage) : 0;

        $recentResults = $completedResults->sortByDesc('created_at')->take(5)->values();

        $passedCount = 0;
        $failedCount = 0;

        foreach ($completedResults as $result) {
            $passMark = $result->exam->pass_percentage ?? 70;
            $percentage = $result->percentage ?? 0;

            if ($percentage >= $passMark) {
                $passedCount++;
            } else {
                $failedCount++;
            }
        }

        $growthLabels = [];
        $growthCounts = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $growthLabels[] = $date->format('D');
            $growthCounts[] = User::where('role', 'developer')
                ->whereDate('created_at', $date)
                ->count();
        }

        return view('admin.dashboard', [
            'totalDevelopers' => $totalDevelopers,
            'activeExams' => $activeExams,
            'totalFields' => $totalFields,
            'avgSuccessRate' => $avgSuccessRate,
            'recentResults' => $recentResults,
            'growthLabels' => $growthLabels,
            'growthCounts' => $growthCounts,
            'passedCount' => $passedCount,
            'failedCount' => $failedCount,
        ]);
    }
}