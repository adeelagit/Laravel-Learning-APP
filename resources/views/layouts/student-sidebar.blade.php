<aside class="w-64 h-screen border-r shadow-md fixed">
    <!-- Logo / Title -->
    <div class="mb-4 text-center">
        <i class="fas fa-graduation-cap fa-2x mb-2"></i>
        <h5 class="fw-bold">My Learning Hub</h5>
        <small>Powered by LearnUp</small>
    </div>

    <nav class="mt-4 px-4 space-y-2">
        <a href="{{ route('student.dashboard') }}" class="nav-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
            <i class="fas fa-home me-2"></i> Dashboard
        </a>

        <a href="{{ route('student.lessons.index') }}" class="nav-link {{ request()->routeIs('student.lessons.index') ? 'active' : '' }}">
            <i class="fas fa-book-open me-2"></i> My Lessons
        </a>

        <a href="{{ route('student.games.index') }}" class="nav-link {{ request()->routeIs('student.games.index') ? 'active' : '' }}">
            <i class="fas fa-gamepad me-2"></i> My Games
        </a>

        <a href="{{ route('student.practice-questions') }}" class="nav-link {{ request()->routeIs('student.practice-questions') ? 'active' : '' }}">
            📝 Practice Questions
        </a>
   
        <a href="{{ route('student.quizzes') }}" class="nav-link {{ request()->routeIs('student.quizzes') ? 'active' : '' }}">
            📊 Quizzes
        </a>

        <a href="{{ route('student.feedback') }}" class="nav-link {{ request()->routeIs('student.feedback') ? 'active' : '' }} position-relative">
            💬 Feedback
            @if(isset($unreadFeedbackCount) && $unreadFeedbackCount > 0)
            <span class="badge bg-danger position-absolute top-0 start-100 translate-middle">
                {{ $unreadFeedbackCount }}
            </span>
        @endif
        </a>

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
