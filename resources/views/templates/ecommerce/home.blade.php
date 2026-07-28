<x-layout-ecommerce-template>

    <x-section-component>
        <x-carousel-component name="home"/>
    </x-section-component>

    <x-section-component title="Sugeridos">
        <x-slider-component name="slide-products" x-bind:static="(device === 'Mobile') ? true : false"/>
    </x-section-component>

    <!-- <x-section-component title="Servicios">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-2 md:gap-4">
            <div class="w-full border-4 border-gray-500 rounded-lg p-4">
                Div section
            </div>
            < x - slider-component name="slide-services" :static="true"/>
        </div>
    </x-section-component> -->
    
</x-layout-ecommerce-template>