@extends('Dashboard.base')

@section('title', 'Teachers')

@section('content')
    <div class="bg-white shadow-lg rounded-xl p-8 teacher-form">
        <h2 class="text-2xl font-bold mb-6 text-blue-700 border-b pb-3">👩‍🏫 Teacher Registration Form</h2>

        <form class="space-y-6" action="{{ url('/teachers/store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Profile Image -->
            <div class="flex items-center justify-center w-full">
                <label for="teacherImage"
                    class="flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-gray-300 rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 transition">
                    <div class="flex flex-col items-center justify-center pt-5 pb-6 text-center">
                        <svg class="w-10 h-10 mb-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6H16a5 5 0 010 10h-1"></path>
                        </svg>
                        <p class="text-sm text-gray-600"><span class="font-semibold">Click to upload</span> or drag & drop</p>
                        <p class="text-xs text-gray-400">PNG, JPG • Max 2MB</p>
                    </div>
                    <input id="teacherImage" type="file" class="hidden" accept="image/*" name="image" />
                </label>
            </div>

            <!-- Basic Info -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block mb-2 text-gray-700">Full Name</label>
                    <input type="text" name="name" placeholder="Enter full name" class="form-input" required>
                </div>
                <div>
                    <label class="block mb-2 text-gray-700">Email</label>
                    <input type="email" name="email" placeholder="Enter email" class="form-input" required>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block mb-2 text-gray-700">Phone Number</label>
                    <input type="text" name="phone" placeholder="Enter phone number" class="form-input" required>
                </div>
                <div>
                    <label class="block mb-2 text-gray-700">Subject Specialization</label>
                    <input type="text" name="subject" placeholder="e.g. Mathematics" class="form-input" required>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block mb-2 text-gray-700">Qualification</label>
                    <input type="text" name="qualification" placeholder="e.g. M.Sc. Physics" class="form-input" required>
                </div>
                <div>
                    <label class="block mb-2 text-gray-700">Years of Experience</label>
                    <input type="number" name="experience" placeholder="e.g. 5" min="0" class="form-input" required>
                </div>
            </div>

            <!-- Gender -->
            <div class="relative w-full">
                <label class="block mb-2 text-gray-700">Gender</label>
                <input type="text" id="genderInput" placeholder="Select Gender"
                    class="form-input cursor-pointer bg-white" readonly onclick="toggleGenderDropdown()">
                <ul id="genderDropdown" class="dropdown hidden">
                    <li onclick="selectGender('Male')">Male</li>
                    <li onclick="selectGender('Female')">Female</li>
                    <li onclick="selectGender('Other')">Other</li>
                </ul>
                <input type="hidden" id="gender" name="gender">
            </div>

            <!-- Address -->
            <div>
                <label class="block mb-2 text-gray-700">Address</label>
                <textarea name="address" placeholder="Enter full address" rows="3" class="form-input resize-none"></textarea>
            </div>

            <!-- Terms & Conditions -->
            <div class="flex items-center mt-2">
                <input id="terms" name="terms" type="checkbox" required
                    class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                <label for="terms" class="ml-2 text-sm text-gray-700">
                    I confirm the above details are correct
                </label>
            </div>

            <!-- Submit -->
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 px-4 rounded-lg font-semibold shadow-md transition">
                ✅ Register Teacher
            </button>
        </form>
    </div>
@endsection

@push('styles')
    <link href="{{ asset('css/dashboard/teachers/teacher.css') }}" rel="stylesheet">
@endpush

@push('scripts')
    <script src="{{ asset('js/dashboard/teachers/teacher.js') }}"></script>
@endpush
