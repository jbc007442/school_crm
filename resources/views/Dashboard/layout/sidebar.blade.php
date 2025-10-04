<!-- Sidebar -->
<div class="flex flex-col h-full">
    <div class="p-4 text-2xl font-bold border-b border-blue-700 flex items-center space-x-2">
        <i class="fa-solid fa-school"></i>
        <span>School Admin</span>
    </div>

    <nav class="flex-1 p-4 space-y-2" x-data="{ openStudents: false, openUsers: false, openTeachers: false }">

        <a href="{{ url('/dashboard') }}" class="block py-2 px-3 rounded-lg hover:bg-blue-700">
            <i class="fa-solid fa-house mr-2"></i> Dashboard
        </a>

        <!-- Students Dropdown -->
        <div>
            <button @click="openStudents = !openStudents"
                class="w-full flex justify-between items-center py-2 px-3 rounded-lg hover:bg-blue-700">
                <span><i class="fa-solid fa-user-graduate mr-2"></i> Students</span>
                <i :class="openStudents ? 'fa-solid fa-chevron-up' : 'fa-solid fa-chevron-down'"></i>
            </button>

            <div x-show="openStudents" x-cloak class="ml-6 mt-1 space-y-1">
                <a href="{{ url('/students') }}" class="block py-2 px-3 rounded-lg hover:bg-blue-700">
                    <i class="fa-solid fa-user-graduate mr-2"></i> Create Student
                </a>
                <a href="{{ url('/homework') }}" class="block py-2 px-3 rounded-lg hover:bg-blue-700">
                    <i class="fa-solid fa-book-open mr-2"></i> Homework
                </a>
            </div>
        </div>

        <!-- Teachers Dropdown -->
        <div>
            <button @click="openTeachers = !openTeachers"
                class="w-full flex justify-between items-center py-2 px-3 rounded-lg hover:bg-blue-700">
                <span><i class="fa-solid fa-chalkboard-teacher mr-2"></i> Teachers</span>
                <i :class="openTeachers ? 'fa-solid fa-chevron-up' : 'fa-solid fa-chevron-down'"></i>
            </button>

            <div x-show="openTeachers" x-cloak class="ml-6 mt-1 space-y-1">
                <a href="{{ url('/teachers') }}" class="block py-2 px-3 rounded-lg hover:bg-blue-700">
                    <i class="fa-solid fa-list mr-2"></i> Teacher List
                </a>
                <a href="{{ url('/assign-homework') }}" class="block py-2 px-3 rounded-lg hover:bg-blue-700">
                    <i class="fa-solid fa-book mr-2"></i> Assign Homework
                </a>
                <a href="{{ url('/attendance') }}" class="block py-2 px-3 rounded-lg hover:bg-blue-700">
                    <i class="fa-solid fa-clipboard-check mr-2"></i> Mark Attendance
                </a>
                <a href="{{ url('/timetable') }}" class="block py-2 px-3 rounded-lg hover:bg-blue-700">
                    <i class="fa-solid fa-table mr-2"></i> Class Routine
                </a>
            </div>
        </div>

        <!-- Users Dropdown -->
        <div>
            <button @click="openUsers = !openUsers"
                class="w-full flex justify-between items-center py-2 px-3 rounded-lg hover:bg-blue-700">
                <span><i class="fa-solid fa-users-gear mr-2"></i> Users</span>
                <i :class="openUsers ? 'fa-solid fa-chevron-up' : 'fa-solid fa-chevron-down'"></i>
            </button>

            <div x-show="openUsers" x-cloak class="ml-6 mt-1 space-y-1">
                <a href="{{ url('/admission') }}" class="block py-2 px-3 rounded-lg hover:bg-blue-700">
                    <i class="fa-solid fa-file-circle-plus mr-2"></i> Admission Form
                </a>
                <a href="{{ url('/teacher-form') }}" class="block py-2 px-3 rounded-lg hover:bg-blue-700">
                    <i class="fa-solid fa-chalkboard-user mr-2"></i> Teacher Form
                </a>
                <a href="{{ url('/employee') }}" class="block py-2 px-3 rounded-lg hover:bg-blue-700">
                    <i class="fa-solid fa-user-tie mr-2"></i> Employee
                </a>

                <a href="{{ url('/users') }}" class="block py-2 px-3 rounded-lg hover:bg-blue-700">
                    <i class="fa-solid fa-list mr-2"></i> User List
                </a>
                <a href="{{ url('/create-subuser') }}" class="block py-2 px-3 rounded-lg hover:bg-blue-700">
                    <i class="fa-solid fa-user-plus mr-2"></i> Create Subuser
                </a>
            </div>
        </div>

        <!-- Other Menu Items -->
        <a href="{{ url('/librarian') }}" class="block py-2 px-3 rounded-lg hover:bg-blue-700">
            <i class="fa-solid fa-book mr-2"></i> Librarian
        </a>
        <div x-data="{ openExam: false }">
            <!-- Button -->
            <button @click="openExam = !openExam"
                class="w-full flex justify-between items-center py-2 px-3 rounded-lg hover:bg-blue-700">
                <span><i class="fa-solid fa-book mr-2"></i> Exam</span>
                <i :class="openExam ? 'fa-solid fa-chevron-up' : 'fa-solid fa-chevron-down'"></i>
            </button>

            <!-- Dropdown Links -->
            <div x-show="openExam" x-cloak class="ml-6 mt-1 space-y-1">
                <a href="{{ url('/datesheet') }}" class="block py-2 px-3 rounded-lg hover:bg-blue-700">
                    <i class="fa-solid fa-calendar-days mr-2"></i> Datesheet
                </a>
                <a href="{{ url('/admit-card') }}" class="block py-2 px-3 rounded-lg hover:bg-blue-700">
                    <i class="fa-solid fa-id-card mr-2"></i> Admit Card
                </a>
                <a href="{{ url('/result') }}" class="block py-2 px-3 rounded-lg hover:bg-blue-700">
                    <i class="fa-solid fa-square-poll-vertical mr-2"></i> Result
                </a>
            </div>
        </div>

        <a href="{{ url('/parents') }}" class="block py-2 px-3 rounded-lg hover:bg-blue-700">
            <i class="fa-solid fa-users mr-2"></i> Parents
        </a>
        <a href="{{ url('/accounts') }}" class="block py-2 px-3 rounded-lg hover:bg-blue-700">
            <i class="fa-solid fa-wallet mr-2"></i> Accounts
        </a>
        <a href="{{ url('/settings') }}" class="block py-2 px-3 rounded-lg hover:bg-blue-700">
            <i class="fa-solid fa-gear mr-2"></i> Settings
        </a>
    </nav>

    <div class="p-4 border-t border-blue-700">
        <a href="{{ url('/logout') }}" class="block py-2 px-3 rounded-lg hover:bg-blue-700">
            <i class="fa-solid fa-right-from-bracket mr-2"></i> Logout
        </a>
    </div>
</div>

<script src="//unpkg.com/alpinejs" defer></script>
