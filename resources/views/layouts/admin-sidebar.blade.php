<aside class="w-64 h-screen border-r shadow-md fixed">
    <div class="p-4 text-center text-xl font-bold text-indigo-700 border-b">
        LearnUp Admin
    </div>

    <nav class="mt-4 px-4 space-y-2">
        <a href="{{ route('admin.dashboard') }}"
           class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active fw-bold bg-white text-dark rounded' : '' }}">
            🏠 Dashboard
        </a>

        <a href="{{ route('admin.students') }}"
           class="nav-link {{ request()->routeIs('admin.students') ? 'active fw-bold bg-white text-dark rounded' : '' }}">
            🎓 Students
        </a>

        <a href="{{ route('admin.grades.index') }}"
           class="nav-link {{ request()->routeIs('admin.grades.*') ? 'active fw-bold bg-white text-dark rounded' : '' }}">
            🗂️ Grades
        </a>

        <a href="{{ route('admin.topics.index') }}" class="nav-link {{ request()->routeIs('admin.topics.*') ? 'active fw-bold bg-white text-dark rounded' : '' }}">
           📚 Topics
        </a>

        <a href="{{ route('admin.lesson-content.index') }}" class="nav-link {{ request()->routeIs('admin.lesson-content.*') ? 'active fw-bold bg-white text-dark rounded' : '' }}">
            <i class="fas fa-file-upload"></i> Lesson Content
        </a>

        <a href="{{ route('admin.practice-questions.index') }}" class="nav-link {{ request()->routeIs('admin.practice-questions.*') ? 'active fw-bold bg-white text-dark rounded' : '' }}">
            <i class="fas fa-question-circle"></i> Practice Questions
        </a>

        <a href="{{ route('admin.quizzes.index') }}" class="nav-link {{ request()->routeIs('admin.quizzes.*') ? 'active fw-bold bg-white text-dark rounded' : '' }}">
            <i class="fas fa-list-alt"></i> Quizzes
        </a>

        <a href="{{ route('admin.games.index') }}" class="nav-link {{ request()->routeIs('admin.games.*') ? 'active fw-bold bg-white text-dark rounded' : '' }}">
            <i class="fas fa-gamepad"></i> Games
        </a>

        <a href="{{ route('admin.feedbacks.index') }}" class="nav-link {{ request()->routeIs('admin.feedbacks.*') ? 'active fw-bold bg-white text-dark rounded' : '' }}">
            💬 Student Feedback
        </a>

        {{-- <a href="{{ route('admin.courses.index') }}"
           class="block py-2 px-4 rounded hover:bg-indigo-100 {{ request()->routeIs('admin.courses.*') ? 'bg-indigo-200 font-semibold' : '' }}">
            📚 Courses
        </a>

        <a href="{{ route('admin.quizzes.index') }}"
           class="block py-2 px-4 rounded hover:bg-indigo-100 {{ request()->routeIs('admin.quizzes.*') ? 'bg-indigo-200 font-semibold' : '' }}">
            ❓ Quizzes
        </a>

        <a href="#"
           class="block py-2 px-4 rounded hover:bg-indigo-100">
            👩‍🏫 Teachers
        </a>

        
        <a href="#"
           class="block py-2 px-4 rounded hover:bg-indigo-100">
            📖 Lessons
        </a>

        <a href="#"
           class="block py-2 px-4 rounded hover:bg-indigo-100">
            📊 Reports
        </a>

        <a href="#"
           class="block py-2 px-4 rounded hover:bg-indigo-100">
            🎮 Gamification
        </a>

        <a href="#"
           class="block py-2 px-4 rounded hover:bg-indigo-100">
            🔔 Notifications
        </a>

        <a href="#"
           class="block py-2 px-4 rounded hover:bg-indigo-100">
            ⚙️ Settings
        </a>

        <a href="#"
           class="block py-2 px-4 rounded hover:bg-indigo-100">
            💬 Feedback
        </a> --}}

        <a href="{{ route('logout') }}"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
           class="block py-2 px-4 rounded hover:bg-red-100 text-red-600">
            🔒 Logout
        </a>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
            @csrf
        </form>
    </nav>
</aside>
