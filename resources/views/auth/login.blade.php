<x-guest-layout>
    <div class="flex flex-col items-center justify-center px-6 py-8 mx-auto md:h-screen lg:py-0">
            <x-authentication-card-logo />
            <x-authentication-card>
    
                <x-validation-errors class="mb-4" />
        
                @session('status')
                    <div class="mb-4 font-medium text-sm text-green-600">
                        {{ $value }}
                    </div>
                @endsession
                
                <h1 class="text-xl font-bold leading-tight tracking-tight text-gray-900 md:text-2xl">
                    Acceda a su cuenta:
                </h1>
                
                <form method="POST" action="{{ route('login') }}" class="space-y-4 md:space-y-6">
                    @csrf
        
                    <div>
                        <x-label for="email" value="Usuario" class="block mb-2 text-sm font-medium text-gray-900" />
                        <x-input id="email" class="bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 " 
                                 type="email" name="email" :value="old('email')" autofocus autocomplete="username" />
                    </div>
        
                    <div class="mt-4">
                        <x-label for="password" value="Contraseña" class="text-gray-700 font-medium" />
                        <x-input id="password" class="block mt-1 w-full border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" 
                                 type="password" name="password" autocomplete="current-password" />
                    </div>
        
                    <div class="flex items-center justify-between mt-4">
                        @if (Route::has('password.request'))
                            <a class="text-sm text-indigo-600 hover:text-indigo-500" href="{{ route('password.request') }}">
                                {{ __('¿Olvidaste tu contraseña?') }}
                            </a>
                        @endif
        
                        <x-button class="ml-4 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-4 py-2 rounded-lg">
                            {{ __('Ingresar') }}
                        </x-button>
                    </div>
                </form>
            </x-authentication-card>
    </div>
</x-guest-layout>