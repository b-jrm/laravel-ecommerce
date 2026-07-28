<div class="flex w-full p-4 rounded-md border border-gray-200 shadow-sm bg-white">

    @if (isset($title))
        <h2 class="text-xm font-semibold mb-4">{{ $title }}</h2>
    @endif

    {{ $slot }}

    <p class="text-gray-700">
        This is the content of the panel. It can contain text, images, forms, or any other HTML elements.
    </p>

    @if (isset($button))
        <div class="mt-4 flex justify-end">
        <button class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">
            {{ $button }}
        </button>
    </div>
    @endif
    
</div>