<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LessonContent;
use Illuminate\Support\Facades\Storage;
use App\Models\Grade;
use App\Models\Topic;

class LessonContentController extends Controller
{
    public function index(){
        $contents = LessonContent::latest()->paginate(10);
        return view('admin.lesson-content.index', compact('contents'));
    }

    public function create(){
        $grades = Grade::all();
        return view('admin.lesson-content.create',[
            'grades' => $grades,
        ]);
    }

    public function store(Request $request){
        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:video,animation,pdf',
            'file' => 'required|file|mimes:mp4,mov,avi,pdf,zip,rar',
            'grade_id' => 'required',
            'topic_id' => 'required'
        ]);

        $file = $request->file('file');
        $filename = time() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('lesson_contents', $filename, 'public');

        LessonContent::create([
            'title' => $request->title,
            'type' => $request->type,
            'file_path' => $path,
            'grade_id' => $request->grade_id,
            'topic_id' => $request->topic_id
        ]);

        return redirect()->route('admin.lesson-content.index')->with('success', 'Lesson content uploaded successfully!');
    }

    public function edit(LessonContent $content){
        $grades = Grade::all();
        $topics = Topic::where('grade_id', $content->grade_id)->get();
        return view('admin.lesson-content.edit', compact('content', 'grades', 'topics'));
    }

    public function update(Request $request, LessonContent $content)
    {
        // Validation with conditional file validation based on type
        $rules = [
            'title' => 'required|string|max:255',
            'type' => 'required|in:video,animation,pdf',
            'grade_id' => 'required',
            'topic_id' => 'required'
        ];

        // File validation depends if a new file is uploaded
        if ($request->hasFile('file')) {
            if ($request->type == 'video' || $request->type == 'animation') {
                $rules['file'] = 'file|mimes:mp4,mov,avi,mkv|max:51200'; // max 50MB
            } elseif ($request->type == 'pdf') {
                $rules['file'] = 'file|mimes:pdf|max:10240'; // max 10MB
            }
        }

        $validated = $request->validate($rules);

        $content->title = $validated['title'];
        $content->type = $validated['type'];

        if ($request->hasFile('file')) {
            // Delete old file
            Storage::disk('public')->delete($content->file_path);

            // Store new file
            $file = $request->file('file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('lesson_contents', $filename, 'public');

            $content->file_path = $path;
        }
        $content->grade_id = $request->grade_id;
        $content->topic_id = $request->topic_id;
        $content->save();

        return redirect()->route('admin.lesson-content.index')->with('success', 'Lesson content updated successfully!');
    }

    public function destroy(LessonContent $content)
    {
        // Delete file from storage
        Storage::disk('public')->delete($content->file_path);

        // Delete database record
        $content->delete();

        return redirect()->route('admin.lesson-content.index')->with('success', 'Lesson content deleted successfully!');
    }
}
