<x-layout-ecommerce-template>

    <div class="p-2 md:p-6 min-h-screen">

        <h1 class="text-center text-[30px] font-bold text-purple-800">{{ __('Checkout') }}</h1>

        <div class="tabs-payment-gateway-container flex flex-row md:flex-col items-start md:items-center" x-data="checkout" x-transition.duration.500ms>

            <div class="tabs-payment-gateway-indicators w-[10px] h-screen md:h-auto md:w-full flex flex-col md:flex-row justify-start md:justify-between px-10 md:px-24 relative border-r-4 md:border-r-0 border-purple-800">

                <div class="payment-gateway-progress w-full bg-gray-300 rounded-full h-2.5 absolute left-1/2 top-2 transform -translate-x-1/2 hidden md:flex">
                    <div class="bg-purple-800 h-2.5 rounded-full" x-bind:style="'width: calc(((100% / '+steps.length+') * '+(current+1)+'))'" x-transition.duration.500ms></div>
                </div>

                <template x-for="(step, index) in steps">
                    <a href="#" class="flex flex-col py-4 md:p-3 items-center justify-center cursor-pointer" x-on:click.prevent="goStep(index)">
                        <span 
                            class="w-[30px] h-[30px] md:w-[50px] md:h-[50px] flex items-center justify-center rounded-full md:rounded-t-none text-[20px] text-white font-bold" 
                            x-text="(index+1)" 
                            x-bind:class="current >= (index) ? 'bg-purple-800' : 'bg-gray-300'">
                        </span>
                        <p class="font-bold text-[15px]" x-bind:class="current >= (index) ? 'text-purple-800' : 'text-gray-400'" x-text="step.name"></p>
                    </a>
                </template>

            </div>

            <div x-show="spinner.status && spinner.show" class="w-full h-full bg-gray-200 z-50 flex items-center justify-center absolute top-0 bottom-0 left-0 rigth-0">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200" width="50" height="50">
                    <radialGradient id="a9" cx=".66" fx=".66" cy=".3125" fy=".3125" gradientTransform="scale(1.5)">
                        <stop offset="0" stop-color="#6B21A8"/>
                        <stop offset=".3" stop-color="#6B21A8" stop-opacity=".9"/>
                        <stop offset=".6" stop-color="#6B21A8" stop-opacity=".6"/>
                        <stop offset=".8" stop-color="#6B21A8" stop-opacity=".3"/>
                        <stop offset="1" stop-color="#6B21A8" stop-opacity="0"/>
                    </radialGradient>
                    <circle transform-origin="center" fill="none" stroke="url(#a9)" stroke-width="15" stroke-linecap="round" stroke-dasharray="200 1000" stroke-dashoffset="0" cx="100" cy="100" r="70">
                        <animateTransform type="rotate" attributeName="transform" calcMode="spline" dur="2" values="360;0" keyTimes="0;1" keySplines="0 0 1 1" repeatCount="indefinite"/>
                    </circle>
                    <circle transform-origin="center" fill="none" opacity=".2" stroke="#6B21A8" stroke-width="15" stroke-linecap="round" cx="100" cy="100" r="70"/>
                </svg>
            </div>

            <template x-if="current === 0">

                <template x-if="cart.products.length > 0">
                    
                    <div class="w-full md:w-1/2 p-4 flex flex-col justify-between">
                        <template x-for="product in cart.products">
                            <div class="flex relative flex-col md:flex-row md:flex-nowrap items-center bg-white p-2 my-1 border" x-transition>

                                <a href="#" class="p-2 bg-orange-300 hover:bg-orange-400 rounded-bl-full cursor-pointer absolute top-0 right-0" title="{{ __('Delete') }}" @click.prevent="remove(product.id)">
                                    <x-svg.trash class="text-white w-[10px]"/>
                                </a>
                                
                                <img :src="product.image" class="w-[80px] h-auto border-4 border-gray-300 rounded-md">

                                <div class="flex flex-col p-2">

                                    <a x-bind:href="'/p/'+product.name" class="text-sm font-bold hover:underline text-balance" title="{{ __('See details') }}" x-text="product.name"></a>

                                    <p class="text-sm font-thin">{{ __('Price by unit') }}: <small class="font-bold" x-text="'$'+formatPrice(product.price)"></small></p>
                                    
                                    <div class="flex flex-col md:flex-row justify-start items-center gap-2">
                                        <x-quantities-component product="product.id" :cart="true" :title="false" :autoview="false"/>
                                        <p class="p-2 bg-gray-200 font-bold text-purple-800 text-center text-sm rounded-md-full min-w-[100px]" x-text="'$'+formatPrice((product.price*product.q))"></p>
                                    </div>

                                </div>
                                
                            </div>

                        </template>

                        <div class="w-full px-10 py-2 border-gray-300 flex flex-row flex-nowrap justify-between md:justify-end">
                            <p class="text-purple-800 font-bold bg-tranparent p-2 border-b border-purple-800" x-text="'$'+formatPrice(cart.total)"></p>
                            <a class="p-2 px-6 bg-purple-800 text-white font-bold" href="{{ route('store.checkout') }}" x-on:click.prevent="confirm()">
                                {{ __('Confirm') }}
                            </a>
                        </div>

                    </div>

                </template>

                <template x-if="!cart.products.length">
                    <div class="border w-full text-center flex flex-col justify-center items-center mt-12 ">
                        <p class="text-[30px] text-purple-800 font-bold">{{ __('Your shopping cart is empty') }}</p>
                        <p class="text-[25px] text-purple-800 font-bold">{{ __('Add products to your cart') }}</p>
                        <a href="/" class="w-[150px] text-[20px] text-white bg-purple-800 font-bold py-2 px-4 rounded-md my-6">{{ __('Home') }}</a>
                    </div>
                </template>
                
            </template>
            
            <template x-if="current > 0">
                <div class="tabs-content w-full">
                    
                    <div x-show="current === 1" class="flex flex-col w-full items-center justify-center p-4" x-transition>

                        <h1 class="text-center text-[20px] font-bold text-purple-800 border-b-4 border-purple-400 w-[100px]">{{ __('Account') }}</h1>
                        
                        <div class="p-4 flex flex-col">

                            <label for="" class="font-bold">{{ __('Email') }}<x-asterisk-required/></label>
                            <input type="text" name="email" class="border border-gray-300 w-[200px] md:w-[500px] rounded-md focus:ring-0 focus:border-gray-400" placeholder="Email" x-model="account.email" @keyup="isContinue" @keyup.enter="if(account.registered === null) next()" @click="backEmail" x-trap="account.registered === null">

                            <template x-if="account.registered === 1">
                                <div x-show="account.registered === 1" class="mt-2 w-full flex flex-col relative" x-transition.duration.500ms>
                                    <label for="" class="font-bold">{{ __('Password') }}<x-asterisk-required/></label>
                                    <input x-bind:type="account.pass_show ? 'text' : 'password'" name="password" x-trap="account.registered === 1" class="border border-gray-300 w-[200px] md:w-[500px] rounded-md focus:ring-0 focus:border-gray-400" placeholder="Password" x-model="account.password" @keyup="isContinue" @keyup.enter="if(account.registered === 1) next()">
                                    <span class="m-2 rounded-r-md absolute right-0 bottom-0 " @click="account.pass_show = !account.pass_show">
                                        <template x-if="account.pass_show">
                                            <x-svg.eye class="w-5 text-purple-800"/>
                                        </template>
                                        <template x-if="!account.pass_show">
                                            <x-svg.eye-off class="w-5 text-purple-800"/>
                                        </template>
                                    </span>
                                </div>
                            </template>

                            <template x-if="account.registered === 0">
                                <div x-show="account.registered === 0" class="flex flex-col py-4" x-transition.duration.500ms>
                                    <p class="font-thin text-[12px] text-red-900">{{ __('Do not you have an account yet. To continue, create a password.') }}</p>
                                    <div class="mt-2 w-full flex flex-col relative">
                                        <label for="" class="font-bold">{{ __('Password') }}<x-asterisk-required/></label>
                                        <input x-bind:type="account.pass_show ? 'text' : 'password'" name="password" x-trap="account.password.length === 0 && account.registered === 0" class="border border-gray-300 w-[200px] md:w-[500px] rounded-md focus:ring-0 focus:border-gray-400" placeholder="Password" 
                                        x-model="account.password" 
                                        @keyup="isContinue">
                                        <span class="m-2 rounded-r-md absolute right-0 bottom-0 " @click="account.pass_show = !account.pass_show">
                                            <template x-if="account.pass_show">
                                                <x-svg.eye class="w-5 text-purple-800"/>
                                            </template>
                                            <template x-if="!account.pass_show">
                                                <x-svg.eye-off class="w-5 text-purple-800"/>
                                            </template>
                                        </span>
                                    </div>

                                    <div class="mt-2 w-full flex flex-col relative">
                                        <label for="" class="font-bold">{{ __('Password Confirmatión') }}<x-asterisk-required/></label>
                                        <input x-bind:type="account.pass_conf_show ? 'text' : 'password'" name="password_confirmation" class="border border-gray-300 w-[200px] md:w-[500px] rounded-md focus:ring-0 focus:border-gray-400" placeholder="Password Confirmatión" x-model="account.password_confirmation" @keyup="isContinue">
                                        <span class="m-2 rounded-r-md absolute right-0 bottom-0 " @click="account.pass_conf_show = !account.pass_conf_show">
                                            <template x-if="account.pass_conf_show">
                                                <x-svg.eye class="w-5 text-purple-800"/>
                                            </template>
                                            <template x-if="!account.pass_conf_show">
                                                <x-svg.eye-off class="w-5 text-purple-800"/>
                                            </template>
                                        </span>
                                    </div>
                                </div>
                            </template>

                            <div x-show="notification.length > 0" class="p-2 border text-right" x-transition>
                                <p class="font-bold text-[12px] text-red-800" x-text="notification"></p>
                            </div>

                            <div class="my-4 flex flex-col md:flex-row flex-nowrap justify-between items-center">
                                <label for="" class="text-purple-800 font-bold my-3 md:m-0">
                                    <input type="checkbox" x-bind:checked="account.remember" @click="account.remember = !account.remember"
                                        class="border rounded-md mr-2 text-purple-800 border-purple-800 focus:ring-purple-800">
                                        {{ __('Remember') }}
                                </label>
                                <button 
                                    class="py-2 px-6 bg-purple-800 rounded-md text-white font-bold" 
                                    @click="next" 
                                    x-bind:disabled="!account.continue" 
                                    x-bind:class="!account.continue ? 'bg-opacity-50 cursor-not-allowed' : ''"
                                    >
                                        {{ __('Continue') }}
                                </button>
                            </div>
                        </div>

                    </div>

                    <template x-if="current === 2">
                        <div x-show="current === 2" class="flex flex-col w-full items-center p-4 min-h-full border" x-transition>
                            <!-- Shipping <p x-text="current"></p> -->

                            @auth

                                <h1 class="text-center text-[20px] font-bold text-purple-800 border-b-4 border-purple-400 w-[100px]">{{ __('Shipping') }}</h1>

                                <form action="" @submit.prevent="shipping" method="POST" class="flex flex-col">

                                    @csrf

                                    <input type="hidden" name="key" x-bind:value="cart.key" class="hidden" readonly>
                                    
                                    <div class="flex flex-col mt-2 gap-4">

                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 place-items-center">

                                            <div class="flex flex-col p-0 mx-2 border-0 bg-transparent text-left text-[13px] w-full relative">
                                                <label class="font-bold absolute top-1 left-3">{{ __('Email') }}</label>
                                                <span class="pt-6 rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 focus:outline-offset-0 bg-white leading-1 px-4 py-2">{{ auth()->user()->email }}</span>
                                            </div>

                                            <div class="flex flex-col p-0 mx-2 border-0 bg-transparent text-left text-[13px] w-full relative">
                                                @if(count($addresses))
                                                    <label for="address_id" class="font-bold absolute top-1 left-3">{{ __('Use one of your saved addresses') }}<span></span></label>
                                                    <select name="address_id" 
                                                        class="pt-6 rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 bg-white leading-1"
                                                        x-model="steps[current].data.address_id.value" x-on:change="useShipAddress">
                                                        <option class="text-gray-300" value="0">{{ __('...') }}</option>
                                                        @foreach($addresses as $address)
                                                            <option value="{{ $address['address_id'] }}">{{ $address['address'].' ('.$address['name'].')' }}</option>
                                                        @endforeach
                                                    </select>
                                                @endif
                                            </div>

                                        </div>

                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 place-items-center">

                                            <div class="flex flex-col p-0 mx-2 border-0 bg-transparent text-left text-[13px] w-full relative">
                                                <label for="firstname" data-name="{{ __('Firstname') }}" class="font-bold absolute top-1 left-3">{{ __('Firstname') }}<span></span></label>
                                                <input type="text" name="firstname" x-model="steps[current].data.firstname.value" class="pt-6 rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 focus:outline-offset-0 bg-white leading-1" x-bind:class="steps[current].data.firstname.errors.length ? 'border-2 border-red-200' : ''"
                                                x-bind:disabled="steps[current].data.firstname.disabled">
                                            </div>

                                            <div class="flex flex-col p-0 mx-2 border-0 bg-transparent text-left text-[13px] w-full relative">
                                                <label for="lastname" class="font-bold absolute top-1 left-3">{{ __('Lastname') }}<span></span></label>
                                                <input type="text" name="lastname" data-name="{{ __('Lastname') }}" x-model="steps[current].data.lastname.value" class="pt-6 rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 bg-white leading-1" x-bind:class="steps[current].data.lastname.errors.length ? 'border-2 border-red-200' : ''"
                                                x-bind:disabled="steps[current].data.lastname.disabled">
                                            </div>

                                            <div class="flex flex-col p-0 mx-2 border-0 bg-transparent text-left text-[13px] w-full relative">
                                                <label for="document_id" class="font-bold absolute top-1 left-3">{{ __('Type document') }}<span></span></label>
                                                <select name="document_id" data-name="{{ __('Type Document') }}" x-model="steps[current].data.document_id.value" 
                                                class="pt-6 rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 bg-white leading-1" x-bind:class="steps[current].data.document_id.errors.length ? 'border-2 border-red-200' : ''"
                                                x-bind:disabled="steps[current].data.document_id.disabled">
                                                    <option class="text-gray-300" value></option>
                                                    @if(count($documents))
                                                        @foreach($documents as $document)
                                                            <option value="{{ $document->id }}">{{ $document->code.' - '.$document->name }}</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div>

                                            <div class="flex flex-col p-0 mx-2 border-0 bg-transparent text-left text-[13px] w-full relative">
                                                <label for="document" class="font-bold absolute top-1 left-3">{{ __('Document') }}<span></span></label>
                                                <input type="text" name="document" data-name="{{ __('Document') }}" x-model="steps[current].data.document.value" class="pt-6 rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 bg-white leading-1" x-bind:class="steps[current].data.document.errors.length ? 'border-2 border-red-200' : ''" autocomplete="off"
                                                x-bind:disabled="steps[current].data.document.disabled">
                                            </div>

                                        </div>

                                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 place-items-center">

                                            <div class="flex flex-col p-0 mx-2 border-0 bg-transparent text-left text-[13px] w-full relative">
                                                <label for="country_id" class="font-bold absolute top-1 left-3">{{ __('Country') }}<span></span></label>
                                                @if(count($countries))
                                                    <select name="country_id" data-name="{{ __('Country') }}" x-model="steps[current].data.country_id.value" x-on:change="getDepartments"
                                                        class="pt-6 rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 bg-white leading-1" x-bind:class="steps[current].data.country_id.errors.length ? 'border-2 border-red-200' : ''"
                                                        x-bind:disabled="steps[current].data.country_id.disabled">
                                                        <option class="text-gray-300" value></option>
                                                        @foreach($countries as $country)
                                                            <option class="text-gray-600" value="{{ $country->id }}">{{ $country->name }}</option>
                                                        @endforeach
                                                    </select>
                                                @endif
                                            </div>

                                            <div class="flex flex-col p-0 mx-2 border-0 bg-transparent text-left text-[13px] w-full relative">
                                                <label for="department_id" class="font-bold absolute top-1 left-3">{{ __('Department') }}<span></span></label>
                                                <select name="department_id" data-name="{{ __('Department') }}" x-model="steps[current].data.department_id.value" x-on:change="getCities"
                                                    class="pt-6 rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 bg-white leading-1" x-bind:class="steps[current].data.department_id.errors.length ? 'border-2 border-red-200' : ''"
                                                    x-bind:disabled="steps[current].data.department_id.disabled">
                                                    <option class="text-gray-300" value></option>
                                                    <template x-for="department in places.departments">
                                                        <option class="text-gray-600" :value="department.id" x-text="department.name"></option>
                                                    </template>
                                                </select>
                                            </div>

                                            <div class="flex flex-col p-0 mx-2 border-0 bg-transparent text-left text-[13px] w-full relative">
                                                <label for="city_id" class="font-bold absolute top-1 left-3">{{ __('City') }}<span></span></label>
                                                <select name="city_id" data-name="{{ __('City') }}" x-model="steps[current].data.city_id.value" x-on:change="getLocations"
                                                    class="pt-6 rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 bg-white leading-1" x-bind:class="steps[current].data.city_id.errors.length ? 'border-2 border-red-200' : ''"
                                                    x-bind:disabled="steps[current].data.city_id.disabled">
                                                    <option class="text-gray-300" value></option>
                                                    <template x-for="city in places.cities">
                                                        <option class="text-gray-600" :value="city.id" x-text="city.name"></option>
                                                    </template>
                                                </select>
                                            </div>

                                            <div class="flex flex-col p-0 mx-2 border-0 bg-transparent text-left text-[13px] w-full relative">
                                                <label for="location_id" class="font-bold absolute top-1 left-3">{{ __('Location') }}<x-field-optional/><span></span></label>
                                                <select name="location_id" data-name="{{ __('Location') }}" x-model="steps[current].data.location_id.value"
                                                    class="pt-6 rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 bg-white leading-1" x-bind:class="steps[current].data.location_id.errors.length ? 'border-2 border-red-200' : ''"
                                                    x-bind:disabled="steps[current].data.location_id.disabled">
                                                    <option class="text-gray-300" value></option>
                                                    <template x-for="location in places.locations">
                                                        <option class="text-gray-600" :value="location.id" x-text="location.name"></option>
                                                    </template>
                                                </select>
                                            </div>

                                        </div>

                                        <div class="grid grid-cols-4 md:grid-cols-1 gap-4 place-items-center p-4 border rounded-md bg-gray-200">

                                            <label class="w-full font-bold text-[13px] text-left">{{ __('Indicate your address') }}</label>

                                            <div class="flex flex-col md:flex-row md:flex-nowrap justify-center gap-3 p-0 mx-2 border-0 bg-transparent text-left text-[13px] w-full relative">
                                                
                                                <select name="nomenclature_1" x-model="steps[current].data.parts[0].value" x-on:change="fullAddress()"
                                                    class="rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 bg-white leading-1"
                                                    x-bind:disabled="steps[current].data.parts[0].disabled">
                                                    <option class="text-gray-100" value="0">{{ __('...') }}</option>
                                                    @foreach($nomenclatures as $nomenclature)
                                                        <option value="{{ $nomenclature->name }}">{{ $nomenclature->name }}</option>
                                                    @endforeach
                                                </select>
                                                <input type="text" maxlength="4" name="address2" class="w-[100px] rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 focus:outline-offset-0 bg-white leading-1" placeholder="000" x-model="steps[current].data.parts[1].value" @keyup="fullAddress()" x-bind:disabled="steps[current].data.parts[1].disabled">
                                                <span class="font-bold text-lg p-4" x-text="steps[current].data.parts[2].value">#</span>
                                                <input type="text" maxlength="4" name="address3" class="w-[100px] rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 focus:outline-offset-0 bg-white leading-1" placeholder="000" x-model="steps[current].data.parts[3].value" @keyup="fullAddress()" x-bind:disabled="steps[current].data.parts[3].disabled">
                                                <select name="nomenclature_2" x-model="steps[current].data.parts[4].value" x-on:change="fullAddress()"
                                                    class="md:max-w-[150px] rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 bg-white leading-1" x-bind:disabled="steps[current].data.parts[4].disabled">
                                                    <option class="text-gray-100" value></option>
                                                    @foreach($nomenclatures as $nomenclature)
                                                        <option value="{{ $nomenclature->name }}">{{ $nomenclature->name }}</option>
                                                    @endforeach
                                                </select>
                                                <span class="font-bold text-lg p-4" x-text="steps[current].data.parts[5].value">-</span>
                                                <input type="text" maxlength="4" name="address4" class="w-[100px] rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 focus:outline-offset-0 bg-white leading-1" placeholder="000" x-model="steps[current].data.parts[6].value" @keyup="fullAddress()" x-bind:disabled="steps[current].data.parts[6].disabled">
                                                <select name="nomenclature_3" x-model="steps[current].data.parts[7].value" x-on:change="fullAddress()"
                                                    class="md:max-w-[150px] rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 bg-white leading-1" x-bind:disabled="steps[current].data.parts[7].disabled">
                                                    <option class="text-gray-100" value></option>
                                                    @foreach($nomenclatures as $nomenclature)
                                                        <option value="{{ $nomenclature->name }}">{{ $nomenclature->name }}</option>
                                                    @endforeach
                                                </select>

                                            </div>

                                        </div>

                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 place-items-center">

                                            <div class="flex flex-col p-0 mx-2 border-0 bg-transparent text-left text-[13px] w-full relative">
                                                <label for="address" class="font-bold absolute top-1 left-3">{{ __('Your Address') }}<span></span></label>
                                                <input type="text" name="address" data-name="{{ __('Address') }}" x-bind:value="steps[current].data.address.value" class="pt-6 rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 focus:outline-offset-0 bg-white leading-1" x-bind:class="steps[current].data.address.errors.length ? 'border-2 border-red-200' : ''" readonly>
                                            </div>

                                            <div class="flex flex-col p-0 mx-2 border-0 bg-transparent text-left text-[13px] w-full relative">
                                                <label for="description" class="font-bold absolute top-1 left-3">{{ __('Complementary address') }}<x-field-optional/><span></span></label>
                                                <input type="text" name="description" data-name="{{ __('Complementary Address') }}" x-model="steps[current].data.description.value" class="pt-6 rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 focus:outline-offset-0 bg-white leading-1" x-bind:class="steps[current].data.description.errors.length ? 'border-2 border-red-200' : ''">
                                            </div>

                                        </div>

                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 place-items-center">

                                            <div class="flex flex-col p-0 mx-2 border-0 bg-transparent text-left text-[13px] w-full relative">
                                                <label for="phone" class="font-bold absolute top-1 left-3">{{ __('Home phone') }}<span></span></label>
                                                <input type="text" name="phone" data-name="{{ __('Phone') }}" x-model="steps[current].data.phone.value" class="pt-6 rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 focus:outline-offset-0 bg-white leading-1" x-bind:class="steps[current].data.phone.errors.length ? 'border-2 border-red-200' : ''">
                                            </div>

                                            <div class="flex flex-col p-0 mx-2 border-0 bg-transparent text-left text-[13px] w-full relative">
                                                <label for="mobile" class="font-bold absolute top-1 left-3">{{ __('Mobile phone') }}<x-field-optional/><span></span></label>
                                                <input type="text" name="mobile" data-name="{{ __('Mobile') }}" x-model="steps[current].data.mobile.value" class="pt-6 rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 focus:outline-offset-0 bg-white leading-1" x-bind:class="steps[current].data.mobile.errors.length ? 'border-2 border-red-200' : ''">
                                            </div>

                                        </div>

                                    </div>

                                    <div class="flex flex-row justify-end p-2">

                                        <div x-show="notification.length > 0" class="p-2 border text-right" x-transition>
                                            <p class="font-bold text-[12px] text-red-800" x-text="notification"></p>
                                        </div>
                                        <button class="py-2 px-6 bg-purple-800 rounded-md text-white font-bold">
                                            {{ __('Continue') }}
                                        </button>

                                    </div>

                                </form>

                            @endauth

                            @guest

                                <div class="flex flex-col">
                                    <h4>{{ __('You must log in to continue with your purchase') }}</h4>
                                </div>

                            @endguest

                        </div>
                    </template>

                    <template x-if="current === 3">
                        <div x-show="current === 3" class="flex flex-col w-full items-center p-4 min-h-full border" x-transition>
                            <!-- Billing <p x-text="current"></p> -->

                            <h1 class="text-center text-[20px] font-bold text-purple-800 border-b-4 border-purple-400 w-[100px]">{{ __('Billing') }}</h1>

                            @auth

                                <form action="" @submit.prevent="billing" method="POST" class="flex flex-col">

                                    @csrf

                                    <input type="hidden" name="key" x-bind:value="cart.key" class="hidden" readonly>
                                    
                                    <div class="flex flex-col mt-2 gap-4">

                                        <div class="grid grid-cols-1 gap-4 place-items-left">

                                            <div class="flex flex-row pl-12 py-4 text-purple-800 justify-start">
                                                <input type="checkbox" x-on:click="useShipAddress" x-model="steps[2].data.address_id.value" class="border rounded-md mr-2 mt-1 border-purple-800 focus:ring-purple-800 cursor-pointer">
                                                <label for="same_shipping" class="font-bold cursor-pointer">{{ __('Use Same Shipping Address') }}</label>
                                            </div>

                                        </div>

                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 place-items-center">

                                            <div class="flex flex-col p-0 mx-2 border-0 bg-transparent text-left text-[13px] w-full relative">
                                                <label class="font-bold absolute top-1 left-3">{{ __('Email') }}</label>
                                                <span class="pt-6 rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 focus:outline-offset-0 bg-white leading-1 px-4 py-2">{{ auth()->user()->email }}</span>
                                            </div>
                                            
                                            <div class="flex flex-col p-0 mx-2 border-0 bg-transparent text-left text-[13px] w-full relative">
                                                @if(count($addresses))
                                                    <label for="address_id" class="font-bold absolute top-1 left-3">{{ __('Use one of your saved addresses') }}<span></span></label>
                                                    <select name="address_id" 
                                                        class="pt-6 rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 bg-white leading-1"
                                                        x-model="steps[current].data.address_id.value" x-on:change="useShipAddress">
                                                        <option class="text-gray-300" value="0">{{ __('I Want to use new shipping address') }}</option>
                                                        @foreach($addresses as $address)
                                                            <option value="{{ $address['address_id'] }}" >
                                                                {{ $address['address'].' ('.$address['name'].')' }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                @endif
                                            </div>

                                        </div>

                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 place-items-center">

                                            <div class="flex flex-col p-0 mx-2 border-0 bg-transparent text-left text-[13px] w-full relative">
                                                <label for="firstname" data-name="{{ __('Firstname') }}" class="font-bold absolute top-1 left-3">{{ __('Firstname') }}<span></span></label>
                                                <input type="text" name="firstname" x-model="steps[current].data.firstname.value" class="pt-6 rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 focus:outline-offset-0 bg-white leading-1" x-bind:class="steps[current].data.firstname.errors.length ? 'border-2 border-red-200' : ''" x-bind:disabled="steps[current].data.firstname.disabled">
                                            </div>

                                            <div class="flex flex-col p-0 mx-2 border-0 bg-transparent text-left text-[13px] w-full relative">
                                                <label for="lastname" class="font-bold absolute top-1 left-3">{{ __('Lastname') }}<span></span></label>
                                                <input type="text" name="lastname" data-name="{{ __('Lastname') }}" x-model="steps[current].data.lastname.value" class="pt-6 rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 bg-white leading-1" x-bind:class="steps[current].data.lastname.errors.length ? 'border-2 border-red-200' : ''" x-bind:disabled="steps[current].data.lastname.disabled">
                                            </div>

                                            <div class="flex flex-col p-0 mx-2 border-0 bg-transparent text-left text-[13px] w-full relative">
                                                <label for="document_id" class="font-bold absolute top-1 left-3">{{ __('Type document') }}<span></span></label>
                                                <select name="document_id" data-name="{{ __('Type Document') }}" x-model="steps[current].data.document_id.value" 
                                                class="pt-6 rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 bg-white leading-1" x-bind:class="steps[current].data.document_id.errors.length ? 'border-2 border-red-200' : ''" 
                                                x-bind:disabled="steps[current].data.document_id.disabled">
                                                    <option class="text-gray-300" value></option>
                                                    @if(count($documents))
                                                        @foreach($documents as $document)
                                                            <option value="{{ $document->id }}">{{ $document->code.' - '.$document->name }}</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div>

                                            <div class="flex flex-col p-0 mx-2 border-0 bg-transparent text-left text-[13px] w-full relative">
                                                <label for="document" class="font-bold absolute top-1 left-3">{{ __('Document') }}<span></span></label>
                                                <input type="text" name="document" data-name="{{ __('Document') }}" x-model="steps[current].data.document.value" class="pt-6 rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 bg-white leading-1" x-bind:class="steps[current].data.document.errors.length ? 'border-2 border-red-200' : ''" autocomplete="off" x-bind:disabled="steps[current].data.document.disabled">
                                            </div>

                                        </div>

                                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 place-items-center">

                                            <div class="flex flex-col p-0 mx-2 border-0 bg-transparent text-left text-[13px] w-full relative">
                                                <label for="country_id" class="font-bold absolute top-1 left-3">{{ __('Country') }}<span></span></label>
                                                @if(count($countries))
                                                    <select name="country_id" data-name="{{ __('Country') }}" x-model="steps[current].data.country_id.value" x-on:change="getDepartments"
                                                        class="pt-6 rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 bg-white leading-1" x-bind:class="steps[current].data.country_id.errors.length ? 'border-2 border-red-200' : ''" 
                                                        x-bind:disabled="steps[current].data.country_id.disabled">
                                                        <option class="text-gray-300" value></option>
                                                        @foreach($countries as $country)
                                                            <option class="text-gray-600" value="{{ $country->id }}">{{ $country->name }}</option>
                                                        @endforeach
                                                    </select>
                                                @endif
                                            </div>

                                            <div class="flex flex-col p-0 mx-2 border-0 bg-transparent text-left text-[13px] w-full relative">
                                                <label for="department_id" class="font-bold absolute top-1 left-3">{{ __('Department') }}<span></span></label>
                                                <select name="department_id" data-name="{{ __('Department') }}" x-model="steps[current].data.department_id.value" x-on:change="getCities"
                                                    class="pt-6 rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 bg-white leading-1" x-bind:class="steps[current].data.department_id.errors.length ? 'border-2 border-red-200' : ''"
                                                    x-bind:disabled="steps[current].data.department_id.disabled">
                                                    <option class="text-gray-300" value></option>
                                                    <template x-for="department in places.departments">
                                                        <option class="text-gray-600" :value="department.id" x-text="department.name"></option>
                                                    </template>
                                                </select>
                                            </div>

                                            <div class="flex flex-col p-0 mx-2 border-0 bg-transparent text-left text-[13px] w-full relative">
                                                <label for="city_id" class="font-bold absolute top-1 left-3">{{ __('City') }}<span></span></label>
                                                <select name="city_id" data-name="{{ __('City') }}" x-model="steps[current].data.city_id.value" x-on:change="getLocations"
                                                    class="pt-6 rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 bg-white leading-1" x-bind:class="steps[current].data.city_id.errors.length ? 'border-2 border-red-200' : ''"
                                                    x-bind:disabled="steps[current].data.city_id.disabled">
                                                    <option class="text-gray-300" value></option>
                                                    <template x-for="city in places.cities">
                                                        <option class="text-gray-600" :value="city.id" x-text="city.name"></option>
                                                    </template>
                                                </select>
                                            </div>

                                            <div class="flex flex-col p-0 mx-2 border-0 bg-transparent text-left text-[13px] w-full relative">
                                                <label for="location_id" class="font-bold absolute top-1 left-3">{{ __('Location') }}<x-field-optional/><span></span></label>
                                                <select name="location_id" data-name="{{ __('Location') }}" x-model="steps[current].data.location_id.value"
                                                    class="pt-6 rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 bg-white leading-1" x-bind:class="steps[current].data.location_id.errors.length ? 'border-2 border-red-200' : ''"
                                                    x-bind:disabled="steps[current].data.location_id.disabled">
                                                    <option class="text-gray-300" value></option>
                                                    <template x-for="location in places.locations">
                                                        <option class="text-gray-600" :value="location.id" x-text="location.name"></option>
                                                    </template>
                                                </select>
                                            </div>

                                        </div>

                                        <div class="grid grid-cols-4 md:grid-cols-1 gap-4 place-items-center p-4 border rounded-md bg-gray-200">

                                            <label class="w-full font-bold text-[13px] text-left">{{ __('Indicate your address') }}</label>

                                            <div class="flex flex-col md:flex-row md:flex-nowrap justify-center gap-3 p-0 mx-2 border-0 bg-transparent text-left text-[13px] w-full relative">
                                                
                                                <select name="nomenclature_1" x-model="steps[current].data.parts[0].value" x-on:change="fullAddress()"
                                                    class="rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 bg-white leading-1"
                                                    x-bind:disabled="steps[current].data.parts[0].disabled">
                                                    <option class="text-gray-100" value="0">{{ __('...') }}</option>
                                                    @foreach($nomenclatures as $nomenclature)
                                                        <option value="{{ $nomenclature->name }}">{{ $nomenclature->name }}</option>
                                                    @endforeach
                                                </select>
                                                <input type="text" maxlength="4" name="address2" class="w-[100px] rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 focus:outline-offset-0 bg-white leading-1" placeholder="000" x-model="steps[current].data.parts[1].value" @keyup="fullAddress()" x-bind:disabled="steps[current].data.parts[1].disabled">
                                                <span class="font-bold text-lg p-4" x-text="steps[current].data.parts[2].value">#</span>
                                                <input type="text" maxlength="4" name="address3" class="w-[100px] rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 focus:outline-offset-0 bg-white leading-1" placeholder="000" x-model="steps[current].data.parts[3].value" @keyup="fullAddress()" x-bind:disabled="steps[current].data.parts[3].disabled">
                                                <select name="nomenclature_2" x-model="steps[current].data.parts[4].value" x-on:change="fullAddress()"
                                                    class="md:max-w-[150px] rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 bg-white leading-1"
                                                    x-bind:disabled="steps[current].data.parts[4].disabled">
                                                    <option class="text-gray-100" value></option>
                                                    @foreach($nomenclatures as $nomenclature)
                                                        <option value="{{ $nomenclature->name }}">{{ $nomenclature->name }}</option>
                                                    @endforeach
                                                </select>
                                                <span class="font-bold text-lg p-4" x-text="steps[current].data.parts[5].value">-</span>
                                                <input type="text" maxlength="4" name="address4" class="w-[100px] rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 focus:outline-offset-0 bg-white leading-1" placeholder="000" x-model="steps[current].data.parts[6].value" @keyup="fullAddress()" x-bind:disabled="steps[current].data.parts[6].disabled">
                                                <select name="nomenclature_3" x-model="steps[current].data.parts[7].value" x-on:change="fullAddress()"
                                                    class="md:max-w-[150px] rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 bg-white leading-1"
                                                    x-bind:disabled="steps[current].data.parts[7].disabled">
                                                    <option class="text-gray-100" value></option>
                                                    @foreach($nomenclatures as $nomenclature)
                                                        <option value="{{ $nomenclature->name }}">{{ $nomenclature->name }}</option>
                                                    @endforeach
                                                </select>

                                            </div>

                                        </div>

                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 place-items-center">

                                            <div class="flex flex-col p-0 mx-2 border-0 bg-transparent text-left text-[13px] w-full relative">
                                                <label for="address" class="font-bold absolute top-1 left-3">{{ __('Your Address') }}<span></span></label>
                                                <input type="text" name="address" data-name="{{ __('Address') }}" x-bind:value="steps[current].data.address.value" class="pt-6 rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 focus:outline-offset-0 bg-white leading-1" x-bind:class="steps[current].data.address.errors.length ? 'border-2 border-red-200' : ''" disabled>
                                            </div>

                                            <div class="flex flex-col p-0 mx-2 border-0 bg-transparent text-left text-[13px] w-full relative">
                                                <label for="description" class="font-bold absolute top-1 left-3">{{ __('Complementary address / Description') }}<x-field-optional/><span></span></label>
                                                <input type="text" name="description" data-name="{{ __('Complementary Address / Description') }}" x-model="steps[current].data.description.value" class="pt-6 rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 focus:outline-offset-0 bg-white leading-1" x-bind:class="steps[current].data.description.errors.length ? 'border-2 border-red-200' : ''"
                                                x-bind:disabled="steps[current].data.document_id.disabled">
                                            </div>

                                        </div>

                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 place-items-center">

                                            <div class="flex flex-col p-0 mx-2 border-0 bg-transparent text-left text-[13px] w-full relative">
                                                <label for="phone" class="font-bold absolute top-1 left-3">{{ __('Home phone') }}<span></span></label>
                                                <input type="text" name="phone" data-name="{{ __('Phone') }}" x-model="steps[current].data.phone.value" class="pt-6 rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 focus:outline-offset-0 bg-white leading-1" x-bind:class="steps[current].data.phone.errors.length ? 'border-2 border-red-200' : ''"
                                                x-bind:disabled="steps[current].data.document_id.disabled">
                                            </div>

                                            <div class="flex flex-col p-0 mx-2 border-0 bg-transparent text-left text-[13px] w-full relative">
                                                <label for="mobile" class="font-bold absolute top-1 left-3">{{ __('Mobile phone') }}<x-field-optional/><span></span></label>
                                                <input type="text" name="mobile" data-name="{{ __('Mobile') }}" x-model="steps[current].data.mobile.value" class="pt-6 rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 focus:outline-offset-0 bg-white leading-1" x-bind:class="steps[current].data.mobile.errors.length ? 'border-2 border-red-200' : ''"
                                                x-bind:disabled="steps[current].data.document_id.disabled">
                                            </div>

                                        </div>

                                    </div>

                                    <div class="flex flex-row justify-end p-2">

                                        <div x-show="notification.length > 0" class="p-2 border text-right" x-transition>
                                            <p class="font-bold text-[12px] text-red-800" x-text="notification"></p>
                                        </div>
                                        <button class="py-2 px-6 bg-purple-800 rounded-md text-white font-bold">
                                            {{ __('Continue') }}
                                        </button>

                                    </div>

                                </form>

                            @endauth

                            @guest

                                <div class="flex flex-col">
                                    <h4>{{ __('You must log in to continue with your purchase') }}</h4>
                                </div>

                            @endguest
                        </div>
                    </template>

                    @if( isset($checkout->billing) && isset($checkout->shipping) )

                        <div x-show="current === 4" class="flex flex-col p-4 w-full items-center min-h-full border" x-transition>
                            
                            <h1 class="text-center text-[20px] font-bold text-purple-800 border-b-4 border-purple-400 w-[100px]">
                                {{ __('Summary') }}
                            </h1>

                            

                            <div class="w-full md:w-3/5 grid grid-cols-1 md:grid-cols-7 grid-rows-6 gap-4 mt-6 p-6 rounded-sm">

                                <div class="col-span-1 md:col-span-2 row-span-1 md:row-span-2 auto-rows-auto bg-white rounded-lg shadow-sm overflow-hidden">
                                    <p class="p-2 border-b border-gray-300 text-md font-bold bg-purple-400 text-white">{{ __('Bill To') }}</p>
                                    <div class="p-4 h-auto">
                                        <p class="text-sm font-thin">{{ $checkout->billing->firstname }} {{ $checkout->billing->lastname }}</p>
                                        <p class="text-sm font-thin">{{ $checkout->billing->address }}</p>
                                        <p class="text-sm font-thin">{{ $checkout->billing->name }}{{ ( ($checkout->billing->description !== $checkout->billing->name) ? ' '.$checkout->billing->description : '') }}</p>
                                        <p class="text-sm font-thin">{{ $checkout->billing->city?->name }}{{ ( (strlen($checkout->billing->location?->name)) ? ' - '.$checkout->billing->location?->name : '' ) }}</p>
                                        <p class="text-sm font-thin">{{ $checkout->user->email }}</p>
                                    </div>
                                </div>

                                <div class="col-span-1 md:col-span-2 row-span-1 md:row-span-2 md:col-start-3 auto-rows-auto bg-white rounded-lg shadow-sm overflow-hidden">
                                    <p class="p-2 border-b border-gray-300 text-md font-bold bg-purple-400 text-white">{{ __('Ship To') }}</p>
                                    <div class="p-4 h-auto">
                                        <p class="text-sm font-thin">{{ $checkout->shipping->firstname }} {{ $checkout->shipping->lastname }}</p>
                                        <p class="text-sm font-thin">{{ $checkout->shipping->address }}</p>
                                        <p class="text-sm font-thin">{{ $checkout->shipping->name }}{{ ( ($checkout->shipping->description !== $checkout->shipping->name) ? ' '.$checkout->shipping->description : '') }}</p>
                                        <p class="text-sm font-thin">{{ $checkout->shipping->city?->name }}{{ ( (strlen($checkout->shipping->location?->name)) ? ' - '.$checkout->shipping->location?->name : '' ) }}</p>
                                    </div>
                                </div>

                                <div class="col-span-1 md:col-span-3 row-span-1 md:row-span-6 auto-rows-auto bg-white rounded-lg shadow-sm overflow-hidden">
                                    <p class="p-2 border-b border-gray-300 text-md font-bold bg-purple-400 text-white">{{ __('Cart') }}</p>
                                    <x-summary-cart-component/>
                                </div>

                                <!-- <div class="col-span-4 col-start-1 row-start-3 border bg-white rounded-lg shadow-sm overflow-hidden">
                                    <p class="p-2 border-b border-gray-300 text-md font-bold bg-purple-400 text-white">{{ __('Options') }}</p>
                                </div> -->
                                <div class="col-span-4 row-span-3 col-start-1 row-start-4 border auto-rows-auto bg-white rounded-lg shadow-sm overflow-hidden">
                                    <p class="p-2 border-b border-gray-300 text-md font-bold bg-purple-400 text-white">{{ __('Payment') }}</p>
                                    <div class="p-4">
                                        <template x-for="(method, index) in payment.methods">

                                            <div class="flex flex-col p-2" x-transition>
                                                <label x-bind:for="method.id+'_payment'" class="flex flex-row flex-nowrap py-4 md:p-3 items-center justify-between cursor-pointer bg-gray-200" x-on:click.prevent="setPaymentCurrent(method.id)">
                                                    <input type="radio" x-bind:id="method.id+'_payment'" name="method[]" class="rounded-full border border-gray-200 hidden"/>
                                                    <span class="grid grid-cols-2"><x-svg.delivery-box/><x-svg.delivery/></span>
                                                    <p x-text="method.name"></p>
                                                </label>
                                                <div class="flex flex-col" x-show="payment.methodCurrent === method.id">
                                                    <p x-text="'This is method: '+method.name"></p>
                                                </div>
                                            </div>
                                            
                                        </template>
                                    </div>
                                </div>

                            </div>

                            <!-- <x-panel-component>
                                2
                            </x-panel-component> -->

                            <!-- <div class="flex justify-center p-4 h-full border">Finish Buy <p x-text="current"></p></div> -->

                        </div>
                    @endif

                </div>
            </template>

            <!-- </div> -->
            
        </div>

    </div>

</x-layout-ecommerce-template>w