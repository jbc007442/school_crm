@extends('Dashboard.base')

@section('title', 'Accounts')

@section('content')
<div class="p-6 bg-white rounded-lg shadow">
    <h2 class="text-2xl font-bold mb-4">Accounts Management</h2>
    <p class="text-gray-600 mb-6">Manage school finances, student fees, and staff salaries here.</p>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="p-4 bg-blue-100 rounded-lg shadow text-center">
            <h3 class="text-lg font-semibold">Total Income</h3>
            <p class="text-2xl font-bold text-blue-700 mt-2">₹ 1,25,000</p>
        </div>
        <div class="p-4 bg-green-100 rounded-lg shadow text-center">
            <h3 class="text-lg font-semibold">Total Expenses</h3>
            <p class="text-2xl font-bold text-green-700 mt-2">₹ 95,000</p>
        </div>
        <div class="p-4 bg-yellow-100 rounded-lg shadow text-center">
            <h3 class="text-lg font-semibold">Balance</h3>
            <p class="text-2xl font-bold text-yellow-700 mt-2">₹ 30,000</p>
        </div>
    </div>

    <!-- Fees Table -->
    <div class="overflow-x-auto">
        <table class="w-full border border-gray-200 rounded-lg shadow">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 border">Student</th>
                    <th class="px-4 py-2 border">Class</th>
                    <th class="px-4 py-2 border">Fee Amount</th>
                    <th class="px-4 py-2 border">Status</th>
                    <th class="px-4 py-2 border">Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="px-4 py-2 border">Rahul Sharma</td>
                    <td class="px-4 py-2 border">10th A</td>
                    <td class="px-4 py-2 border">₹ 2,500</td>
                    <td class="px-4 py-2 border text-green-600 font-semibold">Paid</td>
                    <td class="px-4 py-2 border text-center">
                        <button class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600">View</button>
                    </td>
                </tr>
                <tr>
                    <td class="px-4 py-2 border">Priya Verma</td>
                    <td class="px-4 py-2 border">9th B</td>
                    <td class="px-4 py-2 border">₹ 2,000</td>
                    <td class="px-4 py-2 border text-red-600 font-semibold">Pending</td>
                    <td class="px-4 py-2 border text-center">
                        <button class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600">Collect</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection

