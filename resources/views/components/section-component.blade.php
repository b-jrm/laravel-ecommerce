<section>

    @if(isset($title))
        <div class="w-full lg:col-span-4 flex flex-row items-end justify-end border-b border-4 border-b-purple-400 p-3 pb-0">
            
            <div class="flex flex-col text-right bg-purple-800 p-1 px-4 rounded-t-md text-white">
                <b class="font-normal text-[1.2rem] ">{{ $title }}</b>
            </div>
            
        </div>
    @endif

    {{ $slot }}


</section>