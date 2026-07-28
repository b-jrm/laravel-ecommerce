<nav {{ $attributes->merge(['class' => 'flex flex-row items-center h-full']) }} x-data="accountMenu">

    <a href="#" class="p-3 flex flex-col items-center justify-center relative" @click.prevent="cart.preview.show = true">
        <span class="p-1 px-2 bg-gray-700 rounded-full text-white text-[10px] absolute top-0 -right-1" x-text="cart.quantity"></span>
        <x-svg.cart/>
        <!-- <small>{{ __('Cart') }}</small> -->
    </a>

    <a href="#" class="p-3 flex flex-col items-center justify-center cursor-pointer" @click.prevent="user.menu.show = true">
        <x-svg.user/>
        <small>{{ __('Account') }}</small>
    </a>

    <!-- <div class="flex flex-row rounded-lg mx-4">
        <span class="flex items-center border border-gray-500 border-r-0">
            <x-svg.lang class="w-full"/>
        </span>
        <select name="lang" class="h-[40px] border-l-0 outline-0 focus:outline-0 focus:ring-0 focus:ring-gray-500 cursor-pointer">
            <option value="es">{{ __('Spanish') }}</option>
            <option value="en">{{ __('English') }}</option>
        </select>
    </div>
    
    <label for="mode" @click="mode = !mode" class="flex items-center justify-center bg-purple-400 p-1 m-1 rounded-lg w-[50px] cursor-pointer">
        <input type="checkbox" name="mode" class="hidden" :checked="mode"/>
        <template x-if="mode">
            <small class="text-black font-thin">
                <x-svg.swicht-right class="text-black"/>
                {{ __('Dark') }}
            </small>
        </template>

        <template x-if="!mode">
            <small class="text-white font-bold">
                <x-svg.swicht-left class="text-white"/>
                {{ __('Light') }}
            </small>
        </template>
        
    </label> -->
    
</nav>