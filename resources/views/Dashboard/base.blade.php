<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Dashboard')</title>

    <!-- Tailwind + Icons -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <!-- Extra Page Styles -->
    @stack('styles')
</head>

<body class="bg-gray-100 flex h-screen">

    <!-- Sidebar (Offcanvas on mobile) -->
    <div id="sidebar"
        class="fixed inset-y-0 left-0 w-64 bg-blue-800 text-white transform -translate-x-full transition-transform duration-300 lg:relative lg:translate-x-0 z-50">
        @include('Dashboard.layout.sidebar')
    </div>

    <!-- Overlay for mobile -->
    <div id="overlay"
        class="fixed inset-0 bg-black bg-opacity-50 hidden lg:hidden z-40"
        onclick="toggleSidebar()"></div>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col">
        @include('Dashboard.layout.header')

        <!-- Page Content -->
        <main class="flex-1 p-6 overflow-y-auto">
            @yield('content')
        </main>
    </div>

    <!-- Toggle Script -->
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }
    </script>

    <!-- Extra Page Scripts -->
    @stack('scripts')
</body>
</html>

