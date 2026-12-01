<?php

namespace App\Http\Controllers\Developer;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\Field;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExamController extends Controller
{
    public function index(Request $request): View
    {
        $query = Exam::query()
            ->with('field')
            ->withCount('questions')
            ->where('is_active', true);

        if ($request->filled('search')) {
            $search = trim($request->string('search')->toString());
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('field')) {
            $query->where('field_id', $request->integer('field'));
        }

        if ($request->filled('level')) {
            $query->where('level', $request->string('level')->toString());
        }

        $exams = $query->latest()->get();
        $fields = Field::orderBy('name')->get();

        return view('developer.exams', compact('exams', 'fields'));
    }

    public function instructions(Exam $exam): View
    {
        abort_unless($exam->is_active, 404);

        $exam->load('field')->loadCount('questions');

        return view('developer.instructions', compact('exam'));
    }
}