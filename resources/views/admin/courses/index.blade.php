<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Courses') }}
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
                    <div class="flex justify-between mb-4">
                        <h2 class="font-semibold text-xl text-gray-700 leading-tight">Courses</h2>
                        <a href="{{ route('admin.courses.create') }}" class="bg-gray-800 text-white px-4 py-2 rounded hover:bg-gray-900">Create New Course</a>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2">
                        @foreach ($courses as $course)
                            <div class="bg-gray-100 p-4 rounded-lg shadow py-4 pr-4 pl-8 mr-6 mb-6">
                                <h2 class="font-semibold text-lg">{{ $course->title }}</h2>
                                <p class="text-gray-500">{{ Str::limit($course->description, 100) }}</p>
                                <div class="mt-4 flex justify-between items-center">
                                    <a href="{{ route('admin.courses.edit', $course->id) }}" class="text-blue-600 hover:text-blue-800">Edit</a>
                                    <form action="{{ route('admin.courses.destroy', $course->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800">Delete</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
