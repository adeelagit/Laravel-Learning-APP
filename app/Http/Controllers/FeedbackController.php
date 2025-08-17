<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Feedback;
use App\Notifications\FeedbackReplied;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;

class FeedbackController extends Controller
{
    public function index()
    {
        // Optionally show past feedback
        $feedbacks = Feedback::where('student_id', Auth::id())->latest()->get();

        Feedback::where('student_id', Auth::id())
        ->where('status','addressed')
        ->where('is_read', false)
        ->update(['is_read' => true]);
        
        return view('student.feedback.index', compact('feedbacks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
            'type' => 'required|in:general,lesson,quiz,game'
        ]);

        Feedback::create([
            'student_id' => Auth::id(),
            'message' => $request->message,
            'type' => $request->type
        ]);

        return redirect()->route('student.feedback')->with('success','Feedback submitted successfully!');
    }

    public function adminIndex(Request $request)
    {
        $query = Feedback::with('student');

        if($request->has('type') && in_array($request->type, ['general','lesson','quiz','game'])){
            $query->where('type', $request->type);
        }

        $feedbacks = $query->latest()->paginate(15);

        return view('admin.feedback.index', compact('feedbacks'));
    }

    public function destroy(Feedback $feedback)
    {
        $feedback->delete();
        return redirect()->route('admin.feedbacks.index')->with('success', 'Feedback deleted successfully.');
    }

    public function replyForm(Feedback $feedback)
    {
        return view('admin.feedback.reply', compact('feedback'));
    }

    public function replySubmit(Request $request, Feedback $feedback)
    {
        $request->validate([
            'admin_reply' => 'required|string|max:1000',
        ]);

        $feedback->update([
            'admin_reply' => $request->admin_reply,
            'status' => 'addressed'
        ]);

        
        // Send notification to student
        $feedback->student->notify(new FeedbackReplied($feedback));

        return redirect()->route('admin.feedbacks.index')->with('success', 'Feedback replied successfully.');
    }
}
