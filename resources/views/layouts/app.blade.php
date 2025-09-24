<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>3Hand Task</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-100">
  <nav class="bg-white dark:bg-gray-800 shadow">
    <div class="max-w-7xl mx-auto px-4">
      <div class="flex justify-between items-center h-16">

        <div class="flex items-center gap-4">
          <a href="{{ route('home') }}" class="font-bold text-3xl">3Hand</a>

          <div class="hidden md:flex gap-2">
            <a href="{{ route('home') }}"
       class="px-3 py-2 rounded hover:bg-gray-200 hover:dark:bg-gray-700
              {{ request()->routeIs('home') 
                 ? ' font-bold' 
                 : 'hover:bg-gray-200 dark:hover:bg-gray-700' }}">
        Home
    </a>

            <a href="{{ route('users') }}" class="px-3 py-2 rounded hover:bg-gray-200 hover:dark:bg-gray-700  {{ request()->routeIs('users') 
                 ? ' font-bold' 
                 : 'hover:bg-gray-200 dark:hover:bg-gray-700' }}">Users</a>
          </div>
        </div>

        <div class="flex items-center gap-2">
          <button id="lang-toggle" class="px-3 py-2 rounded hover:bg-gray-200 dark:hover:bg-gray-700">EN</button>
          <button id="theme-toggle" class="px-3 py-2 rounded hover:bg-gray-200 dark:hover:bg-gray-700">Theme</button>

          <!-- mobile menu button -->
          <button id="mobile-menu-btn" class="md:hidden px-3 py-2">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
          </button>
        </div>
      </div>
    </div>

    <!-- mobile menu -->
    <div id="mobile-menu" class="md:hidden hidden px-4 pb-4">
      <a href="{{ route('home') }}" class="block py-2">Home</a>
      <a href="{{ route('users') }}" class="block py-2">Users</a>
    </div>
  </nav>

  <main class="max-w-7xl mx-auto p-4">
    @yield('content')
  </main>

  <footer class="max-w-7xl mx-auto p-4 text-sm text-center text-gray-500">
    &copy; {{ date('Y') }} 3Hand Task
  </footer>
</body>
</html>