<x-guest-layout>
    <style>
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }
        
        .animate-fade-in-up {
            animation: fadeInUp 0.6s ease-out forwards;
        }
        
        .animate-fade-in-delay {
            animation: fadeIn 0.8s ease-out 0.3s both;
        }
        
        /* Mobile-specific touch feedback */
        @media (max-width: 768px) {
            .mobile-touch-feedback:active {
                transform: scale(0.98);
                transition: transform 0.1s ease-in-out;
            }
            
            input:focus {
                transform: scale(1.02) !important;
            }
            
            button:active {
                transform: scale(0.96) !important;
            }
        }
        
        /* Smooth scrolling for mobile */
        html {
            scroll-behavior: smooth;
        }
        
        /* Enhanced mobile interactions */
        @media (hover: none) and (pointer: coarse) {
            .hover\:scale-105:hover {
                transform: scale(1.02);
            }
            
            .hover\:scale-110:hover {
                transform: scale(1.05);
            }
        }
    </style>
    <div class="min-h-screen flex flex-col bg-[#1A1A1A]">
        <!-- Main content area -->
        <div class="flex-1 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
            <div class="max-w-md w-full space-y-8 bg-[#2D2D2D] p-8 rounded-xl shadow-2xl transform transition-all duration-500 ease-out animate-fade-in-up">
                <div class="sm:mx-auto sm:w-full sm:max-w-md">
                    <x-application-logo class="mx-auto h-12 w-auto transform transition-transform duration-300 hover:scale-110" />
                    <h2 class="mt-6 text-center text-2xl font-bold leading-9 tracking-tight text-white animate-fade-in-delay">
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
                                bg-[#3D3D3D] text-white focus:outline-none focus:ring-[#722F37] focus:border-[#722F37] sm:text-sm
                                transform transition-all duration-200 ease-in-out focus:scale-105 hover:shadow-lg"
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
                                bg-[#3D3D3D] text-white focus:outline-none focus:ring-[#722F37] focus:border-[#722F37] sm:text-sm
                                transform transition-all duration-200 ease-in-out focus:scale-105 hover:shadow-lg">
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input id="remember_me" name="remember" type="checkbox" 
                                class="h-4 w-4 text-[#722F37] focus:ring-[#722F37] border-gray-600 rounded bg-[#3D3D3D] 
                                transform transition-transform duration-150 hover:scale-110">
                            <label for="remember_me" class="ml-2 block text-sm text-gray-300">
                                Remember me
                            </label>
                        </div>

                        @if (Route::has('password.request'))
                            <div class="text-sm">
                                <a href="{{ route('password.request') }}" class="font-medium text-[#722F37] hover:text-[#8B3A44] 
                                   transition-all duration-200 ease-in-out hover:underline transform hover:scale-105">
                                    Forgot your password?
                                </a>
                            </div>
                        @endif
                    </div>

                    <div>
                        <button type="submit" 
                            class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md 
                            text-white bg-[#722F37] hover:bg-[#8B3A44] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#722F37] 
                            transition-all duration-200 ease-in-out transform hover:scale-105 hover:shadow-lg active:scale-95">
                            <span class="transition-transform duration-150 group-active:scale-95">Sign in</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Version Number Footer -->
        <div class="text-center pb-4">
            <p class="text-gray-500 text-sm">Joost Wine App V2</p>
        </div>
    </div>
</x-guest-layout> 