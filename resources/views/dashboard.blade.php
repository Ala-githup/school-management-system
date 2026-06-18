<x-app-layout>
<div class="py-6">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <x-layout.page-header
        title="Dashboard"
        description="School Management System Overview"
    />

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6" style="margin-top:30px;">

        <a
            href="{{ route('classrooms.index') }}"
            class="block bg-white rounded-lg shadow p-6 hover:shadow-lg transition"
        >
            <h3 class="text-lg font-semibold text-gray-700">
                Classrooms
            </h3>

            <p class="mt-4 text-4xl font-bold text-indigo-600">
                {{ $classroomsCount }}
            </p>
        </a>

        <a
            href="{{ route('teachers.index') }}"
            class="block bg-white rounded-lg shadow p-6 hover:shadow-lg transition"
        >
            <h3 class="text-lg font-semibold text-gray-700">
                Teachers
            </h3>

            <p class="mt-4 text-4xl font-bold text-indigo-600">
                {{ $teachersCount }}
            </p>
        </a>

        <a
            href="{{ route('students.index') }}"
            class="block bg-white rounded-lg shadow p-6 hover:shadow-lg transition"
        >
            <h3 class="text-lg font-semibold text-gray-700">
                Students
            </h3>

            <p class="mt-4 text-4xl font-bold text-indigo-600">
                {{ $studentsCount }}
            </p>
        </a>

    </div>
</div>
</div>
</x-app-layout>