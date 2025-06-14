<x-guest-layout>
    <div class="min-h-screen flex flex-col bg-[#1A1A1A]">
        <!-- Main content area -->
        <div class="flex-1 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
            <div class="max-w-md w-full space-y-8 bg-[#2D2D2D] p-8 rounded-xl shadow-2xl">
                <div class="sm:mx-auto sm:w-full sm:max-w-md">
                    <x-application-logo class="mx-auto h-12 w-auto" />
                    <h2 class="mt-6 text-center text-2xl font-bold leading-9 tracking-tight text-white">
                        {{ __('Sign in to your account') }}
                    </h2>
                </div>
                <form class="mt-8 space-y-6" method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email Address -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-300">Email address</label>
                        <div class="mt-1">
                            <input id="email" name="email" type="email" autocomplete="email" required 
                                class="appearance-none block w-full px-3 py-2 border border-gray-600 rounded-md shadow-sm placeholder-gray-400 
                                bg-[#3D3D3D] text-white focus:outline-none focus:ring-[#722F37] focus:border-[#722F37] sm:text-sm"
                                value="{{ old('email') }}">
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-300">Password</label>
                        <div class="mt-1">
                            <input id="password" name="password" type="password" autocomplete="current-password" required 
                                class="appearance-none block w-full px-3 py-2 border border-gray-600 rounded-md shadow-sm placeholder-gray-400 
                                bg-[#3D3D3D] text-white focus:outline-none focus:ring-[#722F37] focus:border-[#722F37] sm:text-sm">
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input id="remember_me" name="remember" type="checkbox" 
                                class="h-4 w-4 text-[#722F37] focus:ring-[#722F37] border-gray-600 rounded bg-[#3D3D3D]">
                            <label for="remember_me" class="ml-2 block text-sm text-gray-300">
                                Remember me
                            </label>
                        </div>

                        @if (Route::has('password.request'))
                            <div class="text-sm">
                                <a href="{{ route('password.request') }}" class="font-medium text-[#722F37] hover:text-[#8B3A44]">
                                    Forgot your password?
                                </a>
                            </div>
                        @endif
                    </div>

                    <div>
                        <button type="submit" 
                            class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md 
                            text-white bg-[#722F37] hover:bg-[#8B3A44] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#722F37] 
                            transition duration-150 ease-in-out">
                            Sign in
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Version Number Footer -->
        <div class="text-center pb-4">
            <p class="text-gray-500 text-sm">Joost Wine App V2-beta4</p>
        </div>
    </div>
</x-guest-layout> 