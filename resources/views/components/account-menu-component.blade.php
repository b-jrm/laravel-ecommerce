<div class="menu-user-container w-full md:w-[350px] sm:h-full bg-white fixed top-0 md:top-[90px] right-0 md:right-[20px] z-20 p-4 rounded-md flex flex-col items-center" x-transition x-show="user.menu.show" @click.away="user.menu.show = false">
        
        <div class="w-full flex flex-row flex-nowrap justify-between text-purple-800 border-b border-purple-800">

            <p class="p-6 w-full font-bold">
                {{ __('Account') }}
            </p>

            <div class="flex flex-row flex-nowrap items-center justify-center p-4 text-[30px] cursor-pointer" 
                @click.prevent="user.menu.show = false">
                &times;
            </div>
                    
        </div>

        <div class="w-full h-screen overflow-y-auto scroll-thin py-2">

            @if (Route::has('login'))
                    @auth
                        <div class="flex flex-col items-center border p-6 bg-gray-100">

                            <img src="{{ asset('storage/products/shop/default.webp') }}" alt="Photo" class="w-[100px] border-8 border-gray-300 rounded-full">

                            <p class="text-[12] text-purple-600 font-bold">{{ auth()->user()->email }}</p>
                            <small class="text-[10] text-purple-600">{{ auth()->user()->email }}</small>

                            <a href="/" class="text-[10] text-purple-600 border py-1 px-4 border-purple-600 rounded-md my-4">
                                {{ __('My Account') }}
                            </a>
                            <a href="{{ route('store.logout') }}" class="text-[10] text-purple-600 border py-1 px-4 border-purple-600 rounded-md my-4">
                                {{ __('Log Out') }}</a>

                        </div>
                    @else

                    <div class="tabs-container flex flex-col" x-data="tab" x-transition.duration.500ms>
                        <ul class="tabs-eyelash w-full grid grid-cols-2 gap-0 border-b">
                            <li class="border rounded-t-md text-center p-2 cursor-pointer" :class="show === 0 ? 'bg-gray-200 text-purple-700 font-bold' : ''" @click="show = 0">{{ __('Log In') }}</li>
                            <li class="border rounded-t-md text-center p-2 cursor-pointer" :class="show === 1 ? 'bg-gray-200 text-purple-700 font-bold' : ''" @click="show = 1">{{ __('Register') }}</li>
                        </ul>
                        <div class="tabs-content">

                            <div x-show="show === 0" class="login flex justify-center p-4">
                                <x-auth-session-status class="mb-4" :status="session('status')" />
                                <form method="POST" action="{{ route('login') }}">
                                    @csrf

                                    <!-- Email Address -->
                                    <div>
                                        <x-input-label :value="__('Email')" />
                                        <x-text-input class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                                    </div>

                                    <!-- Password -->
                                    <div class="mt-4">
                                        <x-input-label :value="__('Password')" />

                                        <x-text-input class="block mt-1 w-full"
                                                        type="password"
                                                        name="password"
                                                        required autocomplete="current-password" />

                                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                                    </div>

                                    <!-- Remember Me -->
                                    <div class="block mt-4">
                                        <label for="remember_me" class="inline-flex items-center">
                                            <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                                            <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
                                        </label>
                                    </div>

                                    <div class="flex items-center justify-end mt-4">
                                        @if (Route::has('password.request'))
                                            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                                                {{ __('Forgot your password?') }}
                                            </a>
                                        @endif

                                        <x-primary-button class="ms-3">
                                            {{ __('Log in') }}
                                        </x-primary-button>
                                    </div>
                                </form>
                            </div>

                            <div x-show="show === 1" class="register flex justify-center p-4">
                                <form method="POST" action="{{ route('register') }}">
                                    @csrf

                                    <!-- Email Address -->
                                    <div class="">
                                        <x-input-label :value="__('Email')" />
                                        <x-text-input class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
                                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                                    </div>

                                    <!-- Password -->
                                    <div class="mt-4">
                                        <x-input-label :value="__('Password')" />

                                        <x-text-input class="block mt-1 w-full"
                                                        type="password"
                                                        name="password"
                                                        required autocomplete="new-password" />

                                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                                    </div>

                                    <!-- Confirm Password -->
                                    <div class="mt-4">
                                        <x-input-label :value="__('Confirm Password')" />

                                        <x-text-input class="block mt-1 w-full"
                                                        type="password"
                                                        name="password_confirmation" required autocomplete="new-password" />

                                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                                    </div>

                                    <div class="flex items-center justify-end mt-4">
                                        <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="#" @click.prevent="show = 0">
                                            {{ __('Already registered?') }}
                                        </a>

                                        <x-primary-button class="ms-4">
                                            {{ __('Register') }}
                                        </x-primary-button>
                                    </div>
                                </form>
                            </div>

                        </div>
                    </div>

                    @endauth
            @endif

        </div>

</div>