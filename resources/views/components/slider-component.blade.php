@props(['name' => '', 'static' => false])

<div class="w-full relative overflow-hidden px-10 py-6" x-data="slider" x-init="count = {{ count($products) }}; auto = false; slideId = '{{ $name }}'; static = (device === 'Mobile' ? true : {{ ($static ? 'true' : 'false') }});" x-bind:class="static ? 'px-0' : ''">
  <!-- overflow-x-scroll scroll-hidden -->
  <div id="{{ $name }}" class="flex flex-col md:flex-row" x-bind:class="static ? 'justify-start' : 'flex-nowrap justify-center'" @mouseover="auto = false" @mouseout="if(!static) auto = true">

    @foreach($products as $product)
      <x-card-component 
        id="{{ $product->id }}"
        name="{{ $product->name }}"
        sku="{{ $product->sku }}"
        image="{{ $product->image }}"
        units="{{ $product->units }}"
        category_id="{{ ( ( !empty($product->category->id) ) ? $product->category->id : null ) }}"
        category_name="{{ ( (!empty($product->category->name)) ? $product->category->name : null ) }}"
        price="{{ $product->price }}"
        percent_discount="{{ $product->discount?? 0 }}"
      />
    @endforeach
    
  </div>

  <span x-show="!static" class="flex w-[70px] h-full items-center p-4 absolute left-0 top-1/2 transform -translate-y-1/2 cursor-pointer rounded-r-lg bg-opacity-20 bg-gradient-to-r from-gray-200 hover:from-purple-300 from-10% transition-all duration-500" @click="moveSlide(false)" @mouseover="auto = false" @mouseout="if(!static) auto = true">
    <x-svg.arrow-left-line class="text-black"/>
  </span>

  <span x-show="!static" class="flex w-[70px] h-full items-center p-4 absolute right-0 top-1/2 transform -translate-y-1/2 cursor-pointer rounded-l-lg bg-opacity-20 bg-gradient-to-l from-gray-200 hover:from-purple-300 from-10% transition-all duration-500" @click="moveSlide(true)" @mouseover="auto = false" @mouseout="if(!static) auto = true">
    <x-svg.arrow-right-line class="text-black"/>
  </span>

</div>