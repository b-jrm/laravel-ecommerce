
@props(['key', 'type' => 'product', 'id', 'name', 'sku', 'image', 'units', 'category', 'price', 'percent_discount' => 0])

<a href="/p/{{ urlencode( htmlspecialchars((strlen($id) ? $id : $name), ENT_QUOTES) ) }}" class="card-slide relative flex flex-col justify-between border border-gray-400 rounded-md min-w-[250px] p-4 m-2 md:my-0 hover:bg-purple-100" x-transition.duration.500ms>
    
    @if(isset($id))
        
        @if( $percent_discount > 0 )
            <span class="bg-purple-800 p-1 rounded-bl-full text-white w-[60px] h-[40px] absolute top-0 right-0 text-center">
                -25%
            </span>
        @endif
        
        <div class="w-full h-1/2 overflow-hidden border-4 border-purple rounded-md">
            <img src="{{ $image }}" class="w-full h-full"/>
        </div>
        <small class="font-bold text-[15px]">
            {{ ( (strlen( str_replace("&#039;", "'", $name) ) > 40) ? substr(str_replace("&#039;", "'", $name), 0, 37).'...' : str_replace("&#039;", "'", $name) ) }}
            &nbsp;(X{{ $units }})
        </small>
        
        @if( !empty($category) )
            <div class="flex flex-row flex-nowrap items-end justify-between py-2">
                <small class="bg-white border border-gray-500 rounded-md p-1">{{ $category }}</small>
                <p class="text-blue-500 hover:underline">{{ __('See this') }} &rarr;</p>
            </div>
        @else
            <div class="flex flex-row flex-nowrap items-center justify-end py-2">
                <p class="text-purple-800 font-bold cursor-pointer hover:underline">{{ __('See details') }} &rarr;</p>
            </div>
        @endif

        <hr class="border"/>

        <div class="grid grid-cols-1 md:grid-cols-2">
            <div class="grid grid-cols-1">
                @if( $percent_discount > 0 )
                    <small class="text-gray-500 text-[10px]">{{ __('Before') }}</small>
                    <!-- <s class="ml-2 text-gray-500 text-[12px]">${ { number_format($price, 2, '.', ',') } }</s> -->
                    <s class="ml-2 text-gray-500 text-[12px]">{{ ($price + ( $price * ( 100 - $percent_discount ) / 100 )) }}</s>
                @endif                
            </div>
            <div class="grid grid-cols-1">
                <small class="text-gray-900 text-[10px]">{{ __('Now') }}</small>
                <!-- <small class="ml-2 text-gray-900 text-[12px]">${ { number_format($price-($price*25/100), 2, '.', ',') } }</small> -->
                <small class="ml-2 text-gray-900 text-[12px]">${{ number_format(((float)$price), 2) }}</small>
            </div>
        </div>

        <button type="button" class="p-2 rounded-md border border-gray-500 text-black text-center hover:bg-opacity-30 hover:bg-black"
            @click.prevent="add('{{ $id }}', 1, '{{ $name }}', '{{ $sku }}', '{{ $image }}', '{{ $price }}')">
            {{ __('Add Cart') }}
        </button>

        <!-- <a class="text-right text-blue-500 hover:underline" href="/p/{{ $name }}">{{ __('See this') }} &rarr;</a> -->
        
    @endif

</a>
