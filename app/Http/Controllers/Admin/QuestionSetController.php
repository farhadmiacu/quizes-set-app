<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuestionSet;
use Illuminate\Http\Request;

class QuestionSetController extends Controller
{
    public function index()
    {
        $sets = QuestionSet::withCount('questions')
            ->with('questions.options')
            ->orderBy('sort_order')
            ->orderByDesc('created_at')
            ->get();

        return view('admin.sets.index', compact('sets'));
    }

    public function create()
    {
        return view('admin.sets.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'                            => 'required|string|max:255',
            'question_count'                  => 'required|integer|min:1|max:200',
            'status'                          => 'required|in:published,draft',
            'questions'                       => 'required|array|min:1',
            'questions.*.text'                => 'required|string|max:1000',
            'questions.*.options'             => 'required|array|min:2|max:4',
            'questions.*.options.*.text'      => 'required|string|max:500',
            'questions.*.correct_option'      => 'required|integer|min:0',
        ]);

        $set = QuestionSet::create([
            'name'   => $validated['name'],
            'status' => $validated['status'],
        ]);

        foreach ($validated['questions'] as $qIndex => $questionData) {
            $question = $set->questions()->create([
                'question_text' => $questionData['text'],
                'sort_order'    => $qIndex,
            ]);

            $correctIndex = (int) $questionData['correct_option'];

            foreach ($questionData['options'] as $oIndex => $optionData) {
                $question->options()->create([
                    'option_text' => $optionData['text'],
                    'is_correct'  => ($oIndex === $correctIndex),
                    'sort_order'  => $oIndex,
                ]);
            }
        }

        return redirect()->route('admin.sets.index')
            ->with('success', 'Set সফলভাবে তৈরি হয়েছে!');
    }

    public function show(QuestionSet $questionSet)
    {
        return redirect()->route('admin.sets.edit', $questionSet);
    }

    public function edit(QuestionSet $questionSet)
    {
        $questionSet->load('questions.options');

        return view('admin.sets.edit', compact('questionSet'));
    }

    public function update(Request $request, QuestionSet $questionSet)
    {
        $validated = $request->validate([
            'name'                            => 'required|string|max:255',
            'question_count'                  => 'required|integer|min:1|max:200',
            'status'                          => 'required|in:published,draft',
            'questions'                       => 'required|array|min:1',
            'questions.*.text'                => 'required|string|max:1000',
            'questions.*.options'             => 'required|array|min:2|max:4',
            'questions.*.options.*.text'      => 'required|string|max:500',
            'questions.*.correct_option'      => 'required|integer|min:0',
        ]);

        $questionSet->update([
            'name'   => $validated['name'],
            'status' => $validated['status'],
        ]);

        // Delete all old questions (cascade removes options)
        $questionSet->questions()->delete();

        foreach ($validated['questions'] as $qIndex => $questionData) {
            $question = $questionSet->questions()->create([
                'question_text' => $questionData['text'],
                'sort_order'    => $qIndex,
            ]);

            $correctIndex = (int) $questionData['correct_option'];

            foreach ($questionData['options'] as $oIndex => $optionData) {
                $question->options()->create([
                    'option_text' => $optionData['text'],
                    'is_correct'  => ($oIndex === $correctIndex),
                    'sort_order'  => $oIndex,
                ]);
            }
        }

        return redirect()->route('admin.sets.index')
            ->with('success', 'Set সফলভাবে আপডেট হয়েছে!');
    }

    public function destroy(QuestionSet $questionSet)
    {
        $questionSet->delete();

        return redirect()->route('admin.sets.index')
            ->with('success', 'Set মুছে ফেলা হয়েছে।');
    }

    public function toggleStatus(QuestionSet $questionSet)
    {
        $questionSet->update([
            'status' => $questionSet->isPublished() ? 'draft' : 'published',
        ]);

        return redirect()->back()
            ->with('success', 'Status পরিবর্তন হয়েছে।');
    }
}
