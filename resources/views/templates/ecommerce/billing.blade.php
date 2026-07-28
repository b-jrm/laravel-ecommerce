<x-checkout-ecommerce-template>

    <div class="flex flex-col items-center p-4 min-h-full border" x-transition>

        <h1 class="text-center text-[20px] font-bold text-purple-800 border-b-4 border-purple-400 w-[100px]">{{ __('Billing') }}</h1>

        @auth

            <form action="" @submit.prevent="billing" method="POST" class="flex flex-col">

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
                                    x-model="steps[current].billing.address_id.value">
                                    <option class="text-gray-300" value="0">{{ __('...') }}</option>
                                    @foreach($addresses as $address)
                                        <option value="{{ $address->address_id }}">{{ $document->address.' ('.$address->name.')' }}</option>
                                    @endforeach
                                </select>
                            @endif
                        </div>

                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 place-items-center">

                        <div class="flex flex-col p-0 mx-2 border-0 bg-transparent text-left text-[13px] w-full relative">
                            <label for="firstname" data-name="{{ __('Firstname') }}" class="font-bold absolute top-1 left-3">{{ __('Firstname') }}<span></span></label>
                            <input type="text" name="firstname" x-model="steps[current].billing.firstname.value" class="pt-6 rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 focus:outline-offset-0 bg-white leading-1" x-bind:class="steps[current].billing.firstname.errors.length ? 'border-2 border-red-200' : ''">
                        </div>

                        <div class="flex flex-col p-0 mx-2 border-0 bg-transparent text-left text-[13px] w-full relative">
                            <label for="lastname" class="font-bold absolute top-1 left-3">{{ __('Lastname') }}<span></span></label>
                            <input type="text" name="lastname" data-name="{{ __('Lastname') }}" x-model="steps[current].billing.lastname.value" class="pt-6 rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 bg-white leading-1" x-bind:class="steps[current].billing.lastname.errors.length ? 'border-2 border-red-200' : ''">
                        </div>

                        <div class="flex flex-col p-0 mx-2 border-0 bg-transparent text-left text-[13px] w-full relative">
                            <label for="document_id" class="font-bold absolute top-1 left-3">{{ __('Type document') }}<span></span></label>
                            <select name="document_id" data-name="{{ __('Type Document') }}" x-model="steps[current].billing.document_id.value" 
                            class="pt-6 rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 bg-white leading-1" x-bind:class="steps[current].billing.document_id.errors.length ? 'border-2 border-red-200' : ''">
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
                            <input type="text" name="document" data-name="{{ __('Document') }}" x-model="steps[current].billing.document.value" class="pt-6 rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 bg-white leading-1" x-bind:class="steps[current].billing.document.errors.length ? 'border-2 border-red-200' : ''" autocomplete="off">
                        </div>

                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 place-items-center" x-data="places">

                        <div class="flex flex-col p-0 mx-2 border-0 bg-transparent text-left text-[13px] w-full relative">
                            <label for="country_id" class="font-bold absolute top-1 left-3">{{ __('Country') }}<span></span></label>
                            @if(count($countries))
                                <select name="country_id" data-name="{{ __('Country') }}" x-model="steps[current].billing.country_id.value" @change="getDepartments"
                                    class="pt-6 rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 bg-white leading-1" x-bind:class="steps[current].billing.country_id.errors.length ? 'border-2 border-red-200' : ''">
                                    <option class="text-gray-300" value></option>
                                        @foreach($countries as $country)
                                        <option class="text-gray-600" value="{{ $country->id }}">{{ $country->name }}</option>
                                    @endforeach
                                </select>
                            @endif
                        </div>

                        <div class="flex flex-col p-0 mx-2 border-0 bg-transparent text-left text-[13px] w-full relative">
                            <label for="department_id" class="font-bold absolute top-1 left-3">{{ __('Department') }}<span></span></label>
                            <select name="department_id" data-name="{{ __('Department') }}" x-model="steps[current].billing.department_id.value" @change="getCities"
                                class="pt-6 rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 bg-white leading-1" x-bind:class="steps[current].billing.department_id.errors.length ? 'border-2 border-red-200' : ''">
                                <option class="text-gray-300" value></option>
                                <template x-for="department in departments">
                                    <option class="text-gray-600" :value="department.id" x-text="department.name"></option>
                                </template>
                            </select>
                        </div>

                        <div class="flex flex-col p-0 mx-2 border-0 bg-transparent text-left text-[13px] w-full relative">
                            <label for="city_id" class="font-bold absolute top-1 left-3">{{ __('City') }}<span></span></label>
                            <select name="city_id" data-name="{{ __('City') }}" x-model="steps[current].billing.city_id.value" @change="getLocations"
                                class="pt-6 rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 bg-white leading-1" x-bind:class="steps[current].billing.city_id.errors.length ? 'border-2 border-red-200' : ''">
                                <option class="text-gray-300" value></option>
                                <template x-for="city in cities">
                                    <option class="text-gray-600" :value="city.id" x-text="city.name"></option>
                                </template>
                            </select>
                        </div>

                        <div class="flex flex-col p-0 mx-2 border-0 bg-transparent text-left text-[13px] w-full relative">
                            <label for="location_id" class="font-bold absolute top-1 left-3">{{ __('Location') }}<x-field-optional/><span></span></label>
                            <select name="location_id" data-name="{{ __('Location') }}" x-model="steps[current].billing.location_id.value"
                                class="pt-6 rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 bg-white leading-1" x-bind:class="steps[current].billing.location_id.errors.length ? 'border-2 border-red-200' : ''">
                                <option class="text-gray-300" value></option>
                                <template x-for="location in locations">
                                    <option class="text-gray-600" :value="location.id" x-text="location.name"></option>
                                </template>
                            </select>
                        </div>

                    </div>

                    <div class="grid grid-cols-4 md:grid-cols-1 gap-4 place-items-center p-4 border rounded-md bg-gray-200">

                        <label class="w-full font-bold text-[13px] text-left">{{ __('Indicate your address') }}</label>

                        <div class="flex flex-col md:flex-row md:flex-nowrap justify-center gap-3 p-0 mx-2 border-0 bg-transparent text-left text-[13px] w-full relative">
                            
                            <select name="nomenclature_1" x-model="steps[current].billing.address.nomenclature_1.value" x-on:change="fullAddress()"
                                class="rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 bg-white leading-1">
                                <option class="text-gray-100" value="0">{{ __('...') }}</option>
                                @foreach($nomenclatures as $nomenclature)
                                    <option value="{{ $nomenclature->name }}">{{ $nomenclature->name }}</option>
                                @endforeach
                            </select>
                            <input type="text" maxlength="4" name="address2" class="w-[100px] rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 focus:outline-offset-0 bg-white leading-1" placeholder="000" x-model="steps[current].billing.address.number_1.value" @keyup="fullAddress()">
                            <span class="font-bold text-lg p-4" x-text="steps[current].billing.address.complement_1.value">#</span>
                            <input type="text" maxlength="4" name="address3" class="w-[100px] rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 focus:outline-offset-0 bg-white leading-1" placeholder="000" x-model="steps[current].billing.address.number_2.value" @keyup="fullAddress()">
                            <select name="nomenclature_2" x-model="steps[current].billing.address.nomenclature_2.value" @change="fullAddress()"
                                class="md:max-w-[150px] rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 bg-white leading-1">
                                <option class="text-gray-100" value></option>
                                @foreach($nomenclatures as $nomenclature)
                                    <option value="{{ $nomenclature->name }}">{{ $nomenclature->name }}</option>
                                @endforeach
                            </select>
                            <span class="font-bold text-lg p-4" x-text="steps[current].billing.address.complement_2.value">-</span>
                            <input type="text" maxlength="4" name="address4" class="w-[100px] rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 focus:outline-offset-0 bg-white leading-1" placeholder="000" x-model="steps[current].billing.address.number_3.value" @keyup="fullAddress()">
                            <select name="nomenclature_3" x-model="steps[current].billing.address.nomenclature_3.value" @change="fullAddress()"
                                class="md:max-w-[150px] rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 bg-white leading-1">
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
                            <input type="text" name="address" data-name="{{ __('Address') }}" x-bind:value="steps[current].billing.address.value.value" class="pt-6 rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 focus:outline-offset-0 bg-white leading-1" x-bind:class="steps[current].billing.address.errors.length ? 'border-2 border-red-200' : ''" readonly>
                        </div>

                        <div class="flex flex-col p-0 mx-2 border-0 bg-transparent text-left text-[13px] w-full relative">
                            <label for="complementary_address" class="font-bold absolute top-1 left-3">{{ __('Complementary address') }}<x-field-optional/><span></span></label>
                            <input type="text" name="complementary_address" data-name="{{ __('Complementary Address') }}" x-model="steps[current].billing.complementary_address.value" class="pt-6 rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 focus:outline-offset-0 bg-white leading-1" x-bind:class="steps[current].billing.complementary_address.errors.length ? 'border-2 border-red-200' : ''">
                        </div>

                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 place-items-center">

                        <div class="flex flex-col p-0 mx-2 border-0 bg-transparent text-left text-[13px] w-full relative">
                            <label for="phone" class="font-bold absolute top-1 left-3">{{ __('Home phone') }}<span></span></label>
                            <input type="text" name="phone" data-name="{{ __('Phone') }}" x-model="steps[current].billing.phone.value" class="pt-6 rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 focus:outline-offset-0 bg-white leading-1" x-bind:class="steps[current].billing.phone.errors.length ? 'border-2 border-red-200' : ''">
                        </div>

                        <div class="flex flex-col p-0 mx-2 border-0 bg-transparent text-left text-[13px] w-full relative">
                            <label for="mobile" class="font-bold absolute top-1 left-3">{{ __('Mobile phone') }}<x-field-optional/><span></span></label>
                            <input type="text" name="mobile" data-name="{{ __('Mobile') }}" x-model="steps[current].billing.mobile.value" class="pt-6 rounded-md ring-0 border-0 focus:ring-0 focus:border-1 focus:border-purple-200 focus:outline-offset-0 bg-white leading-1" x-bind:class="steps[current].billing.mobile.errors.length ? 'border-2 border-red-200' : ''">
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

</x-checkout-ecommerce-template>w