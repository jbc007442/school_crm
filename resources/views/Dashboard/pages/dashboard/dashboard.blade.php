@extends('Dashboard.base')

@section('title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    <!-- Card: Students -->
    <div class="bg-white rounded-xl shadow p-6 flex items-center justify-between">
        <div>
            <h3 class="text-gray-600 font-medium">Students</h3>
            <p class="text-2xl font-bold text-blue-600">1,245</p>
        </div>
        <div class="bg-blue-100 p-4 rounded-full">
            <i class="fa-solid fa-user-graduate text-blue-600 text-2xl"></i>
        </div>
    </div>

    <!-- Card: Teachers -->
    <div class="bg-white rounded-xl shadow p-6 flex items-center justify-between">
        <div>
            <h3 class="text-gray-600 font-medium">Teachers</h3>
            <p class="text-2xl font-bold text-green-600">58</p>
        </div>
        <div class="bg-green-100 p-4 rounded-full">
            <i class="fa-solid fa-chalkboard-teacher text-green-600 text-2xl"></i>
        </div>
    </div>

    <!-- Card: Parents -->
    <div class="bg-white rounded-xl shadow p-6 flex items-center justify-between">
        <div>
            <h3 class="text-gray-600 font-medium">Parents</h3>
            <p class="text-2xl font-bold text-purple-600">890</p>
        </div>
        <div class="bg-purple-100 p-4 rounded-full">
            <i class="fa-solid fa-users text-purple-600 text-2xl"></i>
        </div>
    </div>

    <!-- Card: Accounts -->
    <div class="bg-white rounded-xl shadow p-6 flex items-center justify-between">
        <div>
            <h3 class="text-gray-600 font-medium">Accounts</h3>
            <p class="text-2xl font-bold text-red-600">$45,200</p>
        </div>
        <div class="bg-red-100 p-4 rounded-full">
            <i class="fa-solid fa-wallet text-red-600 text-2xl"></i>
        </div>
    </div>
</div>

<!-- Chart & Recent Activities -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6">
    <!-- Chart Placeholder -->
    <div class="col-span-2 bg-white rounded-xl shadow p-6">
        <h2 class="text-lg font-bold text-gray-700 mb-4">Student Enrollment Trend</h2>
        <div class="h-64 flex items-center justify-center text-gray-400">
            📊 Chart Coming Soon
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-lg font-bold text-gray-700 mb-4">Recent Activities</h2>
        <ul class="space-y-3 text-gray-600">
            <li>✅ New student <span class="font-semibold">John Doe</span> registered.</li>
            <li>📢 Teacher meeting scheduled for <span class="font-semibold">Monday</span>.</li>
            <li>💰 School fee collection updated.</li>
            <li>📝 Exam schedule released.</li>
        </ul>
    </div>
</div>
@endsection

