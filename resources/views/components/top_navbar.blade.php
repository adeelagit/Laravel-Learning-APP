<nav class="fixed top-0 left-0 right-0 z-50 bg-white border-b border-gray-200 shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                
                <!-- Brand -->
                <div class="flex items-center">
                    <a href="/" class="text-xl font-bold text-gray-800">
                        <svg class="w-8 h-8 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V20M6 6h12M6 20h12M6 6v14M18 6v14"/>
                        </svg>

                        <span class="text-2xl font-extrabold tracking-wide text-gray-800">
                            Learn<span class="text-indigo-600">Up</span>
                        </span>                    
                    </a>
                </div>

                <!-- Right Side -->
                <div class="flex items-center space-x-4">
                    @guest
                        <!-- Login -->
                        <a href="{{ route('login') }}" 
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg 
                                hover:bg-gray-200 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            Login
                        </a>

                        <!-- Register -->
                        <a href="{{ route('register') }}" 
                        class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg 
                                hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            Register
                        </a>
                    @else
                        <!-- If logged in -->
                        <a href="{{ route('dashboard') }}" 
                        class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-indigo-600">
                            Dashboard
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" 
                                    class="px-4 py-2 text-sm font-medium text-red-600 hover:text-red-800">
                                Logout
                            </button>
                        </form>
                    @endguest
                </div>
            </div>
        </div>
    </nav>
