@props([ 'name' ])

<section class="w-full h-full md:h-[500px] overflow-hidden relative" x-data="carouselImages" x-init="count = {{ count($images) }}">

    <div class="container-carousel-{{ $name }} w-full h-full flex border bg-transparent">
        @foreach($images as $i => $image)
            <div class="w-full min-w-[100%] h-full min-h-[100%] flex items-center justify-center cursor-pointer" :class="pos != '{{ ($i+1) }}' ? 'invisible' : ''" x-transition.duration.500ms x-show="pos === {{ ($i+1) }}" @mouseover="auto = false" @mouseout="auto = true">
                <img class="img-carousel" src="{{ asset($image) }}" alt="{{ $image }}" @mouseover="auto = false" @mouseout="auto = true">
            </div>
        @endforeach
    </div>

    <div class="flex flex-row flex-nowrap absolute left-1/2 bottom-1 md:bottom-10 transform -translate-x-1/2">
        @foreach($images as $i => $image)
            <span @click="set({{ $i+1 }})" class="mx-1 w-[1px] h-[8px] md:h-[15px] rounded-full p-1 px-4 cursor-pointer bg-white border-gray-400" :class="pos == '{{ $i+1 }}' ? 'bg-purple-700 border-2 border-purple-700' : ''"></span>
        @endforeach
    </div>

</section>