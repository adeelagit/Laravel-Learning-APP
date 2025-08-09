<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Topic;
use App\Models\Grade;

class TopicController extends Controller
{
    public function index(Request $request)
    {
        $gradeId = $request->input('grade_id');
        $grades = Grade::orderBy('level')->get();

        $topics = Topic::when($gradeId, function($query, $gradeId){
            return $query->where('grade_id', $gradeId);
        })->with('grade')->paginate(10);

        return view('admin.topics.index', compact('topics', 'grades', 'gradeId'));
    }

    public function create()
    {
        $grades = Grade::orderBy('level')->get();
        return view('admin.topics.create', compact('grades'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'grade_id' => 'required|exists:grades,id',
            'description' => 'nullable|string',
        ]);

        Topic::create($request->only('title', 'grade_id', 'description'));

        return redirect()->route('admin.topics.index')->with('success', 'Topic created successfully.');
    }

    public function edit(Topic $topic)
    {
        $grades = Grade::orderBy('level')->get();
        return view('admin.topics.edit', compact('topic', 'grades'));
    }

    public function update(Request $request, Topic $topic)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'grade_id' => 'required|exists:grades,id',
            'description' => 'nullable|string',
        ]);

        $topic->update($request->only('title', 'grade_id', 'description'));

        return redirect()->route('admin.topics.index')->with('success', 'Topic updated successfully.');
    }

    public function destroy(Topic $topic)
    {
        $topic->delete();
        return redirect()->route('admin.topics.index')->with('success', 'Topic deleted.');
    }
}
