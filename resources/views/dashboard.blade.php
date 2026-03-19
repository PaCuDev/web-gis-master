<x-app-layout>
    <div class="flex h-screen bg-gray-100" style="height: 93vh;" x-data="map" x-init="initComponent()">
        <div x-show="isLoading" class="fixed inset-0 bg-gray-900 bg-opacity-50 z-20 flex flex-col justify-center items-center">
            <div class="sk-circle">
                <div class="sk-circle1 sk-child"></div>
                <div class="sk-circle2 sk-child"></div>
                <div class="sk-circle3 sk-child"></div>
                <div class="sk-circle4 sk-child"></div>
                <div class="sk-circle5 sk-child"></div>
                <div class="sk-circle6 sk-child"></div>
                <div class="sk-circle7 sk-child"></div>
                <div class="sk-circle8 sk-child"></div>
                <div class="sk-circle9 sk-child"></div>
                <div class="sk-circle10 sk-child"></div>
                <div class="sk-circle11 sk-child"></div>
                <div class="sk-circle12 sk-child"></div>
            </div>
            <p class="text-white text-lg text-center mt-4 w-full px-4">Cargando datos...</p>
        </div>
        <!-- Modal para la imagen en tamaño completo -->
        <template x-if="openImage">
            <div @click.self="openImage = false"
                @keydown.escape.window="openImage = false"
                class="fixed inset-0 bg-gray-900 bg-opacity-75 z-50 flex flex-col items-center justify-center p-4 transition-opacity duration-300 ease-in-out">
                
                <!-- Contenedor de la imagen y botones -->
                <div class="relative bg-white p-4 rounded-lg shadow-lg max-w-4xl mx-auto">
                    <!-- Botón de cierre -->
                    <button @click="openImage = false" class="absolute top-2 right-2 bg-red-500 text-white rounded-full w-8 h-8 flex items-center justify-center hover:bg-red-600 transition">
                        ✕
                    </button>

                    <!-- Imagen en tamaño completo -->
                    <img :src="imageSrc" :alt="imageName || 'Imagen completa'" class="max-w-full max-h-[80vh] object-contain rounded-md shadow">

                    <!-- Botón de descarga -->
                    <div class="mt-4 flex justify-center">
                        <a :href="imageSrc" :download="imageName"
                            class="px-4 py-2 bg-green-600 text-white font-semibold rounded-lg shadow hover:bg-green-700 focus:ring-2 focus:ring-green-400 focus:outline-none transition">
                            Descargar Imagen
                        </a>
                    </div>
                </div>
            </div>
        </template>

        <!-- Sidebar -->
        <div class="fixed right-4 px-2 py-1 mt-4 z-10 text-right">
            <button x-ref="zoomIn" x-on:click="zoomIn" class="bg-white border border-gray-300 rounded px-3 py-2 shadow"
                x-init="initTooltip($refs.zoomIn, 'Acercar', { placement: 'bottom' })">
                <i class="fa-solid fa-plus"></i>
            </button>
            <button x-ref="zoomOut" x-on:click="zoomOut"
                class="bg-white border border-gray-300 rounded px-3 py-2 shadow" x-init="initTooltip($refs.zoomOut, 'Alejar', { placement: 'bottom' })">
                <i class="fa-solid fa-minus"></i>
            </button>
            <button x-ref="setDefaultPoint" x-on:click="setDefaultPoint"
                class="bg-white border border-gray-300 rounded px-3 py-2 shadow" x-init="initTooltip($refs.setDefaultPoint, 'Punto predeterminado', { placement: 'bottom' })">
                <i class="fa-regular fa-hand-point-up"></i>
            </button>
            <button x-ref="setGeolocalitationGPS" x-on:click="setGeolocalitationGPS"
                class="bg-white border border-gray-300 rounded px-3 py-2 shadow" x-init="initTooltip($refs.setGeolocalitationGPS, 'Punto Georeferencial de tu dispositivo', { placement: 'bottom' })">
                <i class="fa-solid fa-location-dot"></i>
            </button>
            <button x-ref="toggleMeasureTool" x-on:click="toggleMeasureTool"
                :class="measureToolActive ? 'bg-gray-500 text-white' : 'bg-white text-gray-500'"
                class="px-2 py-2 border border-gray-300 rounded shadow" x-init="initTooltip($refs.toggleMeasureTool, 'Medir distancias(metros)', { placement: 'bottom' })">
                <i class="fa-solid fa-ruler-horizontal"></i>
            </button>

            <button x-ref="open" x-on:click="open = !open"
                class="bg-white px-3 py-2 border border-gray-300 rounded shadow" x-init="initTooltip($refs.open, 'Mapas bases', { placement: 'bottom' })">
                <i class="fa-solid fa-layer-group"></i>
            </button>

            <button x-ref="restoreAllLayers" x-on:click="restoreAllLayers"
                class="bg-white px-3 py-2 border border-gray-300 rounded shadow" x-init="initTooltip($refs.restoreAllLayers, 'Restaurar capas al estilo predeterminado', { placement: 'bottom' })">
                <i class="fa-solid fa-eraser ml-auto"></i>
            </button>

            <button x-ref="showDetailData" x-on:click="showDetailData"
                :class="openData ? 'bg-gray-500 text-white' : 'bg-white text-gray-500'"
                class="px-3 py-2 border border-gray-300 rounded shadow" x-init="initTooltip($refs.showDetailData, 'Información del elemento seleccionado', { placement: 'bottom' })">
                <i class="fa-solid fa-circle-info ml-auto"></i>
            </button>

            <div x-show="open" x-on:click.outside="open = false" x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 transform scale-95"
                x-transition:enter-end="opacity-100 transform scale-100"
                x-transition:leave="transition ease-in duration-75"
                x-transition:leave-start="opacity-100 transform scale-100"
                x-transition:leave-end="opacity-0 transform scale-95"
                class="absolute right-0 mt-2 w-56 bg-white border border-gray-300 rounded shadow-lg z-10">
                <div class="px-4 py-2">
                    <div class="space-y-2">
                        <template x-for="(baseMap, index) in baseMaps" :key="index">
                            <li class="flex items-center justify-between px-2 py-1">
                                <div class="flex items-center">
                                    <div>
                                        <label class="flex items-center">
                                            <input type="checkbox" x-bind:checked="baseMap.visible"
                                                x-on:change="changeBaseMap($event,baseMap)"
                                                class="rounded border-slate-300 text-[#3369A1] shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                            <span class="ml-2 text-sm text-slate-600" x-text="baseMap.label"></span>
                                        </label>
                                    </div>
                                </div>
                            </li>
                        </template>
                    </div>
                </div>
            </div>

            <div x-show="openData" x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 transform scale-95"
                x-transition:enter-end="opacity-100 transform scale-100"
                x-transition:leave="transition ease-in duration-75"
                x-transition:leave-start="opacity-100 transform scale-100"
                x-transition:leave-end="opacity-0 transform scale-95"
                class="right-0 top-0 z-10 bg-white shadow-md">
                <div class="mt-2">
                    <div class="overflow-y-auto max-h-[300px]">
                        <table class="w-full text-xs sm:text-sm border-collapse bg-white rounded-md shadow">
                            <tbody class="text-gray-700 divide-y divide-gray-200">
                                <template x-for="[property, value] in Object.entries(ListDataElement)" :key="property">
                                    <tr x-show="value" class="hover:bg-gray-50">
                                        <!-- Propiedad -->
                                        <td class="px-3 py-2 font-medium text-gray-900 break-words" x-text="property"></td>
                
                                        <!-- Imagen en miniatura alineada a la derecha -->
                                        <template x-if="fieldsImg.includes(property)">
                                            <td class="px-3 py-2 text-right">
                                                <img x-show="value?.status" :src="value?.urlData" alt="Imagen"
                                                    class="w-12 h-12 object-cover rounded shadow cursor-pointer ml-auto"
                                                    @click="openImage = true; imageSrc = value?.urlData; imageName = value?.fileName">
                                                <p x-show="!value?.status" class="text-red-600 font-semibold">No disponible</p>
                                            </td>
                                        </template>
                
                                        <!-- Enlaces alineados a la derecha -->
                                        <template x-if="fieldsLinks.includes(property)">
                                            <td class="px-3 py-2 text-right">
                                                <a x-bind:href="`${value}`" target="_blank" class="text-blue-600 hover:underline">
                                                    <i class="fa-solid fa-up-right-from-square text-sm"></i>
                                                </a>
                                            </td>
                                        </template>
                
                                        <!-- Valores normales -->
                                        <template x-if="!fieldsImg.includes(property) && !fieldsLinks.includes(property) && property !== 'Ficha Comercial'">
                                            <td class="px-3 py-2 break-words text-right max-w-[200px] whitespace-normal" x-text="value"></td>
                                        </template>
                
                                        <!-- Ficha Comercial alineada a la derecha -->
                                        <template x-if="property === 'Ficha Comercial'">
                                            <td class="px-3 py-2 text-right">
                                                <a @click="getGenerarFichaComercial(ListDataElement)" class="text-blue-600 hover:underline cursor-pointer">
                                                    <i class="fa-solid fa-file-alt text-xl"></i>
                                                </a>
                                            </td>
                                        </template>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                
            </div>
        </div>

        <div class="p-1 fixed bg-white flex-grow-0 flex-shrink-0 flex flex-col z-10 mt-5"
            style="transform: translateY(50%);border-radius: 10px;box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.1);">
            <aside id="default-sidebar">
                <div class="h-full px-1 py-1 overflow-y-auto dark:bg-gray-800" style="border-radius: 6px;">
                    <div>
                        <ul class="space-y-2 font-medium flex flex-col">
                            <template x-for="(option, index) in menuOptions" :key="index">
                                <li>
                                    <button :class="option.toogle ? 'bg-custom-green text-white' : 'text-dark'"
                                        class="border border-gray-300 rounded px-2 py-2 mb-2"
                                        x-on:click.prevent="setOptionToggle(index)">
                                        <i x-bind:class="'fa-solid fa-' + option.icon + ' text-sm'"></i>
                                    </button>
                                    <div x-show="option.toogle" x-transition:enter="transition-opacity duration-300"
                                        x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                                        x-transition:leave="transition-opacity duration-300"
                                        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
                                        <div class="absolute rounded-md bg-white p-2"
                                            style="position: fixed;top: 0%;left: 51px;box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.1);width: 300px;">
                                            <div class="row">
                                                <div class="col-12 text-center" x-text="option.label"></div>
                                                <div class="col-12">
                                                    <x-content-option></x-content-option>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            </template>
                        </ul>
                    </div>
                </div>
            </aside>
        </div>

        <div id="popup" class="ol-popup" style="display: none;">
            <a href="#" id="popup-closer" class="ol-popup-closer"></a>
            <div id="popup-content"></div>
        </div>

        <div id="popupDetails" class="ol-popup" style="display: none;">
            <a href="#" id="popup-closerDetails" class="ol-popup-closer"></a>
            <div id="popup-contentDetails"></div>
        </div>

        <x-modal-customize :openModal="'openModalData'" title="Título del Modal" :maxWidth="'3xl'">
            <div>
                <x-slot name="title">
                    <span><strong class="text-uppercase" x-text=" labelModalData"></strong> -
                        {{ __('Listado de elementos') }}</span>
                </x-slot>
                <div class="overflow-x-auto overflow-y-auto max-h-78" style="height: 510px;">
                    <table class="table-auto w-full border-collapse border border-gray-300">
                        <thead>
                            <tr class="bg-gray-200 font-weight-bold">
                                <template x-for="key in headerTable.filter(k => k !== 'geom')" :key="key">
                                    <th class="border border-gray-300 p-2" x-text="key"></th>
                                </template>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="row in contentTable" :key="row.id">
                                <tr>
                                    <template x-for="key in headerTable.filter(k => k !== 'geom')"
                                        :key="key">
                                        <td class="border border-gray-300 p-2" x-text="row[key]"></td>
                                    </template>
                                    <td class="border border-gray-300 p-2 text-center">
                                        <button x-on:click="getFeatureById(row)">
                                            <i class="fa-solid fa-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
                <!-- Paginación -->
                <div class="justify-between items-center text-center">
                    <button class="bg-gray-300 text-black px-4 py-2 rounded disabled:opacity-50"
                        x-bind:disabled="currentPage === 1" x-on:click="fetchData(parseInt(currentPage) - 1)">
                        <i class="fa-solid fa-backward-step"></i>
                    </button>
                    <span class="text-sm">Página <span class="font-bold" x-text="currentPage"></span> de <span
                            class="font-bold" x-text="totalPages"></span></span>
                    <button class="bg-gray-300 text-black px-4 py-2 rounded disabled:opacity-50"
                        x-bind:disabled="currentPage === totalPages"
                        x-on:click="fetchData(parseInt(currentPage) + 1)">
                        <i class="fa-solid fa-forward-step"></i>
                    </button>
                </div>
            </div>
        </x-modal-customize>

        <!-- Main Content -->
        <div class="flex-grow w-10/12">
            <div class="bg-white shadow-xl rounded-lg">
                <x-map />
            </div>
        </div>

    </div>
    @once
        @push('styles')
            @vite(['resources/css/components/map.css'])
        @endpush
        @push('scripts')
            @vite(['resources/js/components/map.js'])
        @endpush
    @endonce
</x-app-layout>
