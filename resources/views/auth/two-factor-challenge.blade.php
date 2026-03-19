<x-guest-layout>
    <div class="flex flex-col items-center justify-center px-6 py-8 mx-auto md:h-screen lg:py-0">
        <x-authentication-card>
            <x-slot name="logo">
                <x-authentication-card-logo />
            </x-slot>

            <div x-data="{ recovery: false }">
                <div class="mb-4 text-sm text-gray-600" x-show="! recovery">
                    {{ __('Confirme el acceso a su cuenta ingresando el código de autenticación que fue enviado en su correo electrónico.') }}
                </div>

                <div class="mb-4 text-sm text-gray-600" x-cloak x-show="recovery">
                    {{ __('Confirme el acceso a su cuenta ingresando uno de su código de autenticación.') }}
                </div>

                <x-validation-errors class="mb-4" />
                <div class="">
                    <div class="col-span-2">
                        <!-- Formulario para verificar el código de autenticación -->
                        <form method="POST" action="{{ route('two-factor.verify') }}">
                            @csrf
                            <label for="code" class="mr-2">Ingrese Codigo de Autenticación</label>
                            <div class="mb-4 flex items-center">
                                
                                <input id="code" type="text" name="code" required autofocus class="mr-2">
                                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-4 py-2 rounded-lg">
                                    Verificar
                                </button>
                            </div>
                        </form>
                    </div>
                    <div class="col-span-1 flex items-center justify-center">
                        <!-- Formulario para cancelar la autenticación -->
                        <form method="POST" action="{{ route('two-factor.cancel') }}">
                            @csrf
                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-semibold px-4 py-2 rounded-lg">
                                Cancelar Autenticación
                            </button>
                        </form>
                    </div>
                </div>
                
                
            </div>
        </x-authentication-card>
    </div>
   
</x-guest-layout>
