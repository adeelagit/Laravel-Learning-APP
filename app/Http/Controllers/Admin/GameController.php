<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Game;
use App\Models\Grade;
use App\Models\Topic;

class GameController extends Controller
{
    public function index()
    {
        $games = Game::with(['grade', 'topic'])->latest()->paginate(10);
        return view('admin.games.index', compact('games'));
    }

    public function create()
    {
        $grades = Grade::all();
        $topics = Topic::all();
        return view('admin.games.create', compact('grades', 'topics'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'grade_id' => 'required|exists:grades,id',
            'topic_id' => 'required|exists:topics,id',
            'game_url' => 'required|url',
        ]);

        Game::create($request->all());

        return redirect()->route('admin.games.index')->with('success', 'Game created successfully.');
    }

    public function edit(Game $game)
    {
        $grades = Grade::all();
        $topics = Topic::where('grade_id', $game->grade_id)->get();

        return view('admin.games.edit', compact('game', 'grades', 'topics'));
    }

    public function update(Request $request, Game $game)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'grade_id' => 'required|exists:grades,id',
            'topic_id' => 'required|exists:topics,id',
            'game_url' => 'required|url',
        ]);

        $game->update($request->all());

        return redirect()->route('admin.games.index')->with('success', 'Game updated successfully.');
    }

    public function destroy(Game $game)
    {
        $game->delete();

        return redirect()->route('admin.games.index')->with('success', 'Game deleted successfully.');
    }

    // Student: View games by grade
    public function studentGames()
    {
        $studentGrade = auth()->user()->grade;
        $studentGradeId = grade::where('name',$studentGrade)->pluck('id');
        $games = Game::where('grade_id', $studentGradeId)->get();

        return view('student.games.index', compact('games'));
    }
}
