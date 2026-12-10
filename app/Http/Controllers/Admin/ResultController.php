<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ExamResult;
use App\Models\Field;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ResultController extends Controller
{
    /**
     * Results page with filters + pagination.
     */
    public function index(Request $request): View
    {
        $results = $this->filteredQuery($request)
            ->paginate(5)
            ->withQueryString(); // keep filters when moving between pages

        $fields = Field::orderBy('name')->get();

        return view('admin.developer-results', compact('results', 'fields'));
    }

    /**
     * Download the (filtered) results as a CSV file that opens in Excel.
     */
    public function export(Request $request): StreamedResponse
    {
        $fileName = 'exam-results-' . now()->format('Y-m-d_His') . '.csv';

        return response()->streamDownload(function () use ($request) {
            $out = fopen('php://output', 'w');

            // UTF-8 BOM so Excel shows Arabic / special characters correctly
            fwrite($out, "\xEF\xBB\xBF");

            // Header row
            fputcsv($out, [
                'Developer', 'Email', 'Exam', 'Field', 'Level',
                'Score', 'Total Marks', 'Percentage', 'Result', 'Status', 'Submitted At',
            ]);

            // 500 rows at a time, so big exports don't use too much memory
            $this->filteredQuery($request)->chunk(500, function ($results) use ($out) {
                foreach ($results as $result) {
                    fputcsv($out, array_map([$this, 'csvSafe'], [
                        $result->user->name ?? 'Deleted user',
                        $result->user->email ?? '',
                        $result->exam->title ?? 'Deleted exam',
                        $result->exam->field->name ?? 'General',
                        ucfirst($result->exam->level ?? ''),
                        $result->score,
                        $result->total_marks,
                        $result->percentage . '%',
                        $result->passed ? 'Passed' : 'Failed',
                        ucfirst($result->status),
                        $result->submitted_at?->format('Y-m-d H:i'),
                    ]));
                }
            });

            fclose($out);
        }, $fileName, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * One query used by BOTH the page and the export.
     */
    private function filteredQuery(Request $request): Builder
    {
        $query = ExamResult::query()
            ->with([
                'user' => fn ($q) => $q->withTrashed(),
                'exam' => fn ($q) => $q->withTrashed(),
                'exam.field' => fn ($q) => $q->withTrashed(),
            ])
            ->where('status', '!=', 'in_progress') // finished attempts only
            ->orderByDesc('submitted_at')
            ->orderByDesc('id');

        // Developer name or email
        if ($request->filled('search')) {
            $search = trim($request->string('search')->toString());

            $query->whereHas('user', fn ($q) => $q->withTrashed()
                ->where(fn ($q) => $q
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")));
        }

        // Field of the exam
        if ($request->filled('field')) {
            $query->whereHas('exam', fn ($q) => $q->withTrashed()
                ->where('field_id', $request->integer('field')));
        }

        // Level of the exam
        if ($request->filled('level')) {
            $query->whereHas('exam', fn ($q) => $q->withTrashed()
                ->where('level', $request->string('level')->toString()));
        }

        return $query;
    }

    /**
     * Stop Excel from running a value as a formula (e.g. a name like "=HYPERLINK(...)").
     */
    private function csvSafe($value)
    {
        if (is_string($value) && $value !== '' && in_array($value[0], ['=', '+', '-', '@'], true)) {
            return "'" . $value;
        }

        return $value;
    }
}