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

        // Stats are calculated in the database instead of loading every result into memory
        $avgSuccessRate = (int) round((float) ExamResult::where('status', 'submitted')->avg('percentage'));
        $passedCount = ExamResult::where('status', 'submitted')->where('passed', true)->count();
        $failedCount = ExamResult::where('status', 'submitted')->where('passed', false)->count();

        // withTrashed so results still show if the user/exam/field was soft-deleted
        $recentResults = ExamResult::where('status', 'submitted')
            ->with([
                'user' => fn ($q) => $q->withTrashed(),
                'exam' => fn ($q) => $q->withTrashed(),
                'exam.field' => fn ($q) => $q->withTrashed(),
            ])
            ->latest('submitted_at')
            ->take(5)
            ->get();

        // New developers in the last 7 days: one query instead of seven
        $start = Carbon::today()->subDays(6);

        $countsByDay = User::where('role', 'developer')
            ->where('created_at', '>=', $start)
            ->get(['created_at'])
            ->countBy(fn ($user) => $user->created_at->toDateString());

        $growthLabels = [];
        $growthCounts = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $growthLabels[] = $date->format('D');
            $growthCounts[] = $countsByDay->get($date->toDateString(), 0);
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
