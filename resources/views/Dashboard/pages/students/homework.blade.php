@extends('Dashboard.base')

@section('title', 'My Homework')

@section('content')
<div class="p-6 bg-white rounded-lg shadow">
    <h2 class="text-2xl font-bold mb-4">My Homework</h2>
    <p class="text-gray-600 mb-6">Check your assigned homework below.</p>

    <!-- Homework Table -->
    <div class="overflow-x-auto">
        <table class="w-full border-collapse border">
            <thead>
                <tr class="bg-gray-100 text-left">
                    <th class="border p-3">Title</th>
                    <th class="border p-3">Subject</th>
                    <th class="border p-3">Description</th>
                    <th class="border p-3">Due Date</th>
                    <th class="border p-3">Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="border p-3">Algebra Exercises</td>
                    <td class="border p-3">Math</td>
                    <td class="border p-3">Solve chapter 3 (Q1–Q10) in notebook.</td>
                    <td class="border p-3">28 Aug 2025</td>
                    <td class="border p-3"><span class="px-2 py-1 text-sm bg-yellow-100 text-yellow-700 rounded">Pending</span></td>
                </tr>
                <tr>
                    <td class="border p-3">Science Project</td>
                    <td class="border p-3">Science</td>
                    <td class="border p-3">Prepare a model of Solar System.</td>
                    <td class="border p-3">30 Aug 2025</td>
                    <td class="border p-3"><span class="px-2 py-1 text-sm bg-green-100 text-green-700 rounded">Completed</span></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection

