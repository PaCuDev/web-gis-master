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
        <!-- Sidebar -->
        <div class="fixed right-0 sm:right-2 px-2 py-1 mt-4 z-10 text-right">
            <button x-ref="zoomIn" x-on:click="zoomIn"
            class="bg-white border border-gray-300 rounded px-3 py-2 shadow"
            x-init="initTooltip($refs.zoomIn, 'Acercar', { placement: 'bottom' })">
                <i class="fa-solid fa-plus"></i>
            </button>
            <button x-ref="zoomOut" x-on:click="zoomOut"
                class="bg-white border border-gray-300 rounded px-3 py-2 shadow"
                x-init="initTooltip($refs.zoomOut, 'Alejar', { placement: 'bottom' })">
                <i class="fa-solid fa-minus"></i>
            </button>
            <button x-ref="setDefaultPoint" x-on:click="setDefaultPoint"
                class="bg-white border border-gray-300 rounded px-3 py-2 shadow"
                x-init="initTooltip($refs.setDefaultPoint, 'Punto predeterminado', { placement: 'bottom' })">
                <i class="fa-regular fa-hand-point-up"></i>
            </button>
            <button x-ref="setGeolocalitationGPS" x-on:click="setGeolocalitationGPS"
                class="bg-white border border-gray-300 rounded px-3 py-2 shadow"
                x-init="initTooltip($refs.setGeolocalitationGPS, 'Punto Georeferencial de tu dispositivo', { placement: 'bottom' })">
                <i class="fa-solid fa-location-dot"></i>
            </button>
            <button x-ref="toggleMeasureTool" x-on:click="toggleMeasureTool" 
            :class="measureToolActive ? 'bg-gray-500 text-white' : 'bg-white text-gray-500'" class="px-2 py-2 border border-gray-300 rounded shadow"
            x-init="initTooltip($refs.toggleMeasureTool, 'Medir distancias(metros)', { placement: 'bottom' })">
                <i class="fa-solid fa-ruler-horizontal"></i>
            </button>

            <button x-ref="open" x-on:click="open = !open" 
            class="bg-white px-3 py-2 border border-gray-300 rounded shadow"
            x-init="initTooltip($refs.open, 'Mapas bases', { placement: 'bottom' })">
                <i class="fa-solid fa-layer-group"></i>
            </button>

            <button x-ref="showDetailData" x-on:click="showDetailData" 
            :class="openData ? 'bg-gray-500 text-white' : 'bg-white text-gray-500'" class="px-3 py-2 border border-gray-300 rounded shadow"
            x-init="initTooltip($refs.showDetailData, 'Información del elemento seleccionado', { placement: 'bottom' })">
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
                class="right-0 top-0 z-10 w-full sm:w-[550px] bg-white shadow-md"
            >
                <div class="mt-2">
                    <div class="overflow-x-auto overflow-y-auto max-h-78" style="height: 500px;">
                        <table class="min-w-full table-auto text-sm text-left text-gray-500">
                            <tbody>
                                <template x-for="[property, value] in Object.entries(ListDataElement)" :key="property">
                                    <tr x-show="value" class="bg-white border-b">
                                        <td class="px-4 py-2 font-medium text-gray-900 whitespace-normal break-words w-[40%] sm:w-[35%]" x-text="property"></td>
                                        <td class="px-4 py-2 whitespace-normal break-words w-[60%] sm:w-[65%]" x-text="value"></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <div  class="fixed flex-grow-0 flex-shrink-0 flex flex-col z-10 ml-2" style="margin-top:-1px;transform: translateY(50%);border-radius: 10px;" >           
             <aside id="default-sidebar">
                <div class="h-full px-1 overflow-y-auto dark:bg-gray-800" style="border-radius: 6px;">
                    <div>
                        <ul class="font-medium flex flex-col">
                            <template x-for="(option, index) in menuOptions" :key="index">
                                <li>
                                    <button :class="option.toogle ? 'bg-custom-green text-white' : 'text-dark bg-white'" 
                                    class="border border-gray-300 rounded px-3 py-2 shadow" 
                                    x-on:click.prevent="setOptionToggle(index)">
                                        <i x-bind:class="'fa-solid fa-'+ option.icon +' text-sm'"></i>
                                    </button>
                                    <div x-show="option.toogle" x-transition:enter="transition-opacity duration-300"
                                    x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                                    x-transition:leave="transition-opacity duration-300" x-transition:leave-start="opacity-100"
                                    x-transition:leave-end="opacity-0">
                                        <div class="absolute rounded-md bg-white p-2 mt-2" style="position: fixed;box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.1);width: 350px;">
                                            <div class="row"  >
                                                <div class="col-12" >
                                                    <x-content-option-reporte></x-content-option-reporte>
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

        <x-modal-customize :openModal="'openModalData'" title="Título del Modal" :maxWidth="'2xl'">
            <div x-init="
                $watch('openModalData', (isOpen) => {
                    if (isOpen && $refs.rutaSelect?.tomselect) {
                        $refs.rutaSelect.tomselect.setValue('');
                        modalFilter.ruta.value = '';
                    }
                })
            ">
                <x-slot name="title">
                    <span><strong class="text-uppercase" x-text="labelModalData"></strong></span>
                </x-slot>
                <template x-if="modalFilter.province.show" class="relative overflow-x-auto">
                    <div class="w flex items-center justify-between mt-2 mb-2 space-y-1 rounded-md border border-slate-300 bg-white p-2 text-center">
                        <label for="province" class="font-medium text-md text-gray-700 w-1/2">PROVINCIA</label>
                        <select id="province" name="province" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm  mt-1 w-1/2 text-center" x-model="modalFilter.province.value" x-on:change="disctrictLayers($event);">
                            <option value='' selected>Elige Provincia</option>
                            <template x-for="(layer, index) in provinceList" :key="layer.idprovincia">
                                <option :value='layer.idprovincia' x-text='layer.nombre'></option>
                            </template>
                        </select>
                    </div>
                </template>
                <template x-if="modalFilter.district.show" class="relative overflow-x-auto">
                    <div class="w flex items-center justify-between mt-2 mb-2 space-y-1 rounded-md border border-slate-300 bg-white p-2 text-center">
                        <label for="district" class="font-medium text-md text-gray-700 w-1/2">DISTRITO</label>
                        <select id="district" name="district" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm  mt-1 w-1/2 text-center" x-model="modalFilter.district.value" x-on:change="LocaleLayers($event);">
                            <option value='' selected>Elige Distrito</option>
                            <template x-for="(layer, index) in districtList" :key="layer.iddistrito">
                                <option :value='layer.iddistrito' x-text='layer.nombre'></option>
                            </template>
                        </select>
                    </div>
                </template>
                <template x-if="modalFilter.localidad.show" class="relative overflow-x-auto">
                    <div class="w flex items-center justify-between mt-2 mb-2 space-y-1 rounded-md border border-slate-300 bg-white p-2 text-center">
                        <label for="localidad" class="font-medium text-md text-gray-700 w-1/2">LOCALIDAD</label>
                        <select id="localidad" name="localidad" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm  mt-1 w-1/2 text-center" x-model="modalFilter.localidad.value" x-on:change="changeLocateValue($event)">
                            <option value='' selected>Elige Localidad</option>
                            <template x-for="(layer, index) in localeList" :key="layer.idlocalidad">
                                <option :value='layer.idlocalidad' x-text='layer.nombre'></option>
                            </template>
                        </select>
                    </div>
                </template>
                <template x-if="modalFilter.sector.show" class="relative overflow-x-auto">
                    <div class="w flex items-center justify-between mt-2 mb-2 space-y-1 rounded-md border border-slate-300 bg-white p-2 text-center">
                        <label for="sector" class="font-medium text-md text-gray-700 w-1/2">SECTOR</label>
                        <select id="sector" name="sector" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm  mt-1 w-1/2 text-center" x-model="modalFilter.sector.value" x-on:change="ManzanaLayers($event)">
                            <option value='' selected>Elige Sector</option>
                            <template x-for="(layer, index) in sectorList" :key="layer.codsector">
                                <option :value='layer.codsector' x-text='layer.nombre'></option>
                            </template>
                        </select>
                    </div>
                </template>
                <template x-if="modalFilter.manzana.show" class="relative overflow-x-auto">
                    <div class="w flex items-center justify-between mt-2 mb-2 space-y-1 rounded-md border border-slate-300 bg-white p-2 text-center">
                        <label for="sector" class="font-medium text-md text-gray-700 w-1/2">MANZANA</label>
                        <select id="sector" name="sector" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm  mt-1 w-1/2 text-center" x-model="modalFilter.manzana.value">
                            <option value='' selected>Elige Manzana</option>
                            <template x-for="(layer, index) in ManzanaList" :key="layer.codmanzanas">
                                <option :value='layer.codmanzanas' x-text='layer.nombremanzana'></option>
                            </template>
                        </select>
                    </div>
                </template>
                <template x-if="modalFilter.ciclo.show" class="relative overflow-x-auto">
                    <div class="w flex items-center justify-between mt-2 mb-2 space-y-1 rounded-md border border-slate-300 bg-white p-2 text-center">
                        <label for="ciclo" class="font-medium text-md text-gray-700 w-1/2">CICLO</label>
                        <select id="ciclo" name="ciclo" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm  mt-1 w-1/2 text-center" x-model="modalFilter.ciclo.value" x-on:change="periodLayers($event);">
                            <option value='' selected>Elige Ciclo</option>
                            <template x-for="(layer, index) in cycleList" :key="layer.idcliclo">
                                <option :value='layer.idcliclo' x-text='layer.NombreCiclo'></option>
                            </template>
                        </select>
                    </div>
                </template>
                <template x-if="modalFilter.periodo.show" class="relative overflow-x-auto">
                    <div class="w flex items-center justify-between mt-2 mb-2 space-y-1 rounded-md border border-slate-300 bg-white p-2 text-center">
                        <label for="periodo" class="font-medium text-md text-gray-700 w-1/2">PERIODO</label>
                        <select id="periodo" name="periodo" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm  mt-1 w-1/2 text-center" x-model="modalFilter.periodo.value">
                            <option value='' selected>Elige Periodo</option>
                            <template x-for="(layer, index) in periodList" :key="layer.idperiodo">
                                <option :value='layer.idperiodo' x-text='layer.nombre'></option>
                            </template>
                        </select>
                    </div>
                </template>
                <template x-if="modalFilter.categorias.show" class="relative overflow-x-auto">
                    <div class="w flex items-center justify-between mt-2 mb-2 space-y-1 rounded-md border border-slate-300 bg-white p-2 text-center">
                        <label for="categorias" class="font-medium text-md text-gray-700 w-1/2">CATEGORIA</label>
                        <select id="categorias" name="categorias" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm  mt-1 w-1/2 text-center" x-model="modalFilter.categorias.value">
                            <option value='' selected>Elige Categoria</option>
                            <template x-for="(layer, index) in categoryList" :key="layer.codcatetar">
                                <option :value='layer.codcatetar' x-text='layer.nombre'></option>
                            </template>
                        </select>
                    </div>
                </template>
                <template x-if="modalFilter.ruta.show">
                    <div class="w flex items-center justify-between mt-2 mb-2 rounded-md border border-slate-300 bg-white p-2 text-center">
                        <label for="ruta" class="font-medium text-md text-gray-700 w-1/2">RUTA</label>
                        
                        <select 
                            id="ruta"
                            name="ruta"
                            class="tom-select border-gray-300 rounded-md shadow-sm mt-1 w-1/2 text-center"
                            x-model="modalFilter.ruta.value"
                            x-ref="rutaSelect"
                            x-init="
                                initTomSelect($refs.rutaSelect);
                                $watch('rutaList', (list) => {
                                    if ($refs.rutaSelect.tomselect) {
                                        $refs.rutaSelect.tomselect.clearOptions();
                                        $refs.rutaSelect.tomselect.addOption({ value: '', text: 'Elige Ruta' });
                                        
                                        list.forEach(r => {
                                            $refs.rutaSelect.tomselect.addOption({
                                                value: r.codruta,
                                                text: r.nombreruta
                                            });
                                        });

                                        $refs.rutaSelect.tomselect.refreshOptions(false);
                                        $refs.rutaSelect.tomselect.setValue('');
                                    }
                                });
                            "
                        >
                    </div>
                </template>
                <template x-if="modalFilter.rango_menor.show" class="relative overflow-x-auto">
                    <div class="w flex items-center justify-between mt-2 mb-2 space-y-1 rounded-md border border-slate-300 bg-white p-2 text-center">
                        <label for="rango_menor" class="font-medium text-md text-gray-700 w-1/2">RANGO MENOR:</label>
                        <x-input id="rango_menor" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm  mt-1 w-1/2 text-center" type="number" name="rango_menor" x-model="modalFilter.rango_menor.value"/>
                    </div>
                </template>
                <template x-if="modalFilter.rango_mayor.show" class="relative overflow-x-auto">
                    <div class="w flex items-center justify-between mt-2 mb-2 space-y-1 rounded-md border border-slate-300 bg-white p-2 text-center">
                        <label for="rango_mayor" class="font-medium text-md text-gray-700 w-1/2">RANGO MAYOR:</label>
                        <x-input id="rango_mayor" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm  mt-1 w-1/2 text-center" type="number" name="rango_mayor" x-model="modalFilter.rango_mayor.value"/>
                    </div>
                </template>
                <template x-if="modalFilter.fecha_inicio.show" class="relative overflow-x-auto">
                    <div class="w flex items-center justify-between mt-2 mb-2 space-y-1 rounded-md border border-slate-300 bg-white p-2 text-center">
                        <label for="fecha_inicio" class="font-medium text-md text-gray-700 w-1/2">FECHA INICIO</label>
                        <x-input id="fecha_inicio" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm  mt-1 w-1/2 text-center" type="date" name="fecha_inicio" x-model="modalFilter.fecha_inicio.value"/>
                    </div>
                </template>
                <template x-if="modalFilter.fecha_fin.show" class="relative overflow-x-auto">
                    <div class="w flex items-center justify-between mt-2 mb-2 space-y-1 rounded-md border border-slate-300 bg-white p-2 text-center">
                        <label for="fecha_fin" class="font-medium text-md text-gray-700 w-1/2">FECHA FIN</label>
                        <x-input id="fecha_fin" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm  mt-1 w-1/2 text-center" type="date" name="fecha_fin" x-model="modalFilter.fecha_fin.value"/>
                    </div>
                </template>
                <template x-if="modalFilter.nro_meses.show" class="relative overflow-x-auto">
                    <div class="w flex items-center justify-between mt-2 mb-2 space-y-1 rounded-md border border-slate-300 bg-white p-2 text-center">
                        <label for="nro_meses" class="font-medium text-md text-gray-700 w-1/2">N° MESES</label>
                        <x-input id="nro_meses" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm  mt-1 w-1/2 text-center" type="number" name="nro_meses" x-model="modalFilter.nro_meses.value"/>
                    </div>
                </template>
                <template x-if="modalFilter.porcentaje.show" class="relative overflow-x-auto">
                    <div class="w flex items-center justify-between mt-2 mb-2 space-y-1 rounded-md border border-slate-300 bg-white p-2 text-center">
                        <label for="porcentaje" class="font-medium text-md text-gray-700 w-1/2">PORCENTAJE</label>
                        <x-input id="porcentaje" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm  mt-1 w-1/2 text-center" type="number" name="porcentaje" x-model="modalFilter.porcentaje.value"/>
                    </div>
                </template>
                <template x-if="modalFilter.visualizarpdf.show" class="relative overflow-x-auto">
                    <div class="w items-center justify-between mt-2 mb-2 space-y-1 rounded-md border border-slate-300 bg-white p-2 text-right w-full min-h-[50vh]">
                        <button x-ref="generatePDF()" x-on:click="generatePDF" class="bg-red-500 border border-gray-500 rounded ml-2 px-4 py-1 shadow">
                            <i class="fa-regular fa-file-pdf text-white"></i>
                        </button>
                        <button x-ref="generarExcel()" x-on:click="generarExcel" class="bg-green-500 border border-gray-700 rounded ml-2 px-4 py-1 shadow">
                            <i class="fa-solid fa-file-csv text-white"></i>
                        </button>
                        <iframe id="pdfFrame" class="w-full min-h-[50vh]" frameborder="0"></iframe>
                    </div>
                </template>
                <x-slot name="footer_button" >
                    <x-button class="ml-3" x-on:click="getDataToReport" x-show="shouldShowFooterButton">
                        {{ __('Buscar') }}
                    </x-button>
                </x-slot>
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
            @vite(['resources/js/components/map_report.js'])
        @endpush
    @endonce
</x-app-layout>
