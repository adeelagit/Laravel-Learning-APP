<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __($course->title) }}
        </h2>
    </x-slot>

    {{-- Sidebar --}}
    <x-slot name="sidebar">
        @include('layouts.admin-sidebar')
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h1 class="text-2xl font-bold mb-4">{{ $course->title }}</h1>
                    <p class="mb-4">{{ $course->description }}</p>

                    <a href="{{ route('admin.courses.index') }}" class="bg-indigo-600 text-white p-2 rounded">Back to Courses</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
