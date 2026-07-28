@props([ 'product', 'title' => true, 'cart' => false, 'quantity' => 1, 'name' => '', 'sku' => '', 'image' => '', 'price' => 0, 'autoview' => true ])

<div {{ $attributes->merge(['class' => 'flex flex-col']) }}>
    @if($title)
        <label class="flex flex-col font-bold ml-2 text-gray-500 text-[12px]">{{ __('Quantity') }}:</label>
    @endif
    @if($cart)
        <div class="flex flex-row flex-nowrap gap-0 rounded-md border border-gray-300">

            <button class="add bg-white text-black text-[25px] font-bold px-4" @click.prevent="subtract({{ $product }}, {{ $quantity }}, {{ ($autoview ? 1 : 0 ) }})">-</button>
            
            <input type="text" pattern="[0-9]" class="border border-gray-300 focus:outline-0 focus:ring-0 text-center p-0 font-thin text-[15px] max-w-[60px]" x-bind:value="quantity({{ $product }})" disabled>
            
            <button class="less bg-white text-black text-[25px] font-bold px-4" @click.prevent="add({{ $product }}, {{ $quantity }}, '{{ $name }}', '{{ $sku }}', '{{ $image }}', '{{ $price }}', {{ ($autoview ? 1 : 0 ) }})">+</button>
        
        </div>
    @endif
</div>