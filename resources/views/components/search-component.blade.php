<form method="GET" @submit.prevent="seeAll" {{ $attributes->merge(['class' => 'search-container w-full md:w-auto flex flex-col md:flex-row bg-transparent z-20 relative']) }}>
    
    <template x-if="result.length > 0">
        <div class="search-result flex flex-col border-2 bg-white p-4 absolute top-10 w-full">

            <template x-for="item in result">
                <a :href="item.link" class="flex flex-row flex-nowrap hover:bg-gray-100 border-b mb-1">
                    <img class="w-[70px] h-auto border-4 border-white rounded-md" :src="item.image" alt="image_test">
                    <span class="flex flex-col">
                        <p class="font-bold text-purple-800" x-text="item.name"></p>
                        <p class="font-bold text-white bg-purple-400 text-[12px] text-center p-1 mx-2 border rounded-md max-w-[100px]" x-text="item.category_name"></p>
                    </span>
                </a>
            </template>
            
        </div>
    </template>

    <!-- @ if(isset($categories) && count($categories)) -->
        <div class="flex flex-col relative w-auto">
            <a href="#" name="search-dropdown-categories" class="min-w-[200px] h-full flex rounded-l-md items-center justify-between bg-purple-900 text-center cursor-pointer py-2" @click="categories.show = !categories.show" @click.outside="categories.show = false">
                <p class="font-bold text-white p-2" @mouseover="categories.show = true">{{ __('Category') }}</p>
                <!-- <p class="font-bold text-white p-2" x-text="filter.name">text-categories-search</p> -->
                <x-svg.arrow-down-line class="text-white mr-2"/>
            </a>
            <!-- <div class="bg-white border rounded-b-md min-h-[400px] overflow-y-auto scroll-thin" x-show="categories.show">
                <ul class="text-center h-full">
                    <li class="p-2 hover:bg-gray-200 cursor-pointer" @click="ch()">Todas</li>
                    @ foreach($categories as $category)
                        <li class="p-2 hover:bg-gray-200 cursor-pointer border-b" @click="ch('{ { json_encode($category) } }')">{ { $category['name'] } }</li>
                    @ endforeach
                </ul>
            </div> -->
        </div>
    <!-- @ endif -->
    

    <!-- <div class="flex flex-col"> -->
        <input type="text" name="search-text-input" class="w-[100px] md:w-[600px] outline-0 border-purple-900 focus:outline-0 focus:ring-0 focus:border-purple-900" x-model="filter.text" placeholder="Search ..." autocomplete="off" @keyup="searching" required>
    <!-- </div> -->

    <button type="submit" class="w-full md:w-16 bg-purple-900 flex items-center justify-center p-2 cursor-pointer rounded-r-md">
        <p class="font-bold text-white p-2 md:hidden">Search</p>
        <x-svg.search-outline class="text-white w-4 h-4"/>
    </button>

</form>
