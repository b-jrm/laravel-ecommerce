<x-layout-ecommerce-template>

    <div class="p-0 md:px-24">

        <div class="border grid grid-cols-1 md:grid-cols-2 content-stretch h-auto">
            <div class="flex flex-col mt-3 px-6 md:hidden">
                <small class="font-bold text-[20px] text-white bg-purple-600 rounded md:text-[30px] text-center">{{ $product->name }}</small>
                <p class="font-bold text-purple-800">{{ $product->category->name }}</p>
                <hr class="border border-purple-700 my-2">
            </div>
            <div class="gallery flex flex-row items-start justify-center p-4" x-data="gallery">
                
                <div class="p-1 pl-2 flex flex-col h-full max-h-[250px] md:max-h-[500px] border-4 border-gray-300 border-r-0 rounded-l-md overflow-hidden overflow-y-auto scroll-thin scroll-left">
                    @if( count($product->gallery) )
                        @foreach($product->gallery as $gallery)
                            <img src="{{ $gallery }}" alt="{{ $gallery }}" @click.prevent="chImg" class="m-1 w-[50px] md:w-[100px] border-4 cursor-pointer hover:border-gray-300">
                        @endforeach
                    @endif
                </div>

                <div class="view-image w-full flex justify-end items-center cursor-crosshair overflow-hidden border-4 border-gray-300 rounded-r-md" 
                    x-transition
                    @mousemove="zoomActive" 
                    @mouseleave="zoomInactive" 
                    @touchstart="zoomActive" 
                    @touchmove="zoomActive" 
                    @touchend="zoomInactive"
                >
                    <img src="{{ $product->gallery[0]?? 'default.webp' }}" class="active w-full h-full"/>
                </div>

            </div>
            <div class="p-6 flex flex-col">
                
                <small class="font-bold text-[20px] text-white bg-purple-600 rounded md:text-[20px] p-2">{{ $product->name }}</small>
                <p class="font-thin text-purple-400 my-2">{{ $product->category->name }}</p>
                <hr class="border border-purple-700 my-2">

                <p class="font-bold ml-2 text-gray-500 border rounded-md border-t-0 border-l-0 flex justify-between">
                    {{ __('Price ') }}(X{{ $product->units }}):
                    <small class="font-bold ml-2 text-purple-800 text-[20px] p-2">
                        ${{ number_format($product->price, 2, '.', ',') }}
                    </small>
                </p>

                <x-btn-addcart-component 
                    id="{{ $product->id }}" 
                    name="{{ $product->name }}" 
                    sku="{{ $product->sku }}" 
                    image="{{ $product->image }}" 
                    price="{{ $product->price }}"
                />

                <div class="flex flex-col my-4">

                    <div class="tabs-container flex flex-col" x-data="tab" x-transition.duration.500ms>
                        <ul class="tabs-eyelash w-full grid grid-cols-2 md:grid-cols-4 gap-0 border-b">
                            <li class="border rounded-t-md text-center p-2 cursor-pointer" :class="show === 0 ? 'bg-gray-200 text-purple-700 font-bold' : ''" @click="show = 0">{{ __('Description') }}</li>
                            <!-- <li class="border rounded-t-md text-center p-2 cursor-pointer" :class="show === 1 ? 'bg-gray-200 text-purple-700 font-bold' : ''" @click="show = 1">{{ __('Specifications') }}</li> -->
                        </ul>
                        <div class="tabs-content">

                            <div x-show="show === 0" class="flex flex-col border border-gray-300 rounded-md min-h-[200px] max-h-[400px] overflow-y-auto scroll-thin w-full font-thin text-justify text-[15px] p-6">
                                {!! $product->description !!}
                            </div>

                            <div x-show="show === 1" class="flex border border-gray-300 rounded-md min-h-[200px] max-h-[400px] overflow-y-auto scroll-thin">
                                <table class="w-full min-w-1/2 border-separate border-spacing-2 rounded-md">
                                    <!-- <thead>
                                        <tr>
                                            <th colspan="2" class="text-right uppercase bg-purple-500 p-4 text-white">
                                                {{ __('Details') }}
                                            </th>
                                        </tr>
                                    </thead> -->
                                    <tbody>
                                        
                                        @if( isset($product->weight) )
                                            <tr>
                                                <th class="w-[200px] text-right border p-2 bg-gray-200">{{ __('Weight') }}</th>
                                                <td class="text-left text-purple-800 border-b-4">{{ $product->weight }} {{ $product->measure->symbol }}</td>
                                            </tr>
                                        @endif

                                        @if( isset($product->width) )
                                            <tr>
                                                <th class="text-right border p-2 bg-gray-200">{{ __('Width') }}</th>
                                                <td class="text-left text-purple-800 border-b-4">{{ $product->width }} {{ __('cm') }}</td>
                                            </tr>
                                        @endif

                                        @if( isset($product->height) )
                                            <tr>
                                                <th class="text-right border p-2 bg-gray-200">{{ __('Height') }}</th>
                                                <td class="text-left text-purple-800 border-b-4">{{ $product->height }} {{ __('cm') }}</td>
                                            </tr>
                                        @endif

                                        @if( isset($product->long) )
                                            <tr>
                                                <th class="text-right border p-2 bg-gray-200">{{ __('Long') }}</th>
                                                <td class="text-left text-purple-800 border-b-4">{{ $product->long }} {{ __('cm') }}</td>
                                            </tr>
                                        @endif

                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>


                    
                </div>
            </div>
        </div>

        <!-- <div class="border grid grid-cols-1 md:grid-cols-2 overflow-hidden">
            <div class="specs p-4">
                
                Comments

            </div>

            <div class="flex flex-col p-12">
                
                Clients

            </div>
            
        </div> -->

    </div>
    

</x-layout-ecommerce-template>