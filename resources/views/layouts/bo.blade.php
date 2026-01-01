<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ config('app.name') }} - BO</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">
<div class="flex h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-gray-950 text-white flex flex-col">
        <div class="p-4 text-xl font-bold border-b border-gray-700">
            BO
        </div>

        <nav class="flex-1 p-4 space-y-2">
            <a href="{{ route('dashboard') }}"
               class="block px-3 py-2 rounded hover:bg-gray-700">
                Dashboard
            </a>

            <a href="#"
               class="block px-3 py-2 rounded hover:bg-gray-700">
                Users
            </a>

            <a href="#"
               class="block px-3 py-2 rounded hover:bg-gray-700">
                Master Data
            </a>

            <a href="#"
               class="block px-3 py-2 rounded hover:bg-gray-700">
                Reports
            </a>
        </nav>

        <!-- Logout -->
        <form method="POST" action="{{ route('logout') }}" class="p-4 border-t border-gray-700">
            @csrf
            <button class="w-full text-left px-3 py-2 rounded hover:bg-red-600">
                Logout
            </button>
        </form>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-6 overflow-y-auto">
        @yield('content')
    </main>

</div>
</body>
</html>
