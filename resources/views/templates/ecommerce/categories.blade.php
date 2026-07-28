<x-layout-ecommerce-template>

    <div class="grid grid-cols-1 md:grid-cols-6 gap-2 md:gap-6 p-6">

        <div class="flex flex-col text-center border rounded-md p-3">

            <div class="flex flex-row flex-nowrap items-center justify-between p-2 border rounded-md cursor-pointer hover:bg-gray-200"
                @click="if(device === 'Mobile') filters.show = !filters.show">
                <b class="">{{ __('Filters') }}</b>
                <x-svg.setting class="w-[12px]"/>
            </div>

            <div class="md:flex flex-col p-4 border-y my-4" x-show="filters.show">
                
                <div class="flex flex-col text-left">
                    <p class="font-bold border-b text-purple-500 border-purple-500">{{ __('Price') }}:</p>
                    <div class="grid grid-cols-1 p-2">
                        <label for="min_price" class="text-[0.8rem]">{{ __('Since') }}:</label>
                        <input type="number" pattern="[0-9.,]" value="" name="min_price" class="ml-3 rounded-md border border-gray-200" placeholder="$0">
                        <label for="max_price" class="text-[0.8rem]">{{ __('Until') }}:</label>
                        <input type="number" pattern="[0-9.,]" value="" name="max_price" class="ml-3 rounded-md border border-gray-200" placeholder="$0">
                    </div>
                </div>

            </div>
        </div>

        <div class="col-span-1 md:col-span-5 flex flex-col p-6">

            <p class="block text-white bg-purple-600 rounded-t-md p-2 font-bold">{{ __('>>> Products') }}</p>

            <hr class="border border-purple-600">

            @if( count($products) )
                <div class="md:p-6 grid grid-cols-1 md:grid-cols-4">
                    @foreach($products as $product)
                        <x-card-component 
                            id="{{ $product->id }}"
                            name="{{ $product->name }}"
                            sku="{{ $product->sku }}"
                            image="{{ $product->image }}"
                            units="{{ $product->units }}"
                            category="{{ $product->category_name }}"
                            price="{{ $product->price }}"
                        />
                    @endforeach
                </div>
            @else
                <div class="flex flex-col items-center justify-center p-6">
                    <h1 class="font-bold text-[25px] text-gray-400">{{ __('No records found') }} </h1>
                </div>
            @endif

        </div>
        

    </div>

</x-layout-ecommerce-template>