
<x-app-layout>
 <div class="py-6">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

     <div class="flex justify-between items-center mb-4">
        <div>
         <x-layout.page-header
        title="Edit Classroom"
         />
        <x-layout.breadcrumb :items="[
    ['label' => 'Dashboard', 'url' => route('dashboard')],
    ['label' => 'classrooms', 'url' => route('classrooms.index')],
    ['label' => 'Edit']
]" />
         </div>
         <a href="{{ route('classrooms.index') }}"
           class="bg-gray-500 text-white px-4 py-2 rounded-md hover:bg-gray-600">
            Back
        </a>
    </div>
    @if ($errors->any())
    <div style="background: #ffe5e5; padding: 10px; margin: 15px 0; border: 1px solid red;">
        <strong>There are some errors in your form:</strong>

        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
    
<div style="margin: 30px 0; padding: 30px; border: 1px solid #7a7a7a; border-radius: 10px;">
    
    <form action="{{ route('classrooms.update', $classroom->id) }}" method="POST">

         @csrf
         @method('PUT')

        @include('classrooms.partials.form')
       <x-form.button>
        Save
       </x-form.button>
    </form>
</div>
</div>

    </div>
</x-app-layout>