@props(['openModal', 'maxWidth', 'title'])

@php

$maxWidth = [
    'sm' => 'sm:max-w-sm',
    'md' => 'sm:max-w-md',
    'lg' => 'sm:max-w-lg',
    'xl' => 'sm:max-w-xl',
    '2xl' => 'sm:max-w-2xl',
    '3xl' => 'sm:max-w-[80%] sm:min-h-[50vh]', // Nueva opción: 80% del ancho de la pantalla
    '4xl' => 'sm:max-w-[90%]', // Nueva opción: 90% del ancho de la pantalla
    'full' => 'sm:max-w-full', // Opción para ancho completo
][$maxWidth ?? '2xl'];


@endphp
<div
    x-data="{ isMaximized: false }"
    x-show="{{ $openModal }}"
    x-cloak
    class="fixed z-10 inset-0 overflow-y-auto"
    aria-labelledby="modal-title"
    role="dialog"
    aria-modal="true"
>
    <div class="flex items-center justify-center min-h-screen pt-4 px-4 text-center sm:block sm:p-0">
        <div
            x-show="{{ $openModal }}"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"
            @click="{{ $openModal }} = false"
        ></div>

        <!-- This element is to trick the browser into centering the modal contents. -->
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        <div
            x-show="{{ $openModal }}"
            x-bind:class="isMaximized ? 'sm:max-w-[80%] sm:min-h-[50vh]' : '{{ $maxWidth }}'"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:w-full sm:h-full {{ $maxWidth }} sm:mx-auto sm:my-auto"
            role="dialog"
            aria-modal="true"
            aria-labelledby="modal-headline"
        >
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="flex justify-between items-center">
                    <h2 class="text-lg font-medium text-gray-900">
                        {{ $title }}
                    </h2>
                    <button
                        x-on:click="isMaximized = !isMaximized"
                        class="text-gray-500 hover:text-gray-700 focus:outline-none w-8 h-7 text-xl border border-gray-300 rounded-full shadow-sm bg-white flex items-center justify-center"
                        title="Maximizar/Restaurar"
                    >
                        <i :class="isMaximized ? 'fa-solid fa-minimize' : 'fa-solid fa-maximize'"></i>
                    </button>
                </div>
                <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                    <div class="mt-2">
                        <p class="text-sm text-gray-500">
                            {{ $slot }}
                        </p>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                <x-button class="ml-3" x-on:click="{{ $openModal }} = false;">
                    {{ __('Cerrar') }}
                </x-button>
                {{ isset($footer_button) ? $footer_button : '' }}
            </div>
        </div>
    </div>
</div>