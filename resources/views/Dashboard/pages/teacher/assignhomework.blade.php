@extends('Dashboard.base')

@section('title', 'Assign Homework')

@section('content')
<div class="p-6 bg-white rounded-lg shadow">
    <h2 class="text-2xl font-bold mb-4">Assign Homework</h2>
    <p class="text-gray-600 mb-6">Fill the form below to assign homework to a class.</p>

    <!-- Homework Form -->
    <form>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Title</label>
                <input type="text" placeholder="Enter homework title" class="mt-1 w-full border rounded-lg p-2">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Subject</label>
                <select class="mt-1 w-full border rounded-lg p-2">
                    <option>Math</option>
                    <option>Science</option>
                    <option>English</option>
                    <option>History</option>
                </select>
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Description</label>
            <textarea rows="3" placeholder="Enter homework details" class="mt-1 w-full border rounded-lg p-2"></textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Due Date</label>
                <input type="date" class="mt-1 w-full border rounded-lg p-2">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Class & Section</label>
                <select class="mt-1 w-full border rounded-lg p-2">
                    <option>Class 10 - A</option>
                    <option>Class 10 - B</option>
                    <option>Class 9 - A</option>
                    <option>Class 9 - B</option>
                </select>
            </div>
        </div>

        <button type="button" class="bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700">
            Assign Homework
        </button>
    </form>
</div>
@endsection
