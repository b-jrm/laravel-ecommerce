@props([ 'id' => 0, 'quantity' => 1, 'name' => '', 'sku' => '', 'image' => '', 'price' => 0, 'lessadd' => true ])

<div class="rounded-md flex flex-row items-center md:flex-row items-center" x-data="btnAdd">
    
    @if($lessadd)
        <div class="flex flex-col">
            <p class="flex flex-col font-bold ml-2 text-gray-500">{{ __('Quantity') }}:</p>
            <div class="border grid grid-cols-3 gap-0 p-1 bg-purple-500 rounded-md scale-75 min-w-[100px]">
                <button class="add p-0 rounded-md text-white text-[35px] font-bold" @click.prevent="if(quantity > 1) quantity--">-</button>
                <input type="text" pattern="[0-9]" class="w-[50px] bg-white border-0 focus:outline-0 focus:ring-0 text-center rounded-full" :value="quantity" disabled>
                <button class="add p-0 rounded-md text-white text-[35px] font-bold" @click.prevent="if(quantity < 10) quantity++">+</button>
            </div>
        </div>
    @endif

    <button type="button" class="w-1/2 {{ (($lessadd) ? 'mt-6' : '') }} p-2 rounded-md border border-gray-500 text-black text-center bg-purple-800 hover:bg-purple-700 active:bg-purple-600 text-white"
        @click.prevent="add('{{ $id }}', quantity, '{{ $name }}', '{{ $sku }}', '{{ $image }}', '{{ $price }}')">
        {{ __('Add Cart') }}
    </button>

</div>