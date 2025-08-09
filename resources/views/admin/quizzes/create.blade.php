<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create New Quiz') }}
        </h2>
    </x-slot>

    {{-- Sidebar --}}
    <x-slot name="sidebar">
        @include('layouts.admin-sidebar')
    </x-slot>

    <div class="p-6">
        <h2 class="text-2xl font-bold mb-4">{{ isset($quiz) ? 'Edit Quiz' : 'Create Quiz' }}</h2>

        <form method="POST" action="{{ isset($quiz) ? route('admin.quizzes.update', $quiz->id) : route('admin.quizzes.store') }}">
            @csrf
            @if(isset($quiz)) @method('PUT') @endif

            <div class="mb-4">
                <x-label for="title" value="Quiz Title" />
                <x-input name="title" value="{{ old('title', $quiz->title ?? '') }}" required />
            </div>

            <div class="mb-4">
                <x-label for="description" value="Description" />
                <textarea name="description" class="w-full border rounded">{{ old('description', $quiz->description ?? '') }}</textarea>
            </div>

            <x-button>{{ isset($quiz) ? 'Update' : 'Create' }}</x-button>
        </form>
    </div>
</x-app-layout>
