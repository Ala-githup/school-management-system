@if(session('success'))
    <div class="border rounded-md p-4 mb-4 bg-green-100 text-green-800 border-green-300">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="border rounded-md p-4 mb-4 bg-red-100 text-red-800 border-red-300">
        {{ session('error') }}
    </div>
@endif

@if(session('warning'))
    <div class="border rounded-md p-4 mb-4 bg-yellow-100 text-yellow-800 border-yellow-300">
        {{ session('warning') }}
    </div>
@endif

@if(session('info'))
    <div class="border rounded-md p-4 mb-4 bg-blue-100 text-blue-800 border-blue-300">
        {{ session('info') }}
    </div>
@endif