<x-app-layout>

   <div class="py-6">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center mb-4">
        <div>
         <x-layout.page-header
        title="Classroom"
         />
       <x-layout.breadcrumb :items="[
    ['label' => 'Dashboard', 'url' => route('dashboard')],
    ['label' => 'Classroom']
]" />
         </div>
        <a href="{{ route('classrooms.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
            + Add Classroom
        </a>
    </div>
    <x-alert />
    <div class="bg-white border rounded-lg overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="p-3">ID</th>
                    <th class="p-3">Name</th>
                    <th class="p-3">Capacity</th>
                    <th class="p-3 text-center">Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($classrooms as $classroom)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-3">{{ $classroom->id }}</td>
                        <td class="p-3">{{ $classroom->name }}</td>
                        <td class="p-3">{{ $classroom->capacity }}</td>

                        <td class="p-3 text-center space-x-2">
                            <a href="{{ route('classrooms.edit', $classroom->id) }}"
                               class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">
                                Edit
                            </a>

                            <form action="{{ route('classrooms.destroy', $classroom->id) }}"
                                  method="POST"
                                  class="inline"
                                  onsubmit="return confirm('Delete Classroom {{ $classroom->name }}?\nThis will also delete {{ $classroom->teachers_count }} teacher(s) and {{ $classroom->students_count }} student(s).')">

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

                @if($classrooms->isEmpty())
                    <tr>
                        <td colspan="4" class="p-4 text-center text-gray-500">
                            No classrooms found
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>

    </div>
</x-app-layout>