@extends('admin.dashboard')

@section('content')
<div class="container mt-4">
    <h2>Games</h2>

    <a href="{{ route('admin.games.create') }}" class="btn btn-primary mb-3">Add New Game</a>

    @if($games->count())
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Grade</th>
                    <th>Topic</th>
                    <th>Game URL</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($games as $game)
                <tr>
                    <td>{{ $game->title }}</td>
                    <td>{{ $game->grade->name }}</td>
                    <td>{{ $game->topic->title }}</td>
                    <td><a href="{{ $game->game_url }}" target="_blank">Play Game</a></td>
                    <td>
                        <a href="{{ route('admin.games.edit', $game->id) }}" class="btn btn-sm btn-warning">Edit</a>

                        <form action="{{ route('admin.games.destroy', $game->id) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Delete this game?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{ $games->links() }}

    @else
        <p>No games found.</p>
    @endif
</div>
@endsection
