<template x-if="cart.preview.active">
    <div class="cart-container w-full md:w-[350px] h-full md:max-h-[500px] bg-white fixed top-0 md:top-[90px] right-0 md:right-[20px] z-20 p-4 rounded-md flex flex-col items-center" x-transition x-show="cart.preview.show" @click.away="cart.preview.show = false">

        <div class="w-full relative">
            
            <div class="flex flex-row flex-nowrap justify-between">

                <x-application-logo class="text-purple-800"/>

                <div class="flex flex-row flex-nowrap items-center justify-center p-4 text-[30px] text-purple-800 cursor-pointer w-[20px]" 
                    @click.prevent="cart.preview.show = false">
                    &times;
                </div>
                        
            </div>

            <div class="h-[300px] overflow-y-auto scroll-thin" x-transition>

                <template x-if="cart.products.length > 0">
                    <template x-for="product in cart.products">
                        <div class="w-full p-2 my-1 flex flex-row flex-nowrap relative bg-gray-100 border" x-transition>

                            <a href="#" class="px-2 py-1 bg-orange-300 hover:bg-orange-400 rounded-bl-full flex justify-center items-center cursor-pointer absolute top-0 right-0" title="{{ __('Delete') }}" @click.prevent="remove(product.id)">
                                <x-svg.trash class="text-white w-[10px]"/>
                            </a>
                            
                            <img :src="product.image" class="w-[80px] h-auto border-4 border-gray-300 rounded-md">

                            <div class="flex flex-col p-2">
                                <a x-bind:href="'/p/'+product.name" class="text-[10px] font-bold hover:underline" title="{{ __('See demmm,bun,him,m ....tails') }}" x-text="product.name"></a>
                                <p class="text-[12px] font-thin">{{ __('Price by unit') }}: <small class="font-bold" x-text="'$'+formatPrice(product.price)"></small></p>
                                <div class="flex flex-row justify-around items-center">
                                    <x-quantities-component product="product.id" :cart="true" :title="false"/>
                                    <p class="p-2 bg-gray-200 font-bold text-purple-800 text-[12px] rounded-r-full" x-text="'$'+formatPrice((product.price*product.q))"></p>
                                </div>
                            </div>
                            
                        </div>
                    </template>
                </template>

            </div>

            <div class="m-3 border p-2 rounded-md border-gray-300 py-4 flex flex-row justify-between items-end">
                <p class="text-purple-800 font-bold bg-tranparent p-2 border-b border-purple-800" x-text="'$'+formatPrice(cart.total)"></p>
                <a class="p-2 px-6 bg-purple-800 rounded-full text-white font-bold" href="{{ route('store.checkout') }}">
                    {{ __('GO Checkout') }}
                </a>
            </div>



        </div>

    </div>
</template>