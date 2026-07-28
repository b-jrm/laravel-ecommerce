<template x-if="cart.products.length > 0">
                    
    <div class="w-full h-auto p-4 flex flex-col justify-between">
        <template x-for="product in cart.products">
            <a x-bind:href="'/p/'+product.name" x-bind:title="product.name" class="flex flex-row flex-nowrap text-right items-center p-2 hover:bg-gray-50">
                <div class="font-medium text-sm w-full p-4">
                    <p class="flex text-[12px]" x-text="product.name"></p>
                    <small class="bg-purple-300 text-white p-1 rounded-full m-1" x-text="'(X'+product.q+') $'+formatPrice((product.price*product.q))"></small>
                </div>
                <img :src="product.image" class="w-[100px] h-[50%]">
            </a>
        </template>

        <hr class="text-purple-800 border-purple-800">

        <div class="flex flex-col p-6">
            <div class="flex flex-row flex-nowrap justify-around border-b border-purple-400 p-2">
                <p class="font-bold">Total:</p>
                <p class="font-bold" x-text="'$'+formatPrice(cart.total)"></p>
            </div>
        </div>
        

    </div>

</template>