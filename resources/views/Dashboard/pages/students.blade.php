@extends('Dashboard.base')

@section('title', 'Students')

@section('content')
<div class="bg-white shadow rounded-xl p-6">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-xl font-bold text-gray-700">Students List</h2>

        <!-- 🔎 Search Bar -->
        <form method="GET" action="{{ url('/students') }}" class="flex items-center space-x-2">
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Search students..."
                class="px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
            <button type="submit"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700 transition">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>
        </form>
    </div>

    <!-- Students Table -->
    <div class="overflow-x-auto">
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-blue-600 text-white text-left">
                    <th class="p-3">#</th>
                    <th class="p-3">Name</th>
                    <th class="p-3">Class</th>
                    <th class="p-3">Email</th>
                    <th class="p-3">Phone</th>
                    <th class="p-3 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <tr class="hover:bg-gray-50">
                    <td class="p-3">1</td>
                    <td class="p-3 font-medium">John Doe</td>
                    <td class="p-3">10th Grade</td>
                    <td class="p-3">john.doe@example.com</td>
                    <td class="p-3">+91 9876543210</td>
                    <td class="p-3 flex justify-center space-x-3">
                        <button class="text-blue-600 hover:text-blue-800">
                            <i class="fa-solid fa-pen"></i>
                        </button>
                        <button class="text-red-600 hover:text-red-800">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="p-3">2</td>
                    <td class="p-3 font-medium">Jane Smith</td>
                    <td class="p-3">9th Grade</td>
                    <td class="p-3">jane.smith@example.com</td>
                    <td class="p-3">+91 9123456780</td>
                    <td class="p-3 flex justify-center space-x-3">
                        <button class="text-blue-600 hover:text-blue-800">
                            <i class="fa-solid fa-pen"></i>
                        </button>
                        <button class="text-red-600 hover:text-red-800">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="p-3">3</td>
                    <td class="p-3 font-medium">Rahul Kumar</td>
                    <td class="p-3">8th Grade</td>
                    <td class="p-3">rahul.kumar@example.com</td>
                    <td class="p-3">+91 9988776655</td>
                    <td class="p-3 flex justify-center space-x-3">
                        <button class="text-blue-600 hover:text-blue-800">
                            <i class="fa-solid fa-pen"></i>
                        </button>
                        <button class="text-red-600 hover:text-red-800">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="p-3">4</td>
                    <td class="p-3 font-medium">Emily Johnson</td>
                    <td class="p-3">7th Grade</td>
                    <td class="p-3">emily.johnson@example.com</td>
                    <td class="p-3">+91 9001122334</td>
                    <td class="p-3 flex justify-center space-x-3">
                        <button class="text-blue-600 hover:text-blue-800">
                            <i class="fa-solid fa-pen"></i>
                        </button>
                        <button class="text-red-600 hover:text-red-800">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="p-3">5</td>
                    <td class="p-3 font-medium">Amit Sharma</td>
                    <td class="p-3">6th Grade</td>
                    <td class="p-3">amit.sharma@example.com</td>
                    <td class="p-3">+91 9112233445</td>
                    <td class="p-3 flex justify-center space-x-3">
                        <button class="text-blue-600 hover:text-blue-800">
                            <i class="fa-solid fa-pen"></i>
                        </button>
                        <button class="text-red-600 hover:text-red-800">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
