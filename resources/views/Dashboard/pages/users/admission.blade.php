@extends('Dashboard.base')

@section('title', 'Admission')

@section('content')
    <div class="bg-white shadow rounded-xl p-6">
        <h2 class="text-2xl font-bold mb-4 text-gray-700">Student Admission Form</h2>

        <form class="space-y-6">
            <!-- Student & Parent Section -->
            <div id="student-parent" class="tab-content space-y-4">
                <h3 class="text-lg font-semibold text-gray-700">Student & Parent Registration</h3>

                <!-- Profile Image Upload -->
                <div class="flex items-center justify-center w-full">
                    <label for="profileImage"
                        class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100">
                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                            <svg class="w-8 h-8 mb-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6H16a5 5 0 010 10h-1"></path>
                            </svg>
                            <p class="text-sm text-gray-500"><span class="font-semibold">Click to upload</span> or drag and
                                drop</p>
                            <p class="text-xs text-gray-400">PNG, JPG (Max 2MB)</p>
                        </div>
                        <input id="profileImage" type="file" class="hidden" accept="image/*" />
                    </label>
                </div>

                <!-- Student Info -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <input type="text" placeholder="Student Full Name" class="form-input">
                    <input type="text" placeholder="Roll No" class="form-input">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <input type="text" placeholder="Class" class="form-input">
                    <input type="text" placeholder="Admission No" class="form-input">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <input type="email" placeholder="Student Email" class="form-input">
                    <input type="text" placeholder="Student Mobile No" class="form-input">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <input type="text" placeholder="Student ID" class="form-input">
                    <input type="text" placeholder="Student Password" class="form-input">
                </div>

                <!-- Gender + Blood Group -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Gender -->
                    <div class="relative w-full">
                        <input type="text" id="genderInput" placeholder="Please choose Gender"
                            class="form-input cursor-pointer" readonly onclick="toggleGenderDropdown()">
                        <ul id="genderDropdown" class="dropdown hidden">
                            <li onclick="selectGender('Male')">Male</li>
                            <li onclick="selectGender('Female')">Female</li>
                            <li onclick="selectGender('Other')">Other</li>
                        </ul>
                        <input type="hidden" id="gender" name="gender">
                    </div>

                    <!-- Blood Group -->
                    <div class="relative w-full">
                        <input type="text" id="bloodGroupInput" placeholder="Select Blood Group"
                            class="form-input cursor-pointer" readonly onclick="toggleBloodGroupDropdown()">
                        <ul id="bloodGroupDropdown" class="dropdown hidden">
                            <li onclick="selectBloodGroup('A+')">A+</li>
                            <li onclick="selectBloodGroup('A-')">A-</li>
                            <li onclick="selectBloodGroup('B+')">B+</li>
                            <li onclick="selectBloodGroup('B-')">B-</li>
                            <li onclick="selectBloodGroup('O+')">O+</li>
                            <li onclick="selectBloodGroup('O-')">O-</li>
                            <li onclick="selectBloodGroup('AB+')">AB+</li>
                            <li onclick="selectBloodGroup('AB-')">AB-</li>
                        </ul>
                        <input type="hidden" id="bloodGroup" name="blood_group">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <input type="text" id="dob" placeholder="Date of Birth" onfocus="this.type='date'"
                        onblur="if(!this.value)this.type='text'" class="form-input">
                    <input type="text" placeholder="City" class="form-input">
                </div>

                <textarea placeholder="Enter Current Address" rows="3" class="form-input resize-none"></textarea>
                <hr class="my-4">
                <textarea placeholder="Enter Permanent Address" rows="3" class="form-input resize-none"></textarea>

                <!-- Country + State -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <input type="text" placeholder="Nationality" class="form-input">

                    <div class="relative w-full">
                        <input type="text" id="stateSearch" placeholder="Select State / UT"
                            class="form-input cursor-pointer" onclick="toggleStateDropdown()" readonly>
                        <div id="stateDropdown" class="dropdown hidden max-h-60 overflow-y-auto">
                            <ul id="stateList">
                                <!-- States -->
                                <li onclick="selectState(this)">Andhra Pradesh</li>
                                <li onclick="selectState(this)">Arunachal Pradesh</li>
                                <li onclick="selectState(this)">Assam</li>
                                <li onclick="selectState(this)">Bihar</li>
                                <li onclick="selectState(this)">Chhattisgarh</li>
                                <li onclick="selectState(this)">Goa</li>
                                <li onclick="selectState(this)">Gujarat</li>
                                <li onclick="selectState(this)">Haryana</li>
                                <li onclick="selectState(this)">Himachal Pradesh</li>
                                <li onclick="selectState(this)">Jharkhand</li>
                                <li onclick="selectState(this)">Karnataka</li>
                                <li onclick="selectState(this)">Kerala</li>
                                <li onclick="selectState(this)">Madhya Pradesh</li>
                                <li onclick="selectState(this)">Maharashtra</li>
                                <li onclick="selectState(this)">Manipur</li>
                                <li onclick="selectState(this)">Meghalaya</li>
                                <li onclick="selectState(this)">Mizoram</li>
                                <li onclick="selectState(this)">Nagaland</li>
                                <li onclick="selectState(this)">Odisha</li>
                                <li onclick="selectState(this)">Punjab</li>
                                <li onclick="selectState(this)">Rajasthan</li>
                                <li onclick="selectState(this)">Sikkim</li>
                                <li onclick="selectState(this)">Tamil Nadu</li>
                                <li onclick="selectState(this)">Telangana</li>
                                <li onclick="selectState(this)">Tripura</li>
                                <li onclick="selectState(this)">Uttar Pradesh</li>
                                <li onclick="selectState(this)">Uttarakhand</li>
                                <li onclick="selectState(this)">West Bengal</li>
                                <!-- Union Territories -->
                                <li onclick="selectState(this)">Andaman and Nicobar Islands</li>
                                <li onclick="selectState(this)">Chandigarh</li>
                                <li onclick="selectState(this)">Dadra and Nagar Haveli and Daman and Diu</li>
                                <li onclick="selectState(this)">Delhi</li>
                                <li onclick="selectState(this)">Jammu and Kashmir</li>
                                <li onclick="selectState(this)">Ladakh</li>
                                <li onclick="selectState(this)">Lakshadweep</li>
                                <li onclick="selectState(this)">Puducherry</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <!-- Father's Info -->
                <h4 class="text-md font-semibold text-gray-700">Father's Information</h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <input type="text" placeholder="Father's Full Name" class="form-input">
                    <input type="email" placeholder="Father's Email" class="form-input">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <input type="text" placeholder="Father's Mobile No" class="form-input">
                    <input type="text" placeholder="Father's Occupation" class="form-input">
                </div>

                <!-- Father Salary -->
                <div class="relative salary-picker">
                    <button type="button" class="form-input text-left" onclick="toggleSalaryDropdown(this)">
                        Select Father's Salary Range
                    </button>
                    <div class="salary-dropdown hidden">
                        <input type="text" class="form-input salary-search" placeholder="Search salary..."
                            onkeyup="filterSalaryOptions(this)">
                        <ul class="salary-options">
                            <li onclick="selectSalaryOption(this, 'Below 20,000')">Below 20,000</li>
                            <li onclick="selectSalaryOption(this, '20,000 - 50,000')">20,000 - 50,000</li>
                            <li onclick="selectSalaryOption(this, '50,000 - 100,000')">50,000 - 100,000</li>
                            <li onclick="selectSalaryOption(this, 'Above 100,000')">Above 100,000</li>
                        </ul>
                    </div>
                    <input type="hidden" name="fatherSalary">
                </div>

                <hr class="my-4">

                <!-- Mother's Info -->
                <h4 class="text-md font-semibold text-gray-700">Mother's Information</h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <input type="text" placeholder="Mother's Full Name" class="form-input">
                    <input type="email" placeholder="Mother's Email" class="form-input">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <input type="text" placeholder="Mother's Mobile No" class="form-input">
                    <input type="text" placeholder="Mother's Occupation" class="form-input">
                </div>

                <!-- Mother Salary -->
                <div class="relative salary-picker">
                    <button type="button" class="form-input text-left" onclick="toggleSalaryDropdown(this)">
                        Select Mother's Salary Range
                    </button>
                    <div class="salary-dropdown hidden">
                        <input type="text" class="form-input salary-search" placeholder="Search salary..."
                            onkeyup="filterSalaryOptions(this)">
                        <ul class="salary-options">
                            <li onclick="selectSalaryOption(this, 'Below 20,000')">Below 20,000</li>
                            <li onclick="selectSalaryOption(this, '20,000 - 50,000')">20,000 - 50,000</li>
                            <li onclick="selectSalaryOption(this, '50,000 - 100,000')">50,000 - 100,000</li>
                            <li onclick="selectSalaryOption(this, 'Above 100,000')">Above 100,000</li>
                        </ul>
                    </div>
                    <input type="hidden" name="motherSalary">
                </div>

                <!-- Terms & Conditions -->
                <div class="flex items-center mt-4 mb-4">
                    <input id="terms" name="terms" type="checkbox" required
                        class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                    <label for="terms" class="ml-2 block text-sm text-gray-700">
                        I agree to the <a href="{{ url('/terms') }}" class="text-blue-600 hover:underline">Terms &
                            Conditions</a>
                    </label>
                </div>

                <!-- Submit -->
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg">
                    Register
                </button>
            </div>
        </form>
    </div>
@endsection

@push('styles')
    <link href="{{ asset('css/dashboard/admission/admission.css') }}" rel="stylesheet">
@endpush

@push('scripts')
    <script src="{{ asset('js/dashboard/admission/admission.js') }}"></script>
@endpush
