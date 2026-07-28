
<div class="flex flex-col justify-center border border-gray-400 rounded-md w-[250px] overflow-hidden p-4 relative hover:bg-purple-100">
    
    @if(isset($product))
        <span class="bg-purple-800 p-1 rounded-bl-full text-white w-[60px] h-[40px] absolute top-0 right-0 text-center">
        -25%
        </span>
        
        <a href="/p/{{ $product->name }}">
            <img src="{{ asset('storage/products/shop/'.($product->image?? 'default.webp')) }}" class="border-2 border-purple rounded-md"/>
            <small class="font-bold text-[15px]">{{ $product->name }}&nbsp;<small>(X{{ $product->units }})</small>
        </a>

        <div class="flex flex-row flex-nowrap items-center justify-between py-2">
            <small class="bg-white border border-gray-500 rounded-md p-1">{{ $product->category->name }}</small>
            <a href="/p/{{ $product->name }}" class="text-blue-500">{{ __('See this') }} &rarr;</a>
        </div>

        <hr class="border my-2"/>
        
        <div class="grid grid-cols-2">
            <div class="grid grid-cols-1">
                <small class="text-gray-500 text-[10px]">{{ __('Before') }}</small>
                <s class="ml-2 text-gray-500 text-[12px]">${{ number_format($product->price, 2, '.', ',') }}</s>
            </div>
            <div class="grid grid-cols-1">
                <small class="text-gray-900 text-[10px]">{{ __('Now') }}</small>
                <small class="ml-2 text-gray-900 text-[12px]">${{ number_format($product->price-($product->price*25/100), 2, '.', ',') }}</small>
            </div>
        </div>

        <div class="flex flex-row justify-end mb-4 pt-4">
            <!-- <a class="w-1/2 p-2 rounded-l-md border border-gray-500 text-black text-center hover:bg-opacity-30 hover:bg-black" href="/p/{{ $product->name }}">{{ __('Details') }}</a> -->
            <button class="w-1/2 p-2 rounded-md border border-gray-500 text-black text-center hover:bg-opacity-30 hover:bg-black" href="#">{{ __('Buy') }}</button>
        </div>
    @else
        <small>{{ __('Not found Item Card') }} - {{ $title }}</small>
    @endif

</div>
