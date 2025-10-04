<!-- Header -->
<header class="bg-white shadow p-4 flex justify-between items-center">
    <div class="flex items-center space-x-4">
        <!-- Mobile Menu Button -->
        <button class="lg:hidden text-gray-600" onclick="toggleSidebar()">
            <i class="fa-solid fa-bars text-xl"></i>
        </button>
        <h1 class="text-xl font-bold">@yield('title', 'Dashboard')</h1>
    </div>

    <div class="flex items-center space-x-6">
        <!-- Notifications -->
        <button class="relative text-gray-600 hover:text-blue-600">
            <i class="fa-solid fa-bell text-lg"></i>
            <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full px-1">3</span>
        </button>

        <!-- Profile Dropdown (optional) -->
        <div class="relative">
            <button class="flex items-center space-x-2 text-gray-700 font-semibold">
                <i class="fa-solid fa-user-circle text-2xl"></i>
                <span class="hidden md:inline">Admin</span>
            </button>
        </div>
    </div>
</header>
