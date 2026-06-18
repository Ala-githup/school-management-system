<x-app-layout>

   <div class="py-6">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center mb-4">
        <div>
         <x-layout.page-header
        title="Teachers"
         />
       <x-layout.breadcrumb :items="[
    ['label' => 'Dashboard', 'url' => route('dashboard')],
    ['label' => 'Teachers']
]" />
         </div>
        <a href="{{ route('teachers.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
            + Add Teacher
        </a>
    </div>
    <x-alert />
    <div class="bg-white border rounded-lg overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="p-3">ID</th>
                    <th class="p-3">Name</th>
                     <th class="p-3">Email</th>
                     <th class="p-3">Phone</th>
                    <th class="p-3">Specialization</th>
                    <th class="p-3">Classroom</th>
                    <th class="p-3 text-center">Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($teachers as $teacher)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-3">{{ $teacher->id }}</td>
                        <td class="p-3">{{ $teacher->name }}</td>
                        <td class="p-3">{{ $teacher->email }}</td>
                        <td class="p-3">{{ $teacher->phone }}</td>
                        <td class="p-3">{{ $teacher->specialization }}</td>
                        <td class="p-3">{{ $teacher->classroom->name ?? '-' }}</td>

                        <td class="p-3 text-center space-x-2">
                            <a href="{{ route('teachers.edit', $teacher->id) }}"
                               class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">
                                Edit
                            </a>

                            <form action="{{ route('teachers.destroy', $teacher->id) }}"
                                  method="POST"
                                  class="inline"
                                  onsubmit="return confirm('Are you sure you want to delete this teacher?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach

                @if($teachers->isEmpty())
                    <tr>
                        <td colspan="7" class="p-4 text-center text-gray-500">
                            No teachers found
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>

    </div>
</x-app-layout>