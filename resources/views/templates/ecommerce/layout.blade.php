<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>E-Commerce Template One</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        @if(isset($styles))
            {{ $styles }}
        @endif

    </head>
    <body class="font-sans text-gray-900 relative scroll-thin antialiased" x-data="store">

        <x-preview-cart-component/>

        @if (Route::has('login'))
            <x-account-menu-component/>
        @endif
        
        <div class="min-h-screen flex flex-col pt-6 sm:pt-0 bg-gray-100">

            <header class="w-full border flex flex-row flex-nowrap justify-between bg-white p-2 fixed top-0 z-10 h-[100px]" x-data="search">
                <a href="/" class="ml-2 flex">
                    <x-application-logo class="w-10 md:w-20 h-auto fill-current text-purple-700" />
                </a>

                <div class="flex flex-row">
                    <x-search-component class="mt-6 h-[42px] hidden md:flex"/>
                    <x-menu-component class="h-[42px]"/>
                </div>

                <div x-show="device === 'Desktop' && categories.show" x-transition class="absolute left-0 top-[100px] w-screen z-50 border-4-t border-purple-400 bg-white rounded-b-md h-auto overflow-y-auto scroll-thin flex flex-row bg-gray-100" @mouseleave="categories.show = false; categories.current.level = null; categories.current.item = null; categories.current.subitem = null;">

                    <!-- <div class="flex flex-col bg-blue-400 text-[12px] p-2 absolute right-0 top-0">
                        <span x-text="'level: '+categories.current.level" class="p-2 bg-green-400"></span>
                        <span x-text="'item: '+categories.current.item" class="p-2 bg-green-400"></span>
                        <span x-text="'subitem: '+categories.current.subitem" class="p-2 bg-green-400"></span>
                    </div> -->

                    <ul class="w-[200px] h-full border-l border-purple-300 text-center text-[14px] relative" @mouseenter="categories.current.level = 1">
                        @foreach($categories as $key => $category)
                            <li class="block w-full">
                                <a class="block p-1 hover:underline" 
                                    href="/c/{{ htmlspecialchars(str_replace(array('-', '_', '~'), array(' ', '-', '/'), rawurldecode($category->name)), ENT_QUOTES) }}" 
                                    @mouseover="categories.current.item = '{{ $category->id }}'" 
                                >{{ $category->name }}</a>

                                @if( isset($category->list) && is_array($category->list) )
                                    <ul class="w-[200px] h-full border-l border-purple-300 md:absolute left-[100%] bottom-[100%] md:top-0"
                                        x-show="categories.current.item === '{{ $category->id }}'" @mouseenter="categories.current.level = 2" x-transition>
                                        @foreach($category->list as $subcategory)
                                            <li class="block w-full">
                                                <a class="block p-1 hover:underline" 
                                                    href="/c/{{ htmlspecialchars(str_replace(array('-', '_', '~'), array(' ', '-', '/'), rawurldecode($category->name.'---'.$subcategory->name)), ENT_QUOTES) }}"
                                                    @mouseover="categories.current.subitem = '{{ $subcategory->id }}'"
                                                >{{ $subcategory->name }}</a>

                                                @if( count($subcategory->list) )
                                                    <ul class="w-[200px] h-full border-l border-purple-300 md:absolute left-[100%] top-0"
                                                        x-show="categories.current.subitem === '{{ $subcategory->id }}'" @mouseenter="categories.current.level = 3" x-transition>
                                                        @foreach($subcategory->list as $item)
                                                            <li class="block w-full">
                                                                <a class="block p-1 hover:underline"
                                                                    href="/c/{{ htmlspecialchars(str_replace(array('-', '_', '~'), array(' ', '-', '/'), rawurldecode($category->name.'---'.$subcategory->name.'---'.$item->name)), ENT_QUOTES) }}"
                                                                >{{ $item->name }}</a>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                @endif
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif

                            </li>
                        @endforeach
                    </ul>

                    
                </div>

            </header>
            
            <section class="bg-purple-800 min-h-[30px] mt-[100px]" x-data="search" x-show="device === 'Mobile'">
                
                <form method="GET" @submit.prevent="seeAll" class="search-container w-full p-2 flex flex-row bg-transparent z-0 relative">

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
                            
                    <input type="text" name="search-text-input" class="w-full outline-0 border-purple-900 focus:outline-0 focus:ring-0 focus:border-purple-900" x-model="filter.text" placeholder="Search ..." autocomplete="off" @keyup="searching" required>

                    <button type="submit" class="w-16 bg-purple-900 flex items-center justify-center p-2 cursor-pointer rounded-r-md">
                        <x-svg.search-outline class="text-white w-4 h-4"/>
                    </button>

                </form>

                <!-- Categories By Mobile -->
                <div class="flex flex-col p-2 relative">

                    <a href="#" class="min-w-[200px] h-full flex rounded-l-md items-center justify-between text-center cursor-pointer py-2 my-2" 
                        @click="categories.show = !categories.show">
                        <p class="font-bold text-white p-2">{{ __('Categories') }}</p>
                        <x-svg.arrow-down-line class="text-white mr-2"/>
                    </a>

                    <div x-show="categories.show" x-transition class="absolute left-0 top-[100%] w-screen z-50 border-4-t border-purple-400 bg-white rounded-b-md h-auto overflow-y-auto scroll-thin flex flex-col bg-gray-100" @click.away="categories.show = false; categories.current.level = null; categories.current.item = null; categories.current.subitem = null;">

                        <ul class="w-full h-full border-l border-purple-300 text-center text-[14px] relative" @click="categories.current.level = 1">
                            @foreach($categories as $key => $category)
                                <li class="flex flex-col justify-between w-full p-2" id="{{ $category->id }}" @click="document.querySelector('#{{ $category->id }}').scrollIntoView({ behavior: 'smooth' })">

                                    @if( isset($subcategory->list) )
                                        <div class="flex flex-row justify-between">
                                            <a class="block p-1 hover:underline" 
                                            href="/c/{{ htmlspecialchars(str_replace(array('-', '_', '~'), array(' ', '-', '/'), rawurldecode($category->name)), ENT_QUOTES) }}"
                                        >{{ $category->name }}</a>
                                            <a class="block p-1" href="#" @click="categories.current.item = '{{ $category->id }}'; document.querySelector('#{{ $category->id }}').scrollIntoView({ behavior: 'smooth' })">
                                                <x-svg.arrow-down-line class="text-black mr-2"/>
                                            </a>
                                        </div>
                                    @else
                                        <a class="block p-1 hover:underline" 
                                                href="/c/{{ htmlspecialchars(str_replace(array('-', '_', '~'), array(' ', '-', '/'), rawurldecode($category->name.'---'.$subcategory->name)), ENT_QUOTES) }}"
                                            >{{ $subcategory->name }}</a>
                                    @endif

                                    @if( isset($category->list) && is_array($category->list) )

                                        <ul class="w-full h-full border-l border-purple-300"
                                            x-show="categories.current.item === '{{ $category->id }}'" @click="categories.current.level = 2" x-transition>
                                            @foreach($category->list as $subcategory)
                                                <li class="flex flex-col justify-between w-full p-2">

                                                    @if( isset($subcategory->list) && is_array($subcategory->list) )
                                                        <div class="flex flex-row justify-between">
                                                            <a class="block p-1 hover:underline" 
                                                                href="/c/{{ htmlspecialchars(str_replace(array('-', '_', '~'), array(' ', '-', '/'), rawurldecode($category->name.'---'.$subcategory->name)), ENT_QUOTES) }}"
                                                            >{{ $subcategory->name }}</a>
                                                            <a class="block p-1" href="#" @click="categories.current.subitem = '{{ $subcategory->id }}'; document.querySelector('#{{ $category->id }}').scrollIntoView({ behavior: 'smooth' })">
                                                                <x-svg.arrow-down-line class="text-black mr-2"/>
                                                            </a>
                                                        </div>
                                                    @else
                                                        <a class="block p-1 hover:underline" 
                                                                href="/c/{{ htmlspecialchars(str_replace(array('-', '_', '~'), array(' ', '-', '/'), rawurldecode($category->name.'---'.$subcategory->name)), ENT_QUOTES) }}"
                                                            >{{ $subcategory->name }}</a>
                                                    @endif                                                    

                                                    @if( isset($subcategory->list) && is_array($subcategory->list) )

                                                        <ul class="w-full h-full border-l border-purple-300"
                                                            x-show="categories.current.subitem === '{{ $subcategory->id }}'" @click="categories.current.level = 3" x-transition>
                                                            @foreach($subcategory->list as $item)
                                                                <li class="flex w-full p-2">
                                                                    <a class="block p-1 hover:underline"
                                                                        href="/c/{{ htmlspecialchars(str_replace(array('-', '_', '~'), array(' ', '-', '/'), rawurldecode($category->name.'---'.$subcategory->name.'---'.$item->name)), ENT_QUOTES) }}"
                                                                    >{{ $item->name }}</a>
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    @endif

                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif

                                </li>
                            @endforeach
                        </ul>

                        
                    </div>
                </div>

            </section>

            <main class="relative border" :class="device !== 'Mobile' ? 'mt-[100px]' : ''">
                {{ $slot }}
            </main>

            <x-section-component>
                <div class="min-h-[400px] grid grid-cols-4 bg-gray-700 text-white text-center p-4">

                    <div class="border-r-2 border-white">Ecommerce</div>
                    <div class="border-r-2 border-white">E-Safety</div>
                    <div class="border-r-2 border-white">Dropper</div>
                    <div class="border-r-2 border-white">Colombia</div>

                </div>
            </x-section-component>
        </div>

        <script src="https://unpkg.com/flickity@2/dist/flickity.pkgd.min.js"></script>

        @if(isset($scripts))
            {{ $scripts }}
        @endif
        
        <!-- SCRIPT SEARCH -->
        <script>
            const search = () => {
                    
                return {
                    filter: {
                        id: 0,
                        name: 'Todas',
                        text: '',
                    },
                    categories: {
                        show: false,
                        current: {
                            level: 0,
                            item: 0,
                            subitem: 0,
                        }
                    },
                    result: [
                        // Example
                        // { id: '1', name: 'Name product 1', image: 'https://purina.co.cr/sites/default/files/2023-03/purina-beneful-saludradiante.png.webp', category: 'Name Category 1', link: '/p/Name product 1' },
                        // { id: '2', name: 'Name product 2', image: 'https://purina.co.cr/sites/default/files/2023-03/purina-beneful-saludradiante.png.webp', category: 'Name Category 2', link: '/p/Name product 2' },
                    ],
                    ch: function(cat = null) {
                        cat = JSON.parse(cat);
                        // console.log("click ch", cat);
                        if( cat != null && typeof(cat) === 'object' ){
                            this.filter.id = cat.id;
                            this.filter.name = cat.name;
                        }else{
                            this.filter.id = 0;
                            this.filter.name = 'Todas';
                        }
                    },
                    searching: function() {

                        // console.log("length", this.filter.text.length);
                        this.result = [];
                        if(this.filter.text.length > 3){


                            fetch(
                                '/api/search/'+this.filter.id+'/'+this.filter.text, 
                                { 
                                    method: 'GET', 
                                    headers: {
                                        'Accept': 'application/json',
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    },
                                    // body: JSON.stringify( DataPostRequest )
                                }
                            )
                            .then( res => res.json())
                            .then( response => {
                                // console.log("data", response);
                                // console.log("count", response.count);
                                if(response.count > 0){
                                    response.data.map((item) => {
                                        // console.log("item",item);
                                        this.result.push(item);
                                    });
                                }
                            });

                        }

                    },
                    seeAll: function () {

                        if(this.filter.text.length > 3)
                            location.href = '/c/'+this.filter.id+'/'+this.filter.text;
                    },
                }

            }
        </script>

        <!-- SCRIPT ACCOUNT MENU -->
        <script>
            const accountMenu = () => {
                    
                return {
                    mode: false,
                    toggleMode: function () {
                        this.mode = !this.mode;
                    },
                }

            }
        </script>

        <!-- SCRIPT SLIDE IMAGES -->
        <script>
            const carouselImages = () => {
                    
                return {
                    count: 0,
                    pos: 1,
                    direction: true,
                    move: null,
                    auto: true,
                    init: function () {
                        // console.log("count", this.count);
                        this.move = setInterval(() => { if(this.auto) this.slide() }, 5000);
                    },
                    slide: function() {

                        
                        // console.log("pos-init",this.pos);
                        // console.log("direction-init",this.direction);

                        if(this.direction && this.pos < this.count) this.pos++;
                        else if(this.pos > 1 && !this.direction) this.pos--;

                        this.direction = ((this.direction && this.pos < this.count) || this.pos == 1);           
                    
                        
                        // console.log("pos-end",this.pos);
                        // console.log("direction-end",this.direction);
                    },
                    set: function (pos = 0) {
                        if(pos) this.pos = pos;
                        else this.pos = 1;
                    },
                }

            }
        </script>

        <!-- SCRIPT SLIDE IMAGES -->
        <script>
            const slider = () => {
                    
                return {
                    count: 0,
                    width: 250,
                    static: false,
                    direction: true,
                    move: null,
                    auto: true,
                    slideId: '',
                    init: function () {
                        // console.log("count", this.count);
                        this.move = setInterval(() => { if(!this.static && this.auto) this.moveSlide() }, 5000);
                    },
                    moveSlide: function(direction = true){
                        // console.log("slide-"+slideId,"direction: "+direction);
                        let slideContent = document.getElementById(this.slideId);
                        let card = slideContent.firstElementChild;
                        if(!direction){ // Slide Move Left
                            card = slideContent.lastElementChild;
                            let tCard = slideContent.getElementsByClassName('card-slide')[1]; // Second Element Child
                            // slideContent.style.transform="translateX("+this.width+"px)";
                            // setTimeout(() => {
                            //     slideContent.style.transform="translateX(0px)";
                                slideContent.insertBefore(card, tCard);
                            // }, 100);
                        }else{ // Slide Move Right
                            // slideContent.style.transform="translateX(-"+this.width+"px)";
                            // setTimeout(() => {
                            //     slideContent.style.transform="translateX(0px)";
                                slideContent.appendChild(card);
                            // }, 100);
                        }
                        
                        
                    },
                }

            }
        </script>
        
        <!-- SCRIPT STORE -->
        <script>

            const Device = {
                Android: function() {
                    return navigator.userAgent.match(/Android/i);
                },
                BlackBerry: function() {
                    return navigator.userAgent.match(/BlackBerry/i);
                },
                iOS: function() {
                    return navigator.userAgent.match(/iPhone|iPad|iPod/i);
                },
                Opera: function() {
                    return navigator.userAgent.match(/Opera Mini/i);
                },
                Windows: function() {
                    return navigator.userAgent.match(/IEMobile|Windows Phone/i);
                },
                WebOS: function() {
                    return navigator.userAgent.match(/webOS/i);
                },
                any: function() {
                    return (Device.Android() || Device.BlackBerry() || Device.iOS() || Device.Opera() || Device.Windows() || Device.WebOS());
                }
            };

            const store = () => {
                    
                return {
                    device: ( (new Device.any().input) ? 'Mobile' : 'Desktop' ),
                    auth: null, 
                    notification: '', 
                    user: {
                        menu: {
                            show: false,
                        },
                    },
                    filters: {
                        show: false,
                    },
                    cart: {
                        key: null,
                        quantity: 0,
                        total: 0,
                        products: [
                            // { id: null, q: 0, name: null, image: null }
                        ],
                        preview: {
                            autoview: false, // Se puede expandir solo (Se muestra el pre-carrito solo dependiendo del proceso, Ej. Se expande cuando se agrega un producto al carrito pero no cuando se elimina un producto)
                            active: true, // Poder Expandir el pre-carrito cuando se da clic sobre el icono de carrito de compras
                            show: false,
                        },
                        current: null,
                    },
                    init: function (){
                        this.cart.key = localStorage.getItem('cart');
                        this.cart.key = ( this.checktype('string',this.cart.key) ? this.cart.key : null );
                        
                        // console.log("store.cart.key", this.cart.key);
                        // console.log("Device",this.device);

                        // navigator.geolocation.getCurrentPosition(position => {
                        //     console.log(position);
                        // }, e => {
                        //     console.log(e);
                        // });

                        // navigator.geolocation.watchPosition(position => {
                        //     console.log(position);
                        // });

                        this.filters.show = (this.device === 'Desktop');

                        this.sync();
                        
                    },
                    checktype(type, data){
                        return ( (typeof data) == type && data !== 'undefined' );
                    },
                    formatPrice(numero){
                        // Otro ejemplo con decimales 
                        // Number(numero).toFixed(2);
                        return new Intl.NumberFormat('es-CL').format(numero);
                    },
                    quantity: function(id) {
                        // debugger;
                        // console.log("currentQuantity.id",id);
                        var index = this.cart.products.findIndex(prod => prod.id == id);
                        // console.log("currentQuantity.index",index);
                        var q = this.cart.products.at(index).q;
                        // console.log("currentQuantity.q",q);
                        return q;
                    },
                    subtract: function(id, q = 1, autoview = true) {
                        // debugger;
                        console.log("store.subtract","id: "+id+", q: "+q);

                        this.cart.preview.autoview = autoview;
                        
                        if( q > 0 && this.quantity(id) > 0){

                            if( this.cart.key.length === 0 ) this.new();

                            this.cart.current = this.cart.products.find(product => product.id === id);

                            this.exec(id, false, q); // id: producto, false: quitar, q: cantidad

                        }

                    },
                    add: function(id, q = 1, name = null, sku = null, image = null, price = null, autoview = true){
                        
                        console.log("store.add","id: "+id+", q: "+q+", name: "+name+", sku: "+sku+", image: "+image+", price: "+price+", autoview: "+autoview);
                        this.cart.current = { id, name, sku, image, price };

                        this.cart.preview.autoview = autoview;

                        if( q > 0 ){

                            if( !this.cart.key ){
                                this.new();
                                setTimeout(() => {
                                    // console.log("executed exec [setTimeout]");
                                    this.exec(id, true, q);
                                }, 1000);
                            }else
                                this.exec(id, true, q); // id: producto, true: agregar, q: cantidad

                        }

                    },
                    remove: function(id){

                        console.log("remove.id",id);
                        this.cart.current = this.cart.products.find(product => product.id === id);
                        this.exec(id, false, 0);

                    },
                    exec: function (id, mode, q){
                        // id: product_id, mode: true/false => [true => add, false => subtract], q: quantity

                        console.log("store.exec","id: "+id+", mode: "+mode+", q: "+q);

                        fetch(
                            "{{ route('store.cart.subadd') }}", 
                            { 
                                method: "POST", 
                                headers: {
                                    'Accept': 'application/json',
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: JSON.stringify({
                                    key: this.cart.key, 
                                    product: { 
                                        id, 
                                        mode, 
                                        quantity: q, 
                                        name: this.cart.current.name, 
                                        sku: this.cart.current.sku,
                                        image: this.cart.current.image,
                                        price: this.cart.current.price,
                                    }
                                })
                            }
                        )
                        .then( res => res.json())
                        .then( add => {
                            console.log("store.exec",add);
                            this.cart.current = null;                
                            if(add){

                                // if(!this.cart.products.length){
                                //     // No hay productos aun
                                //     this.cart.products.push({ id: id, q: q, price: price, name: name, image: image }); // Se agrega
                                // }else{
                                //     // Ya hay productos
                                //     var found = this.cart.products.findIndex((item) => item.id == id);
                                //     // console.log("findIndex",found);

                                //     if(found > -1)
                                //         this.cart.products[found].q += q; // Se suma la cantidad
                                //     else
                                //         this.cart.products.push({ id: id, q: q, price: price, name: name, image: image }); // Se agrega el producto

                                // }

                                this.sync();

                            }
                            // else{
                            //     // Not exists cart Or Key Invalid
                            //     this.cart.key = null; // Make Key Null
                            //     this.new(); // Create Cart
                            // }
                            
                        });
                    },
                    new: async function(){
                        
                        const assigned = await fetch(
                            "{{ route('store.cart.assign') }}", 
                            { 
                                method: "POST", 
                                headers: {
                                    'Accept': 'application/json',
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: JSON.stringify({key: this.cart.key})
                            }
                        )
                        // .then( res => res.json())
                        // .then( res => {
                        //     console.log("cart.assign",res.data);
                        //     if(res.data.key != null){
                        //         localStorage.setItem('cart',res.data.key);
                        //         this.cart.key = localStorage.getItem(res.data.key);
                        //     }
                        // });

                        const cart = await assigned.json();
                        // console.log("cart.assign",cart);
                        if (cart.data.key != null) {
                            localStorage.setItem('cart',cart.data.key);
                            this.cart.key = localStorage.getItem('cart');
                            // console.log("cart_assigned",this.cart.key);
                        }

                        

                    },
                    sync: function(showPreCart = false){
                        // sync
                        // console.log("store.sync");
                        if(this.cart.key){
                            fetch(
                                "{{ route('store.cart.sync') }}", 
                                { 
                                    method: "POST", 
                                    headers: {
                                        'Accept': 'application/json',
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                    },
                                    body: JSON.stringify({key: this.cart.key})
                                }
                            )
                            .then( res => res.json())
                            .then( data => {
                                console.log("data.sync",data);

                                if(this.cart.preview.autoview) this.cart.preview.show = true;

                                if(data.length){
                                    this.cart.products = [];
                                    this.cart.quantity = 0;
                                    this.cart.total = 0;
                                    data.map((item) => {
                                        this.cart.products.push({ id: item.id, q: item.quantity, price: item.price, sku: item.sku, name: item.name, image: item.image });
                                        this.cart.quantity += item.quantity;
                                        // console.log("price.sync("+item.name+")",item.price);
                                        this.cart.total += (item.price*item.quantity);
                                    });
                                }

                                if(this.cart.preview.autoview){
                                    setTimeout(() => {
                                        this.cart.preview.autoview = false;
                                        this.cart.preview.show = false;
                                    }, 3000);
                                }

                            });
                        }
                    },
                    alert: function(text, type = 'red'){
                        this.notification = text;
                        setTimeout(() => {
                            this.notification = '';
                        }, 5000);
                    }
                }

            }

            const btnAdd = () => {
                return {
                    quantity: 1,
                }
            }

            const tab = () => {
                return {
                    show: 0,
                    tabs: [],
                }
            }

            // FUNCTION CHECK MAIL
            const isMail = (email) => {
                let isValidMail = false;

                email = String(email);

                if(email.length){

                    let chars = /^[-\w.%+]{1,64}@(?:[A-Z0-9-]{1,63}\.){1,125}[A-Z]{2,63}$/i;
                    isValidMail = (chars.test(email));

                }
                // console.log("isValidMail("+email+")",isValidMail);
                return isValidMail;
            }

            const areEquals = (one, two) => {
                let equals = false;

                one = String(one);
                two = String(two);

                if(one.length && two.length && one.length === two.length){

                    let count = 0;
                    for(let c = 0; c < one.length; c++){
                        // console.log("chars",one[c]+"-"+two[c]);
                        if(one[c] === two[c]) count++;
                    }

                    // console.log("length: "+one.length+", count: "+count);
                    equals = (one.length === count);
                }
                // console.log("equals: ",equals);
                return equals;
            }

            // PASARELA CHECKOUT
            const checkout = () => {
                return {
                    current: 0,
                    spinner: {
                        status: true,
                        show: true
                    },
                    account: {
                        registered: null, 
                        email: '', 
                        password: '', pass_show: false,
                        password_confirmation: '', pass_conf_show: false,
                        remember: false, 
                        continue: false, 
                    },
                    steps: [
                        {
                            name: '{!! __('Cart') !!}',
                            data: null,
                        },
                        {
                            name: '{!! __('Account') !!}',
                            data: null,
                        },
                        {
                            name: '{!! __('Shipping') !!}',
                            data: {
                                address_id: { value: '', rules: 'type:number|max:3', disabled: false, errors: [] },
                                firstname: { value: '', rules: 'type:string|max:50|required', disabled: false, errors: [] },
                                lastname: { value: '', rules: 'type:string|max:50|required', disabled: false, errors: [] },
                                document_id: { value: '', rules: 'type:number|max:3|required', disabled: false, errors: [] },
                                document: { value: '', rules: 'type:number|max:10|required', disabled: false, errors: [] },
                                country_id: { value: '', rules: 'type:number|max:6|required', disabled: false, errors: [] },
                                department_id: { value: '', rules: 'type:number|max:6|required', disabled: false, errors: [] },
                                city_id: { value: '', rules: 'type:number|max:6|required', disabled: false, errors: [] },
                                location_id: { value: '', rules: 'type:number|max:6', disabled: false, errors: [] },
                                address: { value: '', rules: 'type:string|max:200|required', disabled: false, errors: [] },
                                parts: [ // Parts Address
                                    { value: null, rules: 'type:string|max:150|required', disabled: false, errors: [] },
                                    { value: null, rules: 'type:string|max:5|required', disabled: false, errors: [] },
                                    { value: '#', rules: 'type:string|max:1', disabled: false, errors: [] },
                                    { value: null, rules: 'type:string|max:5|required', disabled: false, errors: [] },
                                    { value: null, rules: 'type:string|max:150', disabled: false, errors: [] },
                                    { value: '-', rules: 'type:string|max:1', disabled: false, errors: [] },
                                    { value: null, rules: 'type:string|max:5|required', disabled: false, errors: [] },
                                    { value: null, rules: 'type:string|max:150', disabled: false, errors: [] },
                                ],
                                description: { value: '', rules: 'type:string|max:200', disabled: false, errors: [] },
                                phone: { value: null, rules: 'type:number|max:10|required', disabled: false, errors: [] },
                                mobile: { value: null, rules: 'type:number|max:10', disabled: false, errors: [] },
                                errors: {}
                            },
                        },
                        {
                            name: '{!! __('Billing') !!}',
                            data: {
                                address_id: { value: '', rules: 'type:number|max:3', disabled: false, errors: [] },
                                firstname: { value: '', rules: 'type:string|max:50|required', disabled: false, errors: [] },
                                lastname: { value: '', rules: 'type:string|max:50|required', disabled: false, errors: [] },
                                document_id: { value: '', rules: 'type:number|max:3|required', disabled: false, errors: [] },
                                document: { value: '', rules: 'type:number|max:10|required', disabled: false, errors: [] },
                                country_id: { value: '', rules: 'type:number|max:6|required', disabled: false, errors: [] },
                                department_id: { value: '', rules: 'type:number|max:6|required', disabled: false, errors: [] },
                                city_id: { value: '', rules: 'type:number|max:6|required', disabled: false, errors: [] },
                                location_id: { value: '', rules: 'type:number|max:6', disabled: false, errors: [] },
                                address: { value: '', rules: 'type:string|max:200|required', disabled: false, errors: [] },
                                parts: [ // Parts Address
                                    { value: null, rules: 'type:string|max:150|required', disabled: false, errors: [] },
                                    { value: null, rules: 'type:string|max:5|required', disabled: false, errors: [] },
                                    { value: '#', rules: 'type:string|max:1', disabled: false, errors: [] },
                                    { value: null, rules: 'type:string|max:5|required', disabled: false, errors: [] },
                                    { value: null, rules: 'type:string|max:150', disabled: false, errors: [] },
                                    { value: '-', rules: 'type:string|max:1', disabled: false, errors: [] },
                                    { value: null, rules: 'type:string|max:5|required', disabled: false, errors: [] },
                                    { value: null, rules: 'type:string|max:150', disabled: false, errors: [] },
                                ],
                                description: { value: '', rules: 'type:string|max:200', disabled: false, errors: [] },
                                phone: { value: null, rules: 'type:number|max:10|required', disabled: false, errors: [] },
                                mobile: { value: null, rules: 'type:number|max:10', disabled: false, errors: [] },
                                errors: {}
                            },
                        },
                        {
                            name: '{!! __('Confirm') !!}',
                            data: null,
                        },
                    ],
                    init: function(){
                        // console.log("checkout");
                        setTimeout(() => {
                            // this.current = ( (this.cart.quantity > 0) ? 1 : 0 );
                            this.control();
                        }, 1000);
                    },
                    next: function(){
                        // console.log("(next) this.account.continue", this.account.continue);
                        if(this.account.continue){
                            switch(this.current){
                                case 1:
                                    // console.log("(next) this.registered", this.account.registered);
                                    // Account
                                    if(this.account.registered !== 0 && this.account.registered !== 1) this.exists();

                                    else if(this.account.registered === 0) this.register();
                                    
                                    else if(this.account.registered === 1) this.login();
                                    
                                    break;
                                default:
                                    console.log("Current Procces Undefined");
                                    break;
                            }
                        }else{
                            console.log("Not Next Continue");
                        }
                    },
                    backEmail: function(){
                        this.account.registered = null;
                        if(this.account.email.length){ 
                            this.notification = '';
                            this.account.continue = true; 
                        }
                    },
                    isContinue: function(e){
                        // console.log("isAllow.nullemail",(String(this.account.email) !== 'null'));
                        // console.log("isContinue.registered",this.account.registered);
                        // console.log("isContinue.email",this.account.email+" - "+this.account.email.length);
                        // console.log("isAllow.password",this.account.password+" - "+this.account.password.length);
                        // console.log("isAllow.password_confirmation",this.account.password_confirmation+" - "+this.account.password_confirmation.length);
                        // console.log("isMail",isMail(this.account.email));
                        // console.log("areEquals",areEquals(this.account.password, this.account.password_confirmation));
                        // Disabled button continue
                        // console.log("e",e);

                        this.notification = ''; 

                        if(e !== undefined){ if(e.target.name === 'email') this.account.registered = null; }

                        if( 
                            isMail(this.account.email) && ( 
                                (this.account.registered !== 0 && this.account.registered !== 1 && this.account.email.length > 0) || 
                                (
                                    this.account.registered === 1 && (this.account.email.length > 0 && this.account.password.length > 0)
                                ) ||
                                (
                                    this.account.registered === 0 && (this.account.email.length > 0 && this.account.password.length > 0 && this.account.password_confirmation.length > 0) && areEquals(this.account.password, this.account.password_confirmation)
                                )
                            )
                        )
                            this.account.continue = true;
                        else
                            this.account.continue = false;
                        
                        // console.log("isContinue",this.account.continue);
                    },
                    exists: function(){

                        // console.log("exists",this.account.email);
                        if(this.account.email.length){
                            fetch(
                                "/check/"+this.account.email, 
                                { 
                                    method: "GET", 
                                    headers: {
                                        'Accept': 'application/json',
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                    },
                                }
                            )
                            .then(res => res.json())
                            .then(exists => {
                                // console.log("data.exists",exists);
                                this.account.registered = exists;
                                this.isContinue();
                            });
                        }

                    },
                    register: function(){

                        // console.log("register.cart.key",this.cart.key);
                        if(this.account.continue){
                            fetch(
                                "{{ route('store.register') }}", 
                                { 
                                    method: "POST", 
                                    headers: {
                                        'Accept': 'application/json',
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                    },
                                    body: JSON.stringify({
                                        checkout: true,
                                        key: this.cart.key, 
                                        email: this.account.email, 
                                        password: this.account.password, 
                                        password_confirmation: this.account.password_confirmation
                                    })
                                }
                            )
                            .then( res => res.json())
                            .then( register => {
                                // console.log("data.register",register);
                                if(register.status) location.reload();
                                else this.alert(register.result, 'danger');
                            });
                        }

                    },
                    login: function(){

                        // console.log("login.cart.key",this.cart.key);
                        if(this.account.continue){
                            fetch(
                                "{{ route('store.login') }}", 
                                { 
                                    method: "POST", 
                                    headers: {
                                        'Accept': 'application/json',
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                    },
                                    body: JSON.stringify({
                                        checkout: true, 
                                        key: this.cart.key, 
                                        email: this.account.email, 
                                        password: this.account.password
                                    })
                                }
                            )
                            .then( res => res.json())
                            .then( login => {
                                // console.log("data.login",login);
                                if(login.status) location.reload();
                                else this.alert(login.result, 'danger');
                            });
                        }

                    },
                    goStep: function(step = 0){
                        // console.log("current: "+this.current,"goStep("+step+")");
                        if(step <= this.current)
                            this.current = step;
                    },
                    control: function(){
                        // control process checkout
                        // console.log("this.cart", this.cart);
                        if(this.cart.key){
                            if(this.cart.quantity > 0){
                                fetch(
                                    "{{ route('store.checkout.control') }}", 
                                    { 
                                        method: "POST", 
                                        headers: {
                                            'Accept': 'application/json',
                                            'Content-Type': 'application/json',
                                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                        },
                                        body: JSON.stringify({key: this.cart.key})
                                    }
                                )
                                .then( res => res.json())
                                .then( process => {
                                    console.log("data.control",process);
                                    if(process){
                                        if(!isNaN(process.step)){
                                            this.current = process.step;
                                            // this.steps[process.step].data[process.step] = process.data[process.step];
                                            if( process.data ) this.pushData(process.data);
                                        }
                                    }
                                    setTimeout(() => {
                                        this.spinner.show = false;
                                    }, 500);
                                });
                            }
                        }
                    },

                    // Address Billing Control
                    fullAddress: function(){

                        if(this.current === 2 || this.current === 3){

                            this.steps[this.current].data.address.value = 
                                ( this.steps[this.current].data.parts[0].value ? this.steps[this.current].data.parts[0].value : '' ) + 
                                ( this.steps[this.current].data.parts[1].value ? ' '+this.steps[this.current].data.parts[1].value : '' ) + 
                                ( this.steps[this.current].data.parts[2].value ? ' '+this.steps[this.current].data.parts[2].value : '' ) + 
                                ( this.steps[this.current].data.parts[3].value ? ' '+this.steps[this.current].data.parts[3].value : '' ) + 
                                ( this.steps[this.current].data.parts[4].value ? ' '+this.steps[this.current].data.parts[4].value : '' ) + 
                                ( this.steps[this.current].data.parts[5].value ? ' '+this.steps[this.current].data.parts[5].value : '' ) + 
                                ( this.steps[this.current].data.parts[6].value ? ' '+this.steps[this.current].data.parts[6].value : '' ) + 
                                ( this.steps[this.current].data.parts[7].value ? ' '+this.steps[this.current].data.parts[7].value : '' ) ;
                        }

                    },

                    validate: {
                        rules: function( value, rules ){

                            // console.log("function-rules-types", { is_null_value: (value === null), value_type: (typeof value) , rules_type: (typeof rules) });
                            // console.log("function-rules", { value , rules });
                            if( typeof value === "object" && value !== null ){
                                // console.log("value_is_object", (typeof value?.value));
                                // Si el valor que llega es un objeto, se valida si ese objeto tiene el valor "value" y "rules" 
                                // (aplica para cada parte de la direccion de facturacion por ejemplo [form.data.address])
                                if( typeof value?.value !== 'undefined' ){
                                    // Set Value / Rules From Object
                                    var pivot = { value: value.value, rules: value.rules };
                                    value = pivot.value;
                                    rules = pivot.rules;
                                }
                            }

                            let complies = { status: (rules.length === 0), alerts: [] };

                            if (rules.length){

                                let status = false;
                                let mandatory = (rules.search(/required/) > -1);

                                if(value === null) value = '';

                                if(String(value).length === 0 && mandatory)
                                    complies.alerts.push("This field is required"); // Mensaje: Este campo es obligatorio
                                
                                if(rules.search(/[|]/) > -1){

                                    rules = rules.split('|');

                                    rules.forEach( (rule, index) => {

                                        // console.log("rule-"+index, rule);

                                        if(rule.search(/:/) > -1){

                                            rule = rule.split(':');
                                            rule = { name: rule[0], type: rule[1] };

                                            // console.log("rule-parts"+index, rule);

                                            switch(rule.name){

                                                // Type Data (string, number, boolean, array, object)
                                                case 'type':

                                                    switch(rule.type){
                                                        case 'string': value = String(value); break; // Type String
                                                        case 'number': value = parseInt(value); break; // Type number
                                                    }

                                                    if( (typeof value).toLowerCase() !== (rule.type).toLowerCase() )
                                                        complies.alerts.push("Must be a type data "+rule.type+", Give type: "+(typeof value));

                                                break;

                                                // Max-Length Data
                                                case 'max':
                                                    let max = parseInt(rule.type);
                                                    if( isNaN(max) ) max = 0;
                                                    // console.log("max", max);
                                                    if( max && String(value).length > max )
                                                        complies.alerts.push("Must be less than or equal to "+max+", Give length: "+(String(value).length));
                                                break;

                                                // Min-Length Data
                                                case 'min':
                                                    let min = parseInt(rule.type);
                                                    if( isNaN(min) ) min = 0;
                                                    // console.log("min", min);
                                                    if( String(value).length < min )
                                                        complies.alerts.push("Must be greater than or equal to "+min+", Give length: "+(String(value).length));
                                                break;

                                            }
                                        
                                        }

                                    });

                                }

                                complies.status = ( complies.alerts.length === 0 )                             

                            }

                            return complies;

                        },
                        data: function(data){

                            let check = { validate: false, alert: '' };

                            if(data.require || (!data.require && String(data.value).length )){

                                switch(data.type){
                                    case 'str': 
                                            check.validate = this.is_string(data.value, data.require);
                                            
                                            if(!check.validate) check.alert = ( (data.require) ? 'This field must be text string' : 'If you fill in this field, it must be a text string' );
                                        break;
                                    case 'num': 
                                            check.validate = this.is_number(data.value, data.require);

                                            if(!check.validate) check.alert = ( (data.require) ? 'This field must be number' : 'If you fill in this field, it must be a number' );
                                        break;
                                }

                            }

                            return check;

                        },
                        is_number: function(num, require = true, replace = false){

                            let is_number = false;

                            if( !require && String(num).length === 0 ) is_number = true;
                            if( require && String(num).length ) is_number = !isNaN( parseInt( num ) );

                            if(is_number && replace) is_number = parseInt( num );

                            return is_number;

                        },
                        is_string: function(value, require = true, replace = false){
                            
                            let is_string = false;

                            if(!require && String(value).length === 0) is_string = true;
                            else if( require && String(value).length ) is_string = true;

                            if(is_string && replace) is_string = String(value);

                            return is_string;

                        }
                    },

                    // Rellenar formularios de cada paso, con la información existente (Billing, Shipping, e.t.c)
                    pushData: function(data){

                        // console.log("pushData.data",data);
                        for(let s = 0; s < this.steps.length; s++){
                            // console.log("pushData.step",this.steps[s]);
                            if( data[s] ){
                                // console.log("pushData.data["+s+"]",data[s]);
                                // console.log("pushData.data["+s+"].length",data[s].length);
                                for (const prop in data[s]) {

                                    // console.log(`${prop}: ${data[s][prop]}`);
                                    // console.log(`${prop}: `, this.steps[s].data[prop]);                                    
                                    if( this.steps[s].data[prop] !== undefined )
                                        this.steps[s].data[prop].value = data[s][prop];

                                }
                            }
                        }
                    },
                    
                    /**
                     * |--------------------------------------------------------------
                     * |    Steps Checkout
                     * |
                     */






                    //----------------------------------------------------------------
                    // Step 1 - Checkout Viewcart

                    // Code ...




                    

                    //----------------------------------------------------------------
                    // Step 2 - Checkout Confirm
                    confirm: function(){
                        fetch(
                            "{{ route('checkout.confirm') }}", 
                            { 
                                method: "POST", 
                                headers: {
                                    'Accept': 'application/json',
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: JSON.stringify({ key: this.cart.key })
                            }
                        )
                        .then( res => res.json())
                        .then( confirm => {
                            // console.log("data.confirm",confirm);
                            if(confirm.status) this.control(); // this.current++;
                            else this.alert(confirm.result, 'danger');
                        });
                    },






                    //----------------------------------------------------------------
                    // Step 3 - Checkout Shipping
                    useShipAddress: function(e){
                        console.log("useShipAddress", e.target);
                        this.useAddress('ship', e.target.value);
                    },
                    useBillAddress: function(e){
                        console.log("useBillAddress", e.target);
                        // if( e.target.checked )
                        this.useAddress('bill', e.target.value);
                    },
                    useAddress: function(type, id){

                        if( id > 0 ){
                            // Llenar Campos del Formulario
                            fetch(
                                "{{ route('checkout.use.address') }}", 
                                { 
                                    method: "POST", 
                                    headers: {
                                        'Accept': 'application/json',
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                    },
                                    body: JSON.stringify({
                                        key: this.cart.key, 
                                        type, id
                                    })
                                }
                            )
                            .then( res => res.json())
                            .then( address => {
                                console.log("use.address."+type,address);

                                if( address.address_id ){

                                    this.steps[this.current].data.address_id.value = address.address_id;
                                    this.steps[this.current].data.firstname.value = address.firstname;
                                    this.steps[this.current].data.lastname.value = address.lastname;
                                    this.steps[this.current].data.document_id.value = address.document_id;
                                    this.steps[this.current].data.document.value = address.numberdocument;

                                    this.steps[this.current].data.country_id.value = address.country_id;

                                    this.getPlaces(address.country_id, address.department_id, address.city_id, address.location_id);

                                    setTimeout(() => {
                                        this.steps[this.current].data.department_id.value = address.department_id;
                                        this.steps[this.current].data.city_id.value = address.city_id;
                                        this.steps[this.current].data.location_id.value = address.location_id;
                                    }, 2000);

                                    // Partes de la direccion fisica
                                    for(let p = 0; p <= 7; p++){
                                        this.steps[this.current].data.parts[p].disabled = true;
                                        this.steps[this.current].data.parts[p].value = address.parts[p];
                                    }

                                    this.steps[this.current].data.address.value = address.address;
                                    this.steps[this.current].data.description.value = address.description;
                                    this.steps[this.current].data.phone.value = address.phone;
                                    this.steps[this.current].data.mobile.value = address.mobile;

                                    this.steps[this.current].data.firstname.disabled = true;
                                    this.steps[this.current].data.lastname.disabled = true;
                                    this.steps[this.current].data.document_id.disabled = true;
                                    this.steps[this.current].data.document.disabled = true;
                                    this.steps[this.current].data.country_id.disabled = true;
                                    this.steps[this.current].data.department_id.disabled = true;
                                    this.steps[this.current].data.city_id.disabled = true;
                                    this.steps[this.current].data.location_id.disabled = true;
                                    this.steps[this.current].data.address.disabled = true;
                                    this.steps[this.current].data.description.disabled = true;
                                    this.steps[this.current].data.phone.disabled = true;
                                    this.steps[this.current].data.mobile.disabled = true;

                                }

                            });
                        }else{
                            // Vaciar Campos del Formulario
                            // console.log("data-step", this.steps[this.current].data);
                            for (const prop in this.steps[this.current].data) {
                                if( Array.isArray(this.steps[this.current].data[prop]) ){
                                    this.steps[this.current].data[prop].forEach((item, index) => {
                                        // console.log( "this.steps[this.current].data["+prop+"]["+index+"]", this.steps[this.current].data[prop][index] );
                                        this.steps[this.current].data[prop][index].disabled = false;
                                        this.steps[this.current].data[prop][index].value = '';
                                    });
                                }else{
                                    this.steps[this.current].data[prop].disabled = false;
                                    this.steps[this.current].data[prop].value = '';
                                }
                            }
                        }

                    },

                    shipping: function(e){
                        e.preventDefault();
                        // console.log("this.steps[this.current].data", this.steps[this.current].data);

                        let errors_shipping = [];

                        for (const prop in this.steps[this.current].data) {
                            // var validate = this.validate.data(this.steps[this.current].data[prop]);
                            // console.log("validate["+prop+"]", validate);

                            var title = document.querySelector(`label[for=${prop}] span`);
                            var field = document.querySelector(`[name=${prop}]`);

                            if( title && field ){ // ! validate.correct && 
                                // Alert field

                                // console.log("name-field",field.getAttribute('data-name')); // .getAttribute('data-name')

                                // console.log("data-"+prop,this.steps[this.current].data[prop]);

                                var rules = this.validate.rules( this.steps[this.current].data[prop].value, this.steps[this.current].data[prop].rules );
                                // console.log("rules["+prop+"]", rules);

                                if( !rules.status && rules.alerts.length ){
                                    // console.log("title-"+prop, title);

                                    this.steps[this.current].data[prop].errors = rules.alerts;
                                    errors_shipping.push(rules.alerts);

                                    title.innerHTML = `
                                        <x-tooltip>
                                            ${ ( (field.getAttribute('data-name')) ? field.getAttribute('data-name')+':<br>' : '' ) }
                                            ${rules.alerts.join('<br>')}
                                        </x-tooltip>
                                    `;

                                }else{
                                    this.steps[this.current].data[prop].errors = [];
                                    title.innerHTML = ``;
                                }
                            }

                        }

                        // console.log("errors_shipping", errors_shipping);

                        if( errors_shipping.length === 0 ){
                            // console.log("ok_form_billing");
                            // route('checkout.billing') fetch

                            fetch(
                                "{{ route('checkout.shipping') }}", 
                                { 
                                    method: "POST", 
                                    headers: {
                                        'Accept': 'application/json',
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                    },
                                    body: JSON.stringify({
                                        key: this.cart.key, 
                                        address_id: this.steps[this.current].data.address_id.value,
                                        firstname: this.steps[this.current].data.firstname.value,
                                        lastname: this.steps[this.current].data.lastname.value,
                                        document_id: this.steps[this.current].data.document_id.value,
                                        document: this.steps[this.current].data.document.value,
                                        country_id: this.steps[this.current].data.country_id.value,
                                        department_id: this.steps[this.current].data.department_id.value,
                                        city_id: this.steps[this.current].data.city_id.value,
                                        location_id: this.steps[this.current].data.location_id.value,
                                        address: this.steps[this.current].data.address.value,
                                        parts: this.steps[this.current].data.parts.map(part => part.value),
                                        description: this.steps[this.current].data.description.value,
                                        phone: this.steps[this.current].data.phone.value,
                                        mobile: this.steps[this.current].data.mobile.value
                                    })
                                }
                            )
                            .then( res => res.json())
                            .then( ship => {
                                // console.log("shipping.exec",ship);             
                                if(ship.data.status) location.reload();
                                // else this.steps[this.current].data.errors
                            });

                        }

                    },

                    // Step 4 - Checkout Billing

                    billing: function(e){
                        e.preventDefault();
                        // console.log("this.steps[this.current].data", this.steps[this.current].data);

                        let errors_billing = [];

                        for (const prop in this.steps[this.current].data) {
                            // var validate = this.validate.data(this.steps[this.current].data[prop]);
                            // console.log("validate["+prop+"]", validate);

                            var title = document.querySelector(`label[for=${prop}] span`);
                            var field = document.querySelector(`[name=${prop}]`);

                            if( title && field ){ // ! validate.correct && 
                                // Alert field

                                // console.log("name-field",field.getAttribute('data-name')); // .getAttribute('data-name')

                                // console.log("data-"+prop,this.steps[this.current].data[prop]);

                                var rules = this.validate.rules( this.steps[this.current].data[prop].value, this.steps[this.current].data[prop].rules );
                                // console.log("rules["+prop+"]", rules);

                                if( !rules.status && rules.alerts.length ){
                                    // console.log("title-"+prop, title);

                                    this.steps[this.current].data[prop].errors = rules.alerts;
                                    errors_billing.push(rules.alerts);

                                    title.innerHTML = `
                                        <x-tooltip>
                                            ${ ( (field.getAttribute('data-name')) ? field.getAttribute('data-name')+':<br>' : '' ) }
                                            ${rules.alerts.join('<br>')}
                                        </x-tooltip>
                                    `;

                                }else{
                                    this.steps[this.current].data[prop].errors = [];
                                    title.innerHTML = ``;
                                }
                            }

                        }

                        // console.log("errors_billing", errors_billing);

                        if( errors_billing.length === 0 ){
                            // console.log("ok_form_billing");
                            // route('checkout.billing') fetch

                            fetch(
                                "{{ route('checkout.billing') }}", 
                                { 
                                    method: "POST", 
                                    headers: {
                                        'Accept': 'application/json',
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                    },
                                    body: JSON.stringify({
                                        key: this.cart.key, 
                                        address_id: this.steps[this.current].data.address_id.value,
                                        firstname: this.steps[this.current].data.firstname.value,
                                        lastname: this.steps[this.current].data.lastname.value,
                                        document_id: this.steps[this.current].data.document_id.value,
                                        document: this.steps[this.current].data.document.value,
                                        country_id: this.steps[this.current].data.country_id.value,
                                        department_id: this.steps[this.current].data.department_id.value,
                                        city_id: this.steps[this.current].data.city_id.value,
                                        location_id: this.steps[this.current].data.location_id.value,
                                        address: this.steps[this.current].data.address.value,
                                        parts: this.steps[this.current].data.parts.map(part => part.value),
                                        description: this.steps[this.current].data.description.value,
                                        phone: this.steps[this.current].data.phone.value,
                                        mobile: this.steps[this.current].data.mobile.value
                                    })
                                }
                            )
                            .then( res => res.json())
                            .then( bill => {
                                // console.log("billing.exec",bill);             
                                if(bill.data.status) location.reload();
                                // else this.steps[this.current].data.errors
                            });

                        }

                    },



                    

                    /**
                     * |------------------------------------------
                     * |    Object Places
                     * |
                     */

                    places: {
                        continents: {},
                        countries: {},
                        departments: {},
                        cities: {},
                        locations: {},
                    },
                    getDepartments: function(e = null, value = null){

                        value = e?.target?.value || value;

                        console.log("getDepartments", value);

                        this.places.departments = this.places.cities = {};

                        if( !isNaN(value) ){
                            fetch(
                                "{{ route('places.department') }}", 
                                { 
                                    method: "POST", 
                                    headers: {
                                        'Accept': 'application/json',
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                    },
                                    body: JSON.stringify({country_id: value})
                                }
                            )
                            .then( res => res.json())
                            .then( departments => {
                                console.log("data.departments",departments);
                                if(departments.count)
                                    this.places.departments = departments.data;
                            });
                        }

                    },
                    getCities: function(e = null, value = null){
                        
                        value = e?.target?.value || value;

                        console.log("getCities", value);

                        this.places.cities = {};

                        if( !isNaN(value) ){
                            fetch(
                                "{{ route('places.city') }}", 
                                { 
                                    method: "POST", 
                                    headers: {
                                        'Accept': 'application/json',
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                    },
                                    body: JSON.stringify({department_id: value})
                                }
                            )
                            .then( res => res.json())
                            .then( cities => {
                                console.log("data.cities",cities);
                                if(cities.count)
                                    this.places.cities = cities.data;
                            });
                        }

                    },
                    getLocations: function(e = null, value = null){

                        value = e?.target?.value || value;

                        console.log("getLocations", value);

                        this.places.locations = {};

                        if( !isNaN(value) ){
                            fetch(
                                "{{ route('places.location') }}", 
                                { 
                                    method: "POST", 
                                    headers: {
                                        'Accept': 'application/json',
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                    },
                                    body: JSON.stringify({city_id: value})
                                }
                            )
                            .then( res => res.json())
                            .then( locations => {
                                console.log("data.locations",locations);
                                if(locations.count)
                                    this.places.locations = locations.data;
                            });
                        }

                    },
                    getPlaces: function(country_id = null, department_id = null, city_id = null, location_id = null){

                        if( !isNaN(country_id) ) this.getDepartments( null, country_id );

                        if( !isNaN(department_id) ) this.getCities( null, department_id );

                        if( !isNaN(city_id) ) this.getLocations( null, city_id );

                    },


                    /**
                     * |------------------------------------------
                     * |    Order Summary - Step Checkout - Confirm
                     * |
                     */

                    payment: {
                        methodCurrent: null,
                        termCurrent: null,
                        terms: {
                            
                        },
                        methods: [
                            { id: 1, name: "Cash on delivery" },
                            { id: 2, name: "Credit Card" },
                            { id: 3, name: "Paypal" },
                        ],
                    },

                    setPaymentCurrent: function(current){
                        this.payment.methodCurrent = current;
                    },





                }
            }

            const gallery = () => {
                return {
                    zoomActive: function (e) {
                        e.preventDefault();
                        // console.log("zoomActive");
                        // console.log("e.type",e.type);
                        if(e.type.indexOf("touch") > -1){
                            // Mobile
                            var clientX = e.touches[0].clientX;
                            var clientY = e.touches[0].clientY;
                        }else{
                            // Desktop
                            var clientX = e.clientX;
                            var clientY = e.clientY;
                        }
                        var centerX = document.querySelector(".view-image").offsetWidth / 2;
                        var centerY = document.querySelector(".view-image").offsetHeight / 2;
                        // console.log("centers",centerX +" - "+ centerY);
                        var cr = document.querySelector(".view-image").getBoundingClientRect();
                        // console.log("cr",cr);
                        var pos = {
                            x: Math.round(clientX - cr.left),
                            y: Math.round(clientY - cr.top)
                        };
                        // console.log("pos",pos);
                        document.querySelector(".view-image .active").src = document.querySelector(".view-image .active").src;
                        document.querySelector(".view-image .active").style.transform = "scale(2) translate("+ (centerX - pos.x) + "px, "+ (centerY - pos.y) + "px)";
                    },
                    zoomInactive: function (e) {
                        e.preventDefault();
                        // console.log("zoomInactive");
                        document.querySelector(".view-image .active").src = document.querySelector(".view-image .active").src;
                        document.querySelector(".view-image .active").style.transform = "scale(1) translate(0px, 0px)";
                    },
                    chImg: function (e) {
                        document.querySelector(".view-image .active").src = e.target.getAttribute("src");
                    }
                }
            }

        </script>
        
    </body>
</html>
