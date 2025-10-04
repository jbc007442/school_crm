@extends('Dashboard.base')

@section('title', 'Attendance')

@section('content')
<div class="p-6 bg-white rounded-lg shadow">
    <h2 class="text-2xl font-bold mb-4">Attendance Management</h2>
    <p class="text-gray-600 mb-6">Mark today’s attendance below.</p>

    <!-- Date -->
    <div class="mb-6 flex justify-between items-center">
        <h3 class="text-lg font-semibold">Date: {{ date('d M Y') }}</h3>
    </div>

    <!-- Student Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        <!-- Student Card -->
        <div class="bg-white border rounded-lg shadow p-4 flex flex-col items-center">
            <img src="https://invalid-url.com/missing.jpg"
                 alt="Student"
                 class="w-24 h-24 rounded-full mb-3 object-cover"
                 onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name=John+Doe&background=random';">

            <h4 class="font-bold text-lg">John Doe</h4>
            <p class="text-gray-500 text-sm mb-3">Class 10 - Section A</p>
            <div class="flex space-x-3">
                <button onclick="markAttendance(this, 'present')"
                        class="px-4 py-2 rounded-lg border text-gray-600 hover:bg-green-100">
                    Present
                </button>
                <button onclick="markAttendance(this, 'absent')"
                        class="px-4 py-2 rounded-lg border text-gray-600 hover:bg-red-100">
                    Absent
                </button>
            </div>
        </div>

        <!-- Another Student -->
        <div class="bg-white border rounded-lg shadow p-4 flex flex-col items-center">
            <img src=""
                 alt="Student"
                 class="w-24 h-24 rounded-full mb-3 object-cover"
                 onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name=Emma+Watson&background=random';">

            <h4 class="font-bold text-lg">Emma Watson</h4>
            <p class="text-gray-500 text-sm mb-3">Class 10 - Section A</p>
            <div class="flex space-x-3">
                <button onclick="markAttendance(this, 'present')"
                        class="px-4 py-2 rounded-lg border text-gray-600 hover:bg-green-100">
                    Present
                </button>
                <button onclick="markAttendance(this, 'absent')"
                        class="px-4 py-2 rounded-lg border text-gray-600 hover:bg-red-100">
                    Absent
                </button>
            </div>
        </div>

    </div>
</div>

<script>
    function markAttendance(button, status) {
        const card = button.closest(".flex-col");

        // Reset both buttons
        const buttons = card.querySelectorAll("button");
        buttons.forEach(btn => {
            btn.classList.remove("bg-green-500", "text-white", "bg-red-500");
            btn.classList.add("border", "text-gray-600");
        });

        // Apply selected state
        if (status === "present") {
            button.classList.remove("text-gray-600");
            button.classList.add("bg-green-500", "text-white");
        } else if (status === "absent") {
            button.classList.remove("text-gray-600");
            button.classList.add("bg-red-500", "text-white");
        }
    }
</script>
@endsection


