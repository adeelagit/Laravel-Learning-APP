<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Quizzes') }}
        </h2>
    </x-slot>

    {{-- Sidebar --}}
    <x-slot name="sidebar">
        @include('layouts.admin-sidebar')
    </x-slot>

    <div class="p-6">
        <h2 class="text-2xl font-bold mb-4">All Quizzes</h2>
        <a href="{{ route('admin.quizzes.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded">+ New Quiz</a>

        <ul class="mt-4">
            @foreach ($quizzes as $quiz)
                <li class="border p-3 mb-2 flex justify-between items-center bg-white">
                    <span>{{ $quiz->title }}</span>
                    <div>
                        <a href="{{ route('admin.quizzes.edit', $quiz->id) }}" class="text-blue-600 mr-2">Edit</a>
                        <form action="{{ route('admin.quizzes.destroy', $quiz->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600">Delete</button>
                        </form>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
</x-app-layout>
