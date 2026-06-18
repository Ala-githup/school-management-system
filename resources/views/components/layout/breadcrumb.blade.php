@props([
    'items' => []
])

<nav class="text-sm text-gray-600 mb-4">
    <ol class="flex space-x-2">
        @foreach ($items as $item)
            <li>
                @if (!$loop->last)
                    <a href="{{ $item['url'] }}" class="text-blue-600 hover:underline">
                        {{ $item['label'] }}
                    </a>
                    <span>/</span>
                @else
                    <span class="text-gray-800 font-medium">
                        {{ $item['label'] }}
                    </span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>